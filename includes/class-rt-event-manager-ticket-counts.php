<?php
/**
 * Which tickets the summary boxes on All Tickets count.
 *
 * Each admin chooses the statuses and products that count. The setting only
 * affects the summary boxes, not the list or its filters.
 *
 * @package RT_Event_Manager
 */

defined('ABSPATH') || exit;

class RT_Event_Manager_Ticket_Counts {

    const USER_META = 'rti_ticket_counts';
    const ACTION    = 'rti_save_ticket_counts';
    const CAP       = 'edit_shop_orders';

    private static $instance = null;

    public static function instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        add_action('admin_post_' . self::ACTION, array($this, 'save'));
    }

    /**
     * The current admin's choice. Products are stored as exclusions, so a
     * product added later is counted until it is unticked.
     *
     * @return array { statuses: string[], excluded: int[] }
     */
    public static function settings() {
        $saved = get_user_meta(get_current_user_id(), self::USER_META, true);
        $saved = is_array($saved) ? $saved : array();
        return array(
            'statuses' => isset($saved['statuses']) ? array_values(array_intersect(array_keys(RT_Event_Manager_Ticket_Columns::status_labels()), (array) $saved['statuses'])) : array('valid', 'draft'),
            'excluded' => isset($saved['excluded']) ? array_map('absint', (array) $saved['excluded']) : array(),
        );
    }

    /** Products that have tickets: id => name (0 = tickets without a product). */
    private static function products() {
        global $wpdb;
        $rows = $wpdb->get_results(
            "SELECT DISTINCT t.product_id, p.post_title FROM {$wpdb->prefix}rti_tickets t
             LEFT JOIN {$wpdb->posts} p ON p.ID = t.product_id ORDER BY p.post_title ASC",
            ARRAY_A
        );
        $out = array();
        foreach ((array) $rows as $r) {
            $id = absint($r['product_id']);
            if ((string) $r['post_title'] !== '') {
                $out[$id] = $r['post_title'];
            } else {
                $out[$id] = $id ? sprintf(__('#%d (deleted)', 'rt-event-manager'), $id) : __('No product (e.g. staff)', 'rt-event-manager');
            }
        }
        return $out;
    }

    /**
     * Counts for the summary boxes.
     *
     * @return array { total, status: [status => n], family: [id => n], kind: [kind => n] }
     *               Status counts cover the chosen products; the others also
     *               only the chosen statuses.
     */
    public static function get() {
        global $wpdb;
        $set   = self::settings();
        $where = $set['excluded'] ? 'WHERE product_id NOT IN (' . implode(',', $set['excluded']) . ')' : '';
        $rows  = $wpdb->get_results(
            "SELECT status, rti_family, ticket_kind, COUNT(*) AS cnt FROM {$wpdb->prefix}rti_tickets $where GROUP BY status, rti_family, ticket_kind",
            ARRAY_A
        );
        $out = array('total' => 0, 'status' => array(), 'family' => array(), 'kind' => array());
        $add = function (&$list, $key, $n) {
            $list[$key] = (isset($list[$key]) ? $list[$key] : 0) + $n;
        };
        foreach ((array) $rows as $r) {
            $n = (int) $r['cnt'];
            $add($out['status'], $r['status'], $n);
            if (in_array($r['status'], $set['statuses'], true)) {
                $out['total'] += $n;
                $add($out['family'], (string) $r['rti_family'], $n);
                $add($out['kind'], '' !== (string) $r['ticket_kind'] ? $r['ticket_kind'] : 'event', $n);
            }
        }
        return $out;
    }

    public function save() {
        if (!current_user_can(self::CAP)) {
            wp_die(esc_html__('Permission denied.', 'rt-event-manager'));
        }
        check_admin_referer(self::ACTION);
        $uid  = get_current_user_id();
        $back = wp_get_referer();
        $back = remove_query_arg(array('rti_columns', 'rti_counts'), $back ? $back : admin_url('admin.php?page=rt-event-manager'));

        if (isset($_POST['reset'])) {
            delete_user_meta($uid, self::USER_META);
        } else {
            $statuses = isset($_POST['statuses']) && is_array($_POST['statuses']) ? array_map('sanitize_key', wp_unslash($_POST['statuses'])) : array();
            $listed   = isset($_POST['listed']) && is_array($_POST['listed']) ? array_map('absint', $_POST['listed']) : array();
            $products = isset($_POST['products']) && is_array($_POST['products']) ? array_map('absint', $_POST['products']) : array();
            update_user_meta($uid, self::USER_META, array(
                'statuses' => array_values(array_intersect(array_keys(RT_Event_Manager_Ticket_Columns::status_labels()), $statuses)),
                'excluded' => array_values(array_diff($listed, $products)),
            ));
        }
        wp_safe_redirect(add_query_arg('rti_counts', 'saved', $back));
        exit;
    }

    /** The "Counted tickets" panel under the summary boxes. */
    public static function render_panel() {
        $set      = self::settings();
        $labels   = RT_Event_Manager_Ticket_Columns::status_labels();
        $products = self::products();
        $counted  = array_diff_key($products, array_flip($set['excluded']));
        $summary  = sprintf(
            /* translators: 1: statuses, 2: products counted, 3: products in total */
            __('Counted: %1$s — %2$d of %3$d products', 'rt-event-manager'),
            $set['statuses'] ? implode(', ', array_intersect_key($labels, array_flip($set['statuses']))) : __('no status', 'rt-event-manager'),
            count($counted),
            count($products)
        );
        if (isset($_GET['rti_counts'])) {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Counted tickets updated.', 'rt-event-manager') . '</p></div>';
        }
        ?>
        <details id="rti-counts" style="margin:0 0 16px;max-width:1000px;">
            <summary style="cursor:pointer;"><span class="button"><?php esc_html_e('Counted tickets', 'rt-event-manager'); ?></span> <span class="description"><?php echo esc_html($summary); ?></span></summary>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" style="background:#fff;border:1px solid #c3c4c7;padding:12px 16px;margin-top:8px;">
                <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION); ?>" />
                <?php wp_nonce_field(self::ACTION); ?>
                <p class="description"><?php esc_html_e('Choose what the total, family and type boxes count. This is your own setting; it does not change the list below.', 'rt-event-manager'); ?></p>
                <fieldset style="margin:12px 0;">
                    <legend><strong><?php esc_html_e('Status', 'rt-event-manager'); ?></strong></legend>
                    <?php foreach ($labels as $key => $label) : ?>
                        <label style="display:inline-block;margin:6px 16px 0 0;"><input type="checkbox" name="statuses[]" value="<?php echo esc_attr($key); ?>" <?php checked(in_array($key, $set['statuses'], true)); ?> /> <?php echo esc_html($label); ?></label>
                    <?php endforeach; ?>
                </fieldset>
                <fieldset style="margin:12px 0;">
                    <legend><strong><?php esc_html_e('Product', 'rt-event-manager'); ?></strong></legend>
                    <div style="columns:260px;">
                    <?php foreach ($products as $id => $label) : ?>
                        <label style="display:block;margin-top:6px;break-inside:avoid;"><input type="hidden" name="listed[]" value="<?php echo esc_attr($id); ?>" /><input type="checkbox" name="products[]" value="<?php echo esc_attr($id); ?>" <?php checked(isset($counted[$id])); ?> /> <?php echo esc_html($label); ?></label>
                    <?php endforeach; ?>
                    </div>
                </fieldset>
                <button type="submit" class="button button-primary"><?php esc_html_e('Save counted tickets', 'rt-event-manager'); ?></button>
                <button type="submit" class="button" name="reset" value="1"><?php esc_html_e('Reset to default', 'rt-event-manager'); ?></button>
            </form>
        </details>
        <?php
    }
}
