<?php
/**
 * RT Event Manager — find delegates on .WORLD.
 *
 * Reads every national association board of the hosting family through the
 * Group Import's .WORLD session, picks out the National Presidents and National
 * I.R.O.s and looks for them among the valid event tickets. The admin reviews
 * the matches on RT Event → Delegates and sets the ticked ones as delegates.
 * Nothing is changed by the scan itself.
 *
 * Boards are read one per request, so a long list of associations cannot run
 * into a PHP timeout and a .WORLD rate limit only pauses the scan. A board that
 * does not answer is tried again at the end, then listed as unread; an
 * interrupted scan can be continued.
 *
 * @package RT_Event_Manager
 */

defined('ABSPATH') || exit;

class RT_Event_Manager_Delegate_Scan {

    const NONCE = 'rti_delegate_scan';

    /** Attempts per board, and boards in a row without an answer, before giving up. */
    const MAX_TRIES  = 3;
    const MAX_SILENT = 5;

    private static $instance = null;

    /** Request cache of live event tickets. */
    private $tickets = null;

    public static function instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('wp_ajax_rti_delegate_scan', array($this, 'ajax'));
        add_action('admin_post_rti_delegate_scan_apply', array($this, 'apply'));
    }

    /** Managing delegates, plus the right to use the Group Import's .WORLD sign-in. */
    private static function allowed() {
        return RT_Event_Manager::can_manage_delegate() && current_user_can(RT_Event_Manager_Group_Import::CAP);
    }

    private static function key() {
        return 'rti_dl_scan_' . get_current_user_id();
    }

    private static function state() {
        $s = get_transient(self::key());
        return is_array($s) && isset($s['queue'], $s['officers']) ? $s : null;
    }

    private static function save($state) {
        set_transient(self::key(), $state, DAY_IN_SECONDS);
    }

    /* ---------------------------------------------------------------------
     * Board functions
     * ------------------------------------------------------------------- */

    /**
     * Delegate role of a national board function: 'president', 'iro' or ''.
     * Vice, past, elect, assistant and area / club functions do not count.
     * Combined titles ("IRO & Vice President") are checked part by part.
     */
    public static function role($function) {
        $title = strtolower(remove_accents(trim((string) $function)));
        $role  = '';
        if ('' !== $title && !preg_match('/\barea|distri[ck]t|\bzone|\bregion|\bclub\b/', $title)) {
            foreach (preg_split('/[,;\/&+|]| and | und | et /', $title) as $part) {
                if (preg_match('/vice|vize|\bpast|former|immediate|\bipp\b|\belect|designat|incoming|ehemalig|\balt|deputy|assist/', $part)) {
                    continue;
                }
                if (preg_match('/\bn?iro\b|\binternational (relation|secretar)|\brelations? internationa|\binternationale?r? (beziehung|sekret)/', str_replace('.', '', $part))) {
                    $role = 'iro';
                } elseif (preg_match('/pr(e|a|ae)[sz]ident/', $part)) {
                    $role = 'president';
                }
                if ('' !== $role) {
                    break;
                }
            }
        }
        /**
         * Filter the delegate role recognised in a national board function.
         *
         * @param string $role     'president', 'iro' or ''.
         * @param string $function Function title as returned by .WORLD.
         */
        return (string) apply_filters('rt_event_manager_delegate_scan_role', $role, $function);
    }

    private static function role_label($role) {
        return 'iro' === $role ? __('National I.R.O.', 'rt-event-manager') : __('National President', 'rt-event-manager');
    }

    /* ---------------------------------------------------------------------
     * Matching
     * ------------------------------------------------------------------- */

    /** Valid (and checked-in) event tickets, with their owner and association. */
    private function tickets() {
        if (null === $this->tickets) {
            global $wpdb;
            $this->tickets = array();
            $rows = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}rti_tickets WHERE status IN ('valid','checked_in') ORDER BY id ASC", ARRAY_A);
            foreach ((array) $rows as $t) {
                if ('event' !== RT_Event_Manager::get_ticket_kind($t)) {
                    continue; // delegates hold an adult event ticket
                }
                $owner      = RT_Event_Manager_Delegate_Tour::ticket_owner($t);
                $t['_own']  = $owner && RT_Event_Manager_Delegate_Tour::is_owners_ticket($t, $owner) ? (int) $owner : 0;
                $t['_assoc'] = trim((string) (isset($t['association']) ? $t['association'] : ''));
                if ('' === $t['_assoc'] && $t['_own']) {
                    $t['_assoc'] = trim(RT_Event_Manager::delegate_user_association($t['_own']));
                }
                $this->tickets[(int) $t['id']] = $t;
            }
        }
        return $this->tickets;
    }

    /**
     * Tickets held by a board member, best kind of match only.
     *
     * @return array { by: 'id'|'email'|'name_assoc'|'name'|'', tickets: rows }
     */
    private function match($officer) {
        $name  = RT_Event_Manager_Group_Import::norm_name($officer['name']);
        $users = RT_Event_Manager_Group_Import::user_ids_by_emails($officer['emails']);
        $found = array('id' => array(), 'email' => array(), 'name_assoc' => array(), 'name' => array());
        foreach ($this->tickets() as $t) {
            if ($t['_own'] && '' !== $officer['member_id'] && (string) get_user_meta($t['_own'], 'world_member_id', true) === $officer['member_id']) {
                $found['id'][] = $t;
            } elseif ($t['_own'] && in_array($t['_own'], $users, true)) {
                $found['email'][] = $t;
            } elseif ('' !== $name && RT_Event_Manager_Group_Import::norm_name($t['holder_name']) === $name) {
                $same = '' !== $t['_assoc'] && 0 === strcasecmp($t['_assoc'], $officer['association']);
                $found[$same ? 'name_assoc' : 'name'][] = $t;
            }
        }
        foreach ($found as $by => $tickets) {
            if ($tickets) {
                return array('by' => $by, 'tickets' => $tickets);
            }
        }
        return array('by' => '', 'tickets' => array());
    }

    /* ---------------------------------------------------------------------
     * Scan (AJAX: start, then one association per step)
     * ------------------------------------------------------------------- */

    public function ajax() {
        check_ajax_referer(self::NONCE);
        if (!self::allowed()) {
            wp_send_json_error(array('message' => __('Permission denied.', 'rt-event-manager')));
        }
        $gi     = RT_Event_Manager_Group_Import::instance();
        $family = (string) RT_Event_Manager::get_host_family();

        if (!empty($_POST['start'])) {
            $list = $gi->world_associations($family);
            if (is_wp_error($list)) {
                $this->fail($list);
            }
            self::save(array(
                'family'   => $family,
                'total'    => count($list),
                'queue'    => $list,
                'officers' => array(),
                'none'     => array(),
                'errors'   => array(),
                'denied'   => 0,
                'finished' => 0,
            ));
            wp_send_json_success(array('done' => 0, 'total' => count($list), 'finished' => false));
        }

        $state = self::state();
        if ($state && !empty($_POST['unread'])) {
            // Read the boards that failed once more; keep everything found.
            $keep = array();
            foreach ($state['errors'] as $e) {
                if (is_array($e) && $e['id']) {
                    $state['queue'][] = array('id' => $e['id'], 'name' => $e['name']);
                } else {
                    $keep[] = $e;
                }
            }
            $state['errors']   = $keep;
            $state['finished'] = 0;
        }
        if (!$state || empty($state['queue'])) {
            wp_send_json_error(array('message' => __('The scan is no longer available. Please start it again.', 'rt-event-manager')));
        }
        $state += array('silent' => 0);
        $level  = $state['queue'][0];
        $tries  = isset($level['tries']) ? (int) $level['tries'] : 0;
        // Counted before reading, so a request the server itself cuts off
        // counts too and cannot block the scan for good.
        $state['queue'][0]['tries'] = $tries + 1;
        self::save($state);
        $board = $tries < self::MAX_TRIES
            ? $gi->world_national_board($level['id'], $state['family'], $tries ? 35 : 25)
            : new WP_Error('no_answer', __('.WORLD did not answer', 'rt-event-manager'));
        $last  = $tries + 1 >= self::MAX_TRIES;
        if (is_wp_error($board) && self::no_answer($board)) {
            $state['silent']++;
            if (!$last) {
                // Slow right now: try it again after the others.
                $state['queue'][] = $state['queue'][0];
                array_shift($state['queue']);
            } else {
                $state['errors'][] = array('id' => $level['id'], 'name' => $level['name'], 'message' => __('.WORLD did not answer', 'rt-event-manager'));
                array_shift($state['queue']);
            }
            if ($state['silent'] >= self::MAX_SILENT && $state['queue']) {
                $state['silent'] = 0;
                self::save($state);
                wp_send_json_error(array('message' => __('.WORLD is not answering at the moment. Please continue later.', 'rt-event-manager'), 'wait' => 0));
            }
            $this->step_done($state);
        }
        $state['silent'] = 0;
        if (is_wp_error($board)) {
            $status = self::http_status($board);
            $state['denied'] = 403 === $status ? $state['denied'] + 1 : 0;
            if (in_array($status, array(401, 429), true) || $state['denied'] >= 3) {
                $this->fail($board, $state, $tries); // the association stays in the queue
            }
            $state['errors'][] = array('id' => $level['id'], 'name' => $level['name'], 'message' => $board->get_error_message());
        } elseif ($board['national']) {
            $state['denied'] = 0;
            $count = 0;
            foreach ($board['members'] as $m) {
                $role = self::role($m['function']);
                if ('' === $role) {
                    continue;
                }
                $count++;
                $officer = array(
                    'role'        => $role,
                    'function'    => $m['function'],
                    'name'        => trim($m['first_name'] . ' ' . $m['last_name']),
                    'member_id'   => (string) $m['world_id'],
                    'association' => '' !== $board['association'] ? $board['association'] : $level['name'],
                    'domain'      => $board['domain'],
                    'emails'      => array(),
                );
                // Not certain by ID? Shared email addresses may settle it.
                $match = $this->match($officer);
                if ('id' !== $match['by'] && '' !== $officer['member_id']) {
                    $emails = $gi->world_member_emails($officer['member_id']);
                    if (is_wp_error($emails)) {
                        if (in_array(self::http_status($emails), array(401, 429), true)) {
                            $this->fail($emails, $state, $tries);
                        }
                        $emails = array(); // private or no answer: go by the name
                    }
                    $officer['emails'] = $emails;
                }
                $state['officers'][] = $officer;
            }
            if (!$count) {
                $state['none'][] = array(
                    'name'      => $level['name'],
                    'functions' => array_values(array_unique(array_filter(wp_list_pluck($board['members'], 'function')))),
                );
            }
        } else {
            $state['denied']   = 0;
            $state['errors'][] = array('id' => 0, 'name' => $level['name'], 'message' => __('not a national association on .WORLD', 'rt-event-manager'));
        }
        array_shift($state['queue']);
        $this->step_done($state);
    }

    /** Save the progress and report it to the page. */
    private function step_done($state) {
        if (!$state['queue']) {
            $state['finished'] = time();
        }
        self::save($state);
        wp_send_json_success(array(
            'done'     => $state['total'] - count($state['queue']),
            'total'    => $state['total'],
            'finished' => !$state['queue'],
        ));
    }

    /** Timeout, connection problem or a .WORLD server error. */
    private static function no_answer($error) {
        $status = self::http_status($error);
        return 0 === $status || $status >= 500;
    }

    private static function http_status($error) {
        $data = $error->get_error_data();
        return is_array($data) && isset($data['status']) ? (int) $data['status'] : 0;
    }

    /**
     * Stop a step; `wait` tells the page to pause and repeat it. This is not
     * the board's fault, so the attempt is not counted ($state as saved).
     */
    private function fail($error, $state = null, $tries = 0) {
        if ($state) {
            $saved = self::state();
            if ($saved && $saved['queue']) {
                $saved['queue'][0]['tries'] = $tries;
                self::save($saved);
            }
        }
        wp_send_json_error(array(
            'message' => $error->get_error_message(),
            'wait'    => 429 === self::http_status($error) ? 60 : 0,
        ));
    }

    /* ---------------------------------------------------------------------
     * Apply
     * ------------------------------------------------------------------- */

    /** Set the ticked matches as delegates. */
    public function apply() {
        if (!self::allowed()) {
            wp_die(esc_html__('Permission denied.', 'rt-event-manager'));
        }
        check_admin_referer(self::NONCE);
        $state  = self::state();
        $picked = isset($_POST['pick']) && is_array($_POST['pick']) ? array_map('sanitize_text_field', wp_unslash($_POST['pick'])) : array();
        $set    = array();
        $failed = array();
        foreach ($state ? $state['officers'] : array() as $i => $officer) {
            $match = $this->match($officer);
            foreach ($match['tickets'] as $t) {
                if (!in_array($i . ':' . $t['id'], $picked, true) || RT_Event_Manager_Delegate_Tour::ticket_is_delegate($t)) {
                    continue;
                }
                $reason = $this->make_delegate($t, $officer);
                if ('' === $reason) {
                    $set[] = $t['holder_name'];
                } else {
                    $failed[] = $t['holder_name'] . ' (' . $reason . ')';
                }
            }
        }
        $msg = array();
        if ($set) {
            $msg[] = sprintf(_n('%1$d delegate set: %2$s.', '%1$d delegates set: %2$s.', count($set), 'rt-event-manager'), count($set), implode(', ', $set));
        }
        if ($failed) {
            $msg[] = sprintf(__('Not set: %s', 'rt-event-manager'), implode('; ', $failed));
        }
        RT_Event_Manager::instance()->set_admin_flash($msg ? implode(' ', $msg) : __('Nobody was selected.', 'rt-event-manager'), $set && !$failed ? 'success' : 'error');
        wp_safe_redirect(admin_url('admin.php?page=rt-event-manager-delegates'));
        exit;
    }

    /**
     * Make the holder of a ticket a delegate, under the same rules as the
     * Delegates page: the account when it is their own ticket, else (bought by
     * someone else) the ticket itself.
     *
     * @return string '' on success, else why not.
     */
    private function make_delegate($ticket, $officer) {
        $host = RT_Event_Manager::get_host_family();
        $uid  = $ticket['_own'];
        if (!$uid) {
            $family = (string) $ticket['rti_family'];
            if ('' === $family || (int) $family !== $host) {
                return sprintf(__('the ticket is not registered under %s', 'rt-event-manager'), RT_Event_Manager::get_family_label($host));
            }
            RT_Event_Manager::instance()->update_ticket($ticket['id'], array('is_delegate' => 1, 'delegate_requested' => 0));
            return '';
        }
        // An association is required; .WORLD just told us which one.
        $fill = '' === RT_Event_Manager::delegate_user_association($uid) && '' !== $officer['association'];
        if ($fill && RT_Event_Manager::is_delegate_eligible($uid)) {
            update_user_meta($uid, 'rti_association', $officer['association']);
            if ('' === trim((string) $ticket['association'])) {
                RT_Event_Manager::instance()->update_ticket($ticket['id'], array('association' => $officer['association']));
            }
        }
        $reason = RT_Event_Manager::delegate_block_reason($uid);
        if ('' === $reason) {
            update_user_meta($uid, 'rti_delegate', 'delegate');
            delete_user_meta($uid, 'rti_delegate_requested');
        }
        return $reason;
    }

    /* ---------------------------------------------------------------------
     * Delegates page section
     * ------------------------------------------------------------------- */

    public function render() {
        if (!self::allowed()) {
            return;
        }
        echo '<h2>' . esc_html__('Find delegates on .WORLD', 'rt-event-manager') . '</h2>';
        echo '<p class="description" style="max-width:780px">' . esc_html(sprintf(
            /* translators: %s: hosting family */
            __('Reads the board of every %s association on .WORLD and looks for its National President and National I.R.O. among all valid event tickets. You review the matches before anyone is made a delegate.', 'rt-event-manager'),
            RT_Event_Manager::get_family_label(RT_Event_Manager::get_host_family())
        )) . '</p>';

        $state = self::state();
        if (RT_Event_Manager_Group_Import::instance()->has_world_session()) {
            $again  = $state && $state['finished'];
            $paused = $state && $state['queue'];
            $unread = $again && array_filter($state['errors'], function ($e) {
                return is_array($e) && $e['id'];
            });
            echo '<p>';
            if ($paused) {
                echo '<button type="button" class="button button-primary" data-rti-scan="">' . esc_html(sprintf(
                    /* translators: 1: boards read, 2: boards in total */
                    __('Continue scan (%1$d of %2$d read)', 'rt-event-manager'),
                    $state['total'] - count($state['queue']), $state['total']
                )) . '</button> ';
            } elseif ($unread) {
                echo '<button type="button" class="button button-primary" data-rti-scan="unread">' . esc_html__('Try the unread boards again', 'rt-event-manager') . '</button> ';
            }
            echo '<button type="button" class="button' . ($again || $paused ? '' : ' button-primary') . '" data-rti-scan="start">' . ($again || $paused ? esc_html__('Start a new scan', 'rt-event-manager') : esc_html__('Scan national boards', 'rt-event-manager')) . '</button> <progress id="rti-dl-progress" value="0" max="1" hidden></progress> <span id="rti-dl-status" role="status"></span></p>';
            $this->script();
        } else {
            echo '<p><a class="button" href="' . esc_url(RT_Event_Manager_Group_Import::world_signin_url()) . '">' . esc_html__('Sign in to .WORLD on the Group Import page', 'rt-event-manager') . '</a></p>';
        }
        if ($state && ($state['finished'] || $state['officers'])) {
            $this->render_results($state);
        }
    }

    private function render_results($state) {
        $by_label = array(
            'id'         => __('.WORLD member', 'rt-event-manager'),
            'email'      => __('Email', 'rt-event-manager'),
            'name_assoc' => __('Name and association', 'rt-event-manager'),
            'name'       => __('Name only — please check', 'rt-event-manager'),
        );
        $rows    = '';
        $found   = 0;
        $open    = 0;
        $missing = array();
        foreach ($state['officers'] as $i => $o) {
            $match = $this->match($o);
            $who   = $o['name'] . ' — ' . self::role_label($o['role']) . ', ' . $o['association'];
            if (!$match['tickets']) {
                $missing[] = $who;
                continue;
            }
            $found++;
            $sure = 'name' !== $match['by'] && 1 === count($match['tickets']);
            foreach ($match['tickets'] as $t) {
                $is   = RT_Event_Manager_Delegate_Tour::ticket_is_delegate($t);
                $open += $is ? 0 : 1;
                $order = $t['order_id'] ? wc_get_order($t['order_id']) : null;
                $num   = $order ? '<a href="' . esc_url($order->get_edit_order_url()) . '">#' . esc_html($order->get_order_number()) . '</a>' : esc_html__('no order', 'rt-event-manager');
                $rows .= '<tr><th class="check-column">' . ($is ? '' : '<input type="checkbox" name="pick[]" value="' . esc_attr($i . ':' . $t['id']) . '" aria-label="' . esc_attr($t['holder_name']) . '"' . checked($sure, true, false) . ' />') . '</th>'
                    . '<td>' . esc_html($o['association']) . '</td>'
                    . '<td>' . esc_html(self::role_label($o['role'])) . '<br /><small>' . esc_html($o['function']) . '</small></td>'
                    . '<td>' . esc_html($o['name']) . '</td>'
                    . '<td>' . esc_html('' !== $t['holder_name'] ? $t['holder_name'] : '—') . ' (' . $num . ')<br /><small>' . esc_html(trim($t['rti_club'] . ' · ' . $t['_assoc'], ' ·')) . '</small></td>'
                    . '<td>' . esc_html($by_label[$match['by']]) . '</td>'
                    . '<td>' . ($is ? esc_html__('Already a delegate', 'rt-event-manager') : esc_html__('Not a delegate yet', 'rt-event-manager')) . '</td></tr>';
            }
        }

        echo '<p><strong>' . esc_html(sprintf(
            /* translators: 1: associations, 2: board members found, 3: of those with a ticket, 4: date */
            __('%1$d associations read on %4$s: %2$d National Presidents and I.R.O.s found, %3$d with a valid ticket.', 'rt-event-manager'),
            $state['total'] - count($state['errors']) - count($state['queue']), count($state['officers']), $found, wp_date(get_option('date_format') . ' ' . get_option('time_format'), $state['finished'] ? $state['finished'] : time())
        )) . '</strong></p>';

        if ('' !== $rows) {
            echo '<form method="post" action="' . esc_url(admin_url('admin-post.php')) . '">';
            wp_nonce_field(self::NONCE);
            echo '<input type="hidden" name="action" value="rti_delegate_scan_apply" />';
            echo '<table class="wp-list-table widefat striped"><thead><tr><td class="check-column"></td>';
            foreach (array(__('Association', 'rt-event-manager'), __('Function', 'rt-event-manager'), __('On .WORLD', 'rt-event-manager'), __('Ticket', 'rt-event-manager'), __('Matched by', 'rt-event-manager'), __('Status', 'rt-event-manager')) as $h) {
                echo '<th>' . esc_html($h) . '</th>';
            }
            echo '</tr></thead><tbody>' . $rows . '</tbody></table>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above
            if ($open) {
                echo '<p><button class="button button-primary">' . esc_html__('Set ticked people as delegates', 'rt-event-manager') . '</button></p>';
            }
            echo '</form>';
        }
        $none = array();
        foreach ($state['none'] as $n) {
            $none[] = $n['name'] . ': ' . ($n['functions'] ? implode(', ', $n['functions']) : __('empty board', 'rt-event-manager'));
        }
        $this->render_list(__('No valid ticket found (%d)', 'rt-event-manager'), $missing);
        $this->render_list(__('Boards without a recognised President or I.R.O. (%d)', 'rt-event-manager'), $none);
        $errors = array();
        foreach ($state['errors'] as $e) {
            $errors[] = is_array($e) ? $e['name'] . ': ' . $e['message'] : $e;
        }
        $this->render_list(__('Boards that could not be read (%d)', 'rt-event-manager'), $errors);
    }

    private function render_list($title, $items) {
        if (!$items) {
            return;
        }
        echo '<details style="margin:8px 0"><summary style="cursor:pointer">' . esc_html(sprintf($title, count($items))) . '</summary><ul style="list-style:disc;margin-left:24px">';
        foreach ($items as $item) {
            echo '<li>' . esc_html($item) . '</li>';
        }
        echo '</ul></details>';
    }

    private function script() {
        $cfg = array(
            'url'   => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce(self::NONCE),
            /* translators: 1: boards read, 2: boards in total */
            'step'  => __('Reading national boards: %1$d of %2$d…', 'rt-event-manager'),
            'start' => __('Reading from .WORLD…', 'rt-event-manager'),
            /* translators: %d: seconds */
            'wait'  => __('.WORLD asked us to slow down. Continuing in %d seconds…', 'rt-event-manager'),
            'error' => __('The scan stopped because the server did not answer.', 'rt-event-manager'),
            'retry' => __('Try again', 'rt-event-manager'),
        );
        ?>
        <script>
        (function () {
            var cfg = <?php echo wp_json_encode($cfg, JSON_HEX_TAG | JSON_HEX_AMP); ?>;
            var btns = document.querySelectorAll('[data-rti-scan]'), btn, bar = document.getElementById('rti-dl-progress'), out = document.getElementById('rti-dl-status');
            var mode = '', lost = 0;
            function busy(on) { btns.forEach(function (b) { b.disabled = on; }); }
            function stop(message) { out.textContent = message; busy(false); btn.textContent = cfg.retry; btn.setAttribute('data-rti-scan', mode); }
            function wait(sec) {
                if (sec <= 0) { return call(); }
                out.textContent = cfg.wait.replace('%d', sec);
                setTimeout(function () { wait(sec - 1); }, 1000);
            }
            function call() {
                var body = new URLSearchParams({ action: 'rti_delegate_scan', _ajax_nonce: cfg.nonce });
                if (mode) { body.append(mode, '1'); }
                fetch(cfg.url, { method: 'POST', credentials: 'same-origin', body: body })
                    .then(function (r) { return r.json(); })
                    .then(function (r) {
                        var d = r.data || {};
                        if (!r.success) { return d.wait ? wait(d.wait) : stop(d.message || cfg.error); }
                        mode = ''; lost = 0;
                        bar.hidden = false; bar.max = d.total; bar.value = d.done;
                        out.textContent = cfg.step.replace('%1$d', d.done).replace('%2$d', d.total);
                        if (d.finished) { window.location.reload(); } else { call(); }
                    })
                    // Our own server gave up on the request: repeat the step a few times.
                    .catch(function () { if (++lost < 4) { setTimeout(call, 3000); } else { lost = 0; stop(cfg.error); } });
            }
            // After an error the button continues where the scan stopped.
            btns.forEach(function (b) {
                b.addEventListener('click', function () { btn = b; mode = b.getAttribute('data-rti-scan'); busy(true); out.textContent = cfg.start; call(); });
            });
        })();
        </script>
        <?php
    }
}
