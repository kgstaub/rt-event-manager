<?php
/**
 * Columns of the All Tickets overview and its Excel export.
 *
 * One definition drives both, so the export always matches the list on screen.
 * Which columns are shown, and in which order, is each admin's own setting.
 *
 * @package RT_Event_Manager
 */

if (!defined('ABSPATH')) {
    exit;
}

class RT_Event_Manager_Ticket_Columns {

    const USER_META = 'rti_ticket_columns';
    const ACTION    = 'rti_save_ticket_columns';
    const CAP       = 'edit_shop_orders';

    private static $instance = null;

    /** Request cache of orders (several tickets share one). */
    private static $orders = array();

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
     * All available columns, in their default order.
     * `type` is the Excel cell type (text unless given); `hidden` columns are
     * off until switched on.
     */
    public static function all() {
        return array(
            'status'       => array('label' => __('Status', 'rt-event-manager'), 'width' => 80),
            'order'        => array('label' => __('Order', 'rt-event-manager'), 'width' => 60, 'type' => 'number'),
            'order_date'   => array('label' => __('Order Date', 'rt-event-manager'), 'width' => 90, 'type' => 'date'),
            'number'       => array('label' => __('#', 'rt-event-manager'), 'width' => 40, 'type' => 'number'),
            'type'         => array('label' => __('Type', 'rt-event-manager'), 'width' => 80),
            'product'      => array('label' => __('Product', 'rt-event-manager'), 'width' => 130),
            'parent'       => array('label' => __('Main ticket / Guardian', 'rt-event-manager'), 'width' => 110),
            'holder'       => array('label' => __('Holder Name', 'rt-event-manager'), 'width' => 120),
            'ticket_phone' => array('label' => __('Ticket Phone', 'rt-event-manager'), 'width' => 110),
            'country'      => array('label' => __('Country', 'rt-event-manager'), 'width' => 70),
            'family'       => array('label' => __('RTI Family', 'rt-event-manager'), 'width' => 90),
            'club'         => array('label' => __('Club', 'rt-event-manager'), 'width' => 120),
            'dietary'      => array('label' => __('Dietary', 'rt-event-manager'), 'width' => 100),
            'world_id'     => array('label' => __('.WORLD ID', 'rt-event-manager'), 'width' => 90),
            'qr_code'      => array('label' => __('QR Code', 'rt-event-manager'), 'width' => 140),
            'voucher'      => array('label' => __('Voucher', 'rt-event-manager'), 'width' => 100),
            'phone'        => array('label' => __('Phone', 'rt-event-manager'), 'width' => 110),
            'function'     => array('label' => __('Function / Role', 'rt-event-manager'), 'width' => 110),
            'email'        => array('label' => __('Email', 'rt-event-manager'), 'width' => 170),
            'dob'          => array('label' => __('Date of Birth', 'rt-event-manager'), 'width' => 90, 'type' => 'date', 'hidden' => true),
            'allergies'    => array('label' => __('Allergy details', 'rt-event-manager'), 'width' => 120, 'hidden' => true),
        );
    }

    /**
     * The current admin's layout: every column key in order => shown or not.
     * Columns added by a later version go last, with their default visibility.
     */
    public static function layout() {
        $all   = self::all();
        $saved = get_user_meta(get_current_user_id(), self::USER_META, true);
        $out   = array();
        if (is_array($saved)) {
            foreach ($saved as $key => $shown) {
                if (isset($all[$key])) {
                    $out[$key] = (bool) $shown;
                }
            }
        }
        foreach ($all as $key => $col) {
            if (!isset($out[$key])) {
                $out[$key] = empty($col['hidden']);
            }
        }
        return $out;
    }

    /** Columns to show, in order: key => definition. */
    public static function visible() {
        $all = self::all();
        $out = array();
        foreach (array_keys(array_filter(self::layout())) as $key) {
            $out[$key] = $all[$key];
        }
        return $out;
    }

    private static function order($order_id) {
        $order_id = absint($order_id);
        if (!array_key_exists($order_id, self::$orders)) {
            self::$orders[$order_id] = $order_id ? wc_get_order($order_id) : null;
        }
        return self::$orders[$order_id];
    }

    public static function status_labels() {
        return array(
            'valid'      => __('Valid', 'rt-event-manager'),
            'draft'      => __('Draft', 'rt-event-manager'),
            'checked_in' => __('Checked In', 'rt-event-manager'),
            'invalid'    => __('Invalid', 'rt-event-manager'),
            'cancelled'  => __('Cancelled', 'rt-event-manager'),
            'refunded'   => __('Refunded', 'rt-event-manager'),
        );
    }

    /**
     * Plain value of a column for a ticket row ('' when there is none).
     * Dates are returned as Y-m-d.
     *
     * @param array $columns Visible columns (allergy details join Dietary
     *                       when they have no column of their own).
     */
    public static function value($key, $ticket, $columns) {
        $get = function ($field) use ($ticket) {
            return isset($ticket[$field]) ? trim((string) $ticket[$field]) : '';
        };
        switch ($key) {
            case 'status':
                $labels = self::status_labels();
                $status = '' !== $get('status') ? $get('status') : 'draft';
                return isset($labels[$status]) ? $labels[$status] : ucfirst($status);
            case 'order':
                return absint($ticket['order_id']);
            case 'number':
                return intval($ticket['ticket_index']) + 1;
            case 'type':
                return RT_Event_Manager::ticket_kind_label($ticket);
            case 'product':
                return '' !== $get('product_name') ? $get('product_name') : __('(deleted)', 'rt-event-manager');
            case 'parent':
                return RT_Event_Manager::ticket_parent_label($ticket);
            case 'holder':
                return $get('holder_name');
            case 'ticket_phone':
                return $get('phone');
            case 'family':
                $family = $get('rti_family');
                return '' !== $family && isset(RT_Event_Manager::$family_options[absint($family)]) ? RT_Event_Manager::$family_options[absint($family)] : '';
            case 'club':
                return $get('rti_club');
            case 'dietary':
                $options = RT_Event_Manager::get_dietary_options(false);
                $diet    = $get('dietary');
                $label   = isset($options[$diet]) ? $options[$diet] : $diet;
                if ('allergies' === $diet && '' !== $get('allergy_details') && !isset($columns['allergies'])) {
                    $label .= ' (' . $get('allergy_details') . ')';
                }
                return $label;
            case 'allergies':
                return $get('allergy_details');
            case 'world_id':
                return $get('world_id');
            case 'qr_code':
                return $get('qr_code_url');
            case 'dob':
                return '0000-00-00' === $get('dob') ? '' : $get('dob');
            case 'email':
                // The account the ticket belongs to now; the buyer otherwise.
                $owner = $get('owner_user_id') ? get_userdata(absint($ticket['owner_user_id'])) : false;
                if ($owner && $owner->user_email) {
                    return $owner->user_email;
                }
                $order = self::order($ticket['order_id']);
                return $order ? (string) $order->get_billing_email() : '';
        }

        // Order details.
        $order = self::order($ticket['order_id']);
        if (!$order) {
            return '';
        }
        if ('order_date' === $key) {
            $date = $order->get_date_created();
            return $date ? $date->date('Y-m-d') : '';
        }
        if ('country' === $key) {
            return (string) $order->get_billing_country();
        }
        // Buyer details: only on the first ticket of the order.
        if (0 !== intval($ticket['ticket_index'])) {
            return '';
        }
        switch ($key) {
            case 'voucher':
                return implode(', ', $order->get_coupon_codes());
            case 'phone':
                return (string) $order->get_billing_phone();
            case 'function':
                return (string) $order->get_meta('_rti_function');
        }
        return '';
    }

    /** Escaped HTML for a column's cell in the overview. */
    public static function cell($key, $ticket, $columns, $status_colors) {
        $value = self::value($key, $ticket, $columns);
        if ('' === $value) {
            // Buyer details are left blank (not "none") on an order's other tickets.
            $buyer_only = in_array($key, array('voucher', 'phone', 'function'), true) && 0 !== intval($ticket['ticket_index']);
            return $buyer_only ? '' : '<span style="color:#999;">—</span>';
        }
        switch ($key) {
            case 'status':
                $status = !empty($ticket['status']) ? $ticket['status'] : 'draft';
                $color  = isset($status_colors[$status]) ? $status_colors[$status] : '#999';
                return '<span style="display:inline-block;padding:2px 8px;border-radius:3px;font-size:12px;font-weight:600;color:#fff;background:' . esc_attr($color) . ';">' . esc_html($value) . '</span>';
            case 'order':
                $order = self::order($value);
                return $order
                    ? '<a href="' . esc_url($order->get_edit_order_url()) . '" title="' . esc_attr__('Edit order', 'rt-event-manager') . '"><strong>#' . esc_html($value) . '</strong></a>'
                    : '#' . esc_html($value);
            case 'order_date':
            case 'dob':
                return esc_html(mysql2date(get_option('date_format'), $value));
            case 'holder':
                return '<strong>' . esc_html($value) . '</strong>';
            case 'world_id':
                return '<code>' . esc_html($value) . '</code>';
            case 'qr_code':
                return '<code style="font-size:11px;word-break:break-all;">' . esc_html($value) . '</code>';
            case 'email':
                return '<a href="' . esc_url('mailto:' . $value) . '" style="word-break:break-all;">' . esc_html($value) . '</a>';
        }
        return esc_html($value);
    }

    /** Write the header and all tickets to a worksheet. */
    public static function fill_sheet($sheet, $tickets) {
        $columns = self::visible();
        $string  = \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING;
        $number  = \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_NUMERIC;

        $c = 1;
        foreach ($columns as $col) {
            $letter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c++);
            $sheet->setCellValueExplicit($letter . '1', $col['label'], $string);
            $sheet->getColumnDimension($letter)->setAutoSize(true);
        }
        $sheet->getStyle('A1:' . $letter . '1')->applyFromArray(array(
            'font' => array('bold' => true),
            'fill' => array(
                'fillType'   => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => array('rgb' => 'CCCCCC'),
            ),
        ));
        $sheet->freezePane('A2');

        $row = 2;
        foreach ($tickets as $ticket) {
            $c = 1;
            foreach ($columns as $key => $col) {
                $cell  = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($c++) . $row;
                $value = self::value($key, $ticket, $columns);
                if ('' === $value) {
                    continue;
                }
                $type = isset($col['type']) ? $col['type'] : 'text';
                if ('date' === $type) {
                    $serial = \PhpOffice\PhpSpreadsheet\Shared\Date::stringToExcel($value);
                    if (false !== $serial) {
                        $sheet->setCellValueExplicit($cell, $serial, $number);
                        $sheet->getStyle($cell)->getNumberFormat()->setFormatCode('yyyy-mm-dd');
                        continue;
                    }
                }
                // Text stays text: keeps the + of phone numbers and the zeros
                // of IDs, and never runs a value as a formula.
                $sheet->setCellValueExplicit($cell, $value, 'number' === $type ? $number : $string);
            }
            $row++;
        }
    }

    /** Save (or reset) the current admin's columns, then return to the list. */
    public function save() {
        if (!current_user_can(self::CAP)) {
            wp_die(esc_html__('Permission denied.', 'rt-event-manager'));
        }
        check_admin_referer(self::ACTION);

        $back = wp_get_referer();
        $back = remove_query_arg(array('rti_columns', 'rti_counts'), $back ? $back : admin_url('admin.php?page=rt-event-manager'));
        $uid  = get_current_user_id();

        if (isset($_POST['reset'])) {
            delete_user_meta($uid, self::USER_META);
            wp_safe_redirect(add_query_arg('rti_columns', 'reset', $back));
            exit;
        }

        $all   = self::all();
        $order = isset($_POST['order']) && is_array($_POST['order']) ? array_map('sanitize_key', wp_unslash($_POST['order'])) : array();
        $show  = isset($_POST['show']) && is_array($_POST['show']) ? array_map('sanitize_key', wp_unslash($_POST['show'])) : array();
        $save  = array();
        foreach ($order as $key) {
            if (isset($all[$key])) {
                $save[$key] = in_array($key, $show, true) ? 1 : 0;
            }
        }
        if (!array_filter($save)) {
            wp_safe_redirect(add_query_arg('rti_columns', 'none', $back));
            exit;
        }
        update_user_meta($uid, self::USER_META, $save);
        wp_safe_redirect(add_query_arg('rti_columns', 'saved', $back));
        exit;
    }

    /** The "Columns" panel above the list. */
    public static function render_panel() {
        $result   = isset($_GET['rti_columns']) ? sanitize_key(wp_unslash($_GET['rti_columns'])) : '';
        $messages = array(
            'saved' => array('success', __('Columns saved. The Excel export uses the same columns.', 'rt-event-manager')),
            'reset' => array('success', __('Columns reset to the default.', 'rt-event-manager')),
            'none'  => array('error', __('Choose at least one column.', 'rt-event-manager')),
        );
        if (isset($messages[$result])) {
            echo '<div class="notice notice-' . esc_attr($messages[$result][0]) . ' is-dismissible"><p>' . esc_html($messages[$result][1]) . '</p></div>';
        }

        $all = self::all();
        wp_enqueue_script('jquery-ui-sortable');
        wp_add_inline_script('jquery-ui-sortable', self::script());
        ?>
        <style>
            #rti-columns { margin: 8px 0; max-width: 1000px; }
            #rti-columns > summary { cursor: pointer; display: inline-block; }
            #rti-columns form { background: #fff; border: 1px solid #c3c4c7; padding: 12px 16px; margin-top: 8px; }
            #rti-columns ol { columns: 230px; column-gap: 16px; margin: 12px 0; padding: 0; list-style: none; }
            #rti-columns li { display: flex; align-items: center; gap: 6px; break-inside: avoid; margin: 0 0 4px; padding: 4px 8px; background: #f6f7f7; border: 1px solid #dcdcde; cursor: move; }
            #rti-columns li label { flex: 1; }
            #rti-columns li button { padding: 0; border: 0; background: none; color: #2271b1; cursor: pointer; }
            #rti-columns .rti-col-placeholder { visibility: visible; background: #fff; border: 1px dashed #2271b1; height: 22px; }
            .rti-overview-scroll { overflow-x: auto; }
        </style>
        <details id="rti-columns"<?php echo 'none' === $result ? ' open' : ''; ?>>
            <summary class="button"><?php esc_html_e('Columns', 'rt-event-manager'); ?></summary>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <input type="hidden" name="action" value="<?php echo esc_attr(self::ACTION); ?>" />
                <?php wp_nonce_field(self::ACTION); ?>
                <p class="description"><?php esc_html_e('Tick the columns to show and drag them into order (or use the arrows). This applies to your own list and Excel export.', 'rt-event-manager'); ?></p>
                <ol>
                    <?php foreach (self::layout() as $key => $shown) : $label = $all[$key]['label']; ?>
                        <li>
                            <input type="hidden" name="order[]" value="<?php echo esc_attr($key); ?>" />
                            <label><input type="checkbox" name="show[]" value="<?php echo esc_attr($key); ?>" <?php checked($shown); ?> /> <?php echo esc_html($label); ?></label>
                            <button type="button" data-move="up" aria-label="<?php echo esc_attr(sprintf(__('Move %s up', 'rt-event-manager'), $label)); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
                            <button type="button" data-move="down" aria-label="<?php echo esc_attr(sprintf(__('Move %s down', 'rt-event-manager'), $label)); ?>"><span class="dashicons dashicons-arrow-down-alt2"></span></button>
                        </li>
                    <?php endforeach; ?>
                </ol>
                <button type="submit" class="button button-primary"><?php esc_html_e('Save columns', 'rt-event-manager'); ?></button>
                <button type="submit" class="button" name="reset" value="1"><?php esc_html_e('Reset to default', 'rt-event-manager'); ?></button>
            </form>
        </details>
        <?php
    }

    private static function script() {
        return <<<'JS'
jQuery(function ($) {
    var $list = $('#rti-columns ol');
    $list.sortable({ placeholder: 'rti-col-placeholder', cancel: 'button' });
    $list.on('click', 'button[data-move]', function () {
        var $li = $(this).closest('li');
        if ($(this).data('move') === 'up') { $li.prev().before($li); } else { $li.next().after($li); }
        this.focus();
    });
});
JS;
    }
}
