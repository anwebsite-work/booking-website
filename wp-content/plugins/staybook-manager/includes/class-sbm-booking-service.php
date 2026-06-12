<?php

if (! defined('ABSPATH')) {
    exit;
}

class SBM_Booking_Service {
    public function bookings_table() {
        global $wpdb;
        return $wpdb->prefix . 'sbm_bookings';
    }

    public function blocks_table() {
        global $wpdb;
        return $wpdb->prefix . 'sbm_blocks';
    }

    public function calculate_price($property_id, $check_in, $check_out, $guests) {
        $details = sbm_get_property_details($property_id);
        $nights  = sbm_get_date_diff($check_in, $check_out);

        if ($nights < 1) {
            return new WP_Error('invalid_dates', 'Ngay nhan va tra phong khong hop le.');
        }

        $subtotal = 0;
        $cursor   = new DateTimeImmutable($check_in);
        $end      = new DateTimeImmutable($check_out);

        while ($cursor < $end) {
            $weekday = (int) $cursor->format('N');
            $price   = $details['base_price'];

            if (in_array($weekday, array(5, 6), true) && $details['weekend_price'] > 0) {
                $price = $details['weekend_price'];
            }

            $subtotal += $price;
            $cursor = $cursor->modify('+1 day');
        }

        $extra_guests    = max(0, (int) $guests - (int) $details['included_guests']);
        $extra_guest_fee = $extra_guests * $details['extra_guest_fee'] * $nights;
        $cleaning_fee    = $details['cleaning_fee'];
        $service_type    = sbm_get_setting('service_fee_type', 'percent');
        $service_amount  = (float) sbm_get_setting('service_fee_amount', 0);
        $service_fee     = 'percent' === $service_type ? (($subtotal + $extra_guest_fee) * $service_amount / 100) : $service_amount;
        $total           = $subtotal + $extra_guest_fee + $cleaning_fee + $service_fee;

        return array(
            'nights'          => $nights,
            'subtotal'        => $subtotal + $extra_guest_fee,
            'base_subtotal'   => $subtotal,
            'extra_guest_fee' => $extra_guest_fee,
            'cleaning_fee'    => $cleaning_fee,
            'service_fee'     => $service_fee,
            'total_amount'    => $total,
            'currency'        => sbm_get_setting('currency_code', 'VND'),
        );
    }

    public function is_available($property_id, $check_in, $check_out, $exclude_booking_id = 0) {
        global $wpdb;

        $bookings_table = $this->bookings_table();
        $blocks_table   = $this->blocks_table();

        $sql = "SELECT COUNT(*) FROM {$bookings_table}
            WHERE property_id = %d
            AND status IN ('pending','confirmed','checked_in')
            AND check_in < %s
            AND check_out > %s";

        $args = array($property_id, $check_out, $check_in);

        if ($exclude_booking_id) {
            $sql   .= ' AND id != %d';
            $args[] = $exclude_booking_id;
        }

        $bookings_count = (int) $wpdb->get_var($wpdb->prepare($sql, $args));

        if ($bookings_count > 0) {
            return false;
        }

        $blocks_count = (int) $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$blocks_table}
                WHERE property_id = %d
                AND start_date < %s
                AND end_date > %s",
                $property_id,
                $check_out,
                $check_in
            )
        );

        return 0 === $blocks_count;
    }

    public function create_booking($data) {
        global $wpdb;

        $property_id = isset($data['property_id']) ? (int) $data['property_id'] : 0;
        $guests      = isset($data['guests']) ? max(1, (int) $data['guests']) : 1;
        $check_in    = isset($data['check_in']) ? sanitize_text_field(wp_unslash($data['check_in'])) : '';
        $check_out   = isset($data['check_out']) ? sanitize_text_field(wp_unslash($data['check_out'])) : '';
        $notes       = isset($data['notes']) ? sanitize_textarea_field(wp_unslash($data['notes'])) : '';
        $payment     = isset($data['payment_method']) ? sanitize_text_field(wp_unslash($data['payment_method'])) : 'pay_later';

        if ('publish' !== get_post_status($property_id)) {
            return new WP_Error('property_not_found', 'Cho o khong ton tai hoac chua san sang de dat.');
        }

        if ('yes' === sbm_get_setting('require_login_to_book') && ! is_user_logged_in()) {
            return new WP_Error('login_required', 'Ban can dang nhap de dat phong.');
        }

        if ('yes' !== sbm_get_setting('allow_guest_booking') && ! is_user_logged_in()) {
            return new WP_Error('guest_booking_disabled', 'Website hien khong cho phep dat phong khi chua dang nhap.');
        }

        if (sbm_get_date_diff($check_in, $check_out) < 1) {
            return new WP_Error('invalid_dates', 'Ngay nhan va tra phong khong hop le.');
        }

        $details = sbm_get_property_details($property_id);
        if ($guests > $details['max_guests']) {
            return new WP_Error('too_many_guests', 'So luong khach vuot qua suc chua cua cho o.');
        }

        if (! $this->is_available($property_id, $check_in, $check_out)) {
            return new WP_Error('not_available', 'Khoang thoi gian ban chon da het phong hoac bi chan lich.');
        }

        $price = $this->calculate_price($property_id, $check_in, $check_out, $guests);
        if (is_wp_error($price)) {
            return $price;
        }

        $current_user   = wp_get_current_user();
        $customer_name  = isset($data['customer_name']) ? sanitize_text_field(wp_unslash($data['customer_name'])) : '';
        $customer_email = isset($data['customer_email']) ? sanitize_email(wp_unslash($data['customer_email'])) : '';
        $customer_phone = isset($data['customer_phone']) ? sanitize_text_field(wp_unslash($data['customer_phone'])) : '';

        if (is_user_logged_in()) {
            if (! $customer_name) {
                $customer_name = $current_user->display_name;
            }
            if (! $customer_email) {
                $customer_email = $current_user->user_email;
            }
        }

        if (! $customer_name || ! is_email($customer_email)) {
            return new WP_Error('customer_invalid', 'Ten va email cua khach dat phong la bat buoc.');
        }

        $booking_code = 'SBM-' . gmdate('Ymd') . '-' . strtoupper(wp_generate_password(6, false, false));
        $now          = current_time('mysql');
        $status       = sbm_get_setting('default_booking_status', 'pending');

        $inserted = $wpdb->insert(
            $this->bookings_table(),
            array(
                'booking_code'   => $booking_code,
                'property_id'    => $property_id,
                'user_id'        => get_current_user_id(),
                'customer_name'  => $customer_name,
                'customer_email' => $customer_email,
                'customer_phone' => $customer_phone,
                'check_in'       => $check_in,
                'check_out'      => $check_out,
                'guests'         => $guests,
                'nights'         => $price['nights'],
                'subtotal'       => $price['subtotal'],
                'cleaning_fee'   => $price['cleaning_fee'],
                'service_fee'    => $price['service_fee'],
                'total_amount'   => $price['total_amount'],
                'currency'       => $price['currency'],
                'status'         => $status,
                'payment_status' => 'pending',
                'payment_method' => $payment,
                'source'         => is_user_logged_in() ? 'member' : 'guest',
                'notes'          => $notes,
                'created_at'     => $now,
                'updated_at'     => $now,
            ),
            array(
                '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%d', '%d',
                '%f', '%f', '%f', '%f', '%s', '%s', '%s', '%s', '%s', '%s', '%s',
            )
        );

        if (! $inserted) {
            return new WP_Error('db_insert_failed', 'Khong the tao booking. Vui long thu lai.');
        }

        $booking_id = (int) $wpdb->insert_id;
        $booking    = $this->get_booking($booking_id);
        $this->send_booking_email($booking, 'created');

        return $booking;
    }

    public function get_booking($booking_id) {
        global $wpdb;

        return $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM {$this->bookings_table()} WHERE id = %d", $booking_id),
            ARRAY_A
        );
    }

    public function get_bookings($args = array()) {
        global $wpdb;

        $defaults = array(
            'status'         => '',
            'payment_status' => '',
            'property_id'    => 0,
            'user_id'        => 0,
            'email'          => '',
            'search'         => '',
            'limit'          => 50,
        );

        $args   = wp_parse_args($args, $defaults);
        $where  = array('1=1');
        $params = array();

        if ($args['status']) {
            $where[]  = 'status = %s';
            $params[] = $args['status'];
        }

        if ($args['payment_status']) {
            $where[]  = 'payment_status = %s';
            $params[] = $args['payment_status'];
        }

        if ($args['property_id']) {
            $where[]  = 'property_id = %d';
            $params[] = (int) $args['property_id'];
        }

        if ($args['user_id']) {
            $where[]  = 'user_id = %d';
            $params[] = (int) $args['user_id'];
        }

        if ($args['email']) {
            $where[]  = 'customer_email = %s';
            $params[] = sanitize_email($args['email']);
        }

        if ($args['search']) {
            $like     = '%' . $wpdb->esc_like($args['search']) . '%';
            $where[]  = '(booking_code LIKE %s OR customer_name LIKE %s OR customer_email LIKE %s)';
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $limit = max(1, (int) $args['limit']);
        $sql   = "SELECT * FROM {$this->bookings_table()} WHERE " . implode(' AND ', $where) . " ORDER BY created_at DESC LIMIT {$limit}";

        if (! empty($params)) {
            $sql = $wpdb->prepare($sql, $params);
        }

        return $wpdb->get_results($sql, ARRAY_A);
    }

    public function update_booking($booking_id, $status, $payment_status = '') {
        global $wpdb;

        $data = array(
            'status'     => sanitize_text_field($status),
            'updated_at' => current_time('mysql'),
        );
        $format = array('%s', '%s');

        if ($payment_status) {
            $data['payment_status'] = sanitize_text_field($payment_status);
            $format[] = '%s';
        }

        $updated = $wpdb->update(
            $this->bookings_table(),
            $data,
            array('id' => (int) $booking_id),
            $format,
            array('%d')
        );

        if (false === $updated) {
            return false;
        }

        $booking = $this->get_booking($booking_id);
        $this->send_booking_email($booking, 'updated');

        return true;
    }

    public function get_dashboard_stats() {
        global $wpdb;

        $table = $this->bookings_table();

        return array(
            'total_bookings' => (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table}"),
            'pending'        => (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE status = 'pending'"),
            'confirmed'      => (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table} WHERE status = 'confirmed'"),
            'revenue'        => (float) $wpdb->get_var("SELECT COALESCE(SUM(total_amount), 0) FROM {$table} WHERE payment_status = 'paid'"),
        );
    }

    public function add_block($data) {
        global $wpdb;

        $property_id = isset($data['property_id']) ? (int) $data['property_id'] : 0;
        $start_date  = isset($data['start_date']) ? sanitize_text_field(wp_unslash($data['start_date'])) : '';
        $end_date    = isset($data['end_date']) ? sanitize_text_field(wp_unslash($data['end_date'])) : '';
        $reason      = isset($data['reason']) ? sanitize_text_field(wp_unslash($data['reason'])) : '';

        if ('publish' !== get_post_status($property_id)) {
            return new WP_Error('property_not_found', 'Cho o khong hop le.');
        }

        if (sbm_get_date_diff($start_date, $end_date) < 1) {
            return new WP_Error('invalid_dates', 'Khoang ngay chan khong hop le.');
        }

        $inserted = $wpdb->insert(
            $this->blocks_table(),
            array(
                'property_id' => $property_id,
                'start_date'  => $start_date,
                'end_date'    => $end_date,
                'reason'      => $reason,
                'created_at'  => current_time('mysql'),
            ),
            array('%d', '%s', '%s', '%s', '%s')
        );

        if (! $inserted) {
            return new WP_Error('block_failed', 'Khong the tao lich chan.');
        }

        return true;
    }

    public function get_blocks() {
        global $wpdb;

        return $wpdb->get_results(
            "SELECT * FROM {$this->blocks_table()} ORDER BY start_date ASC",
            ARRAY_A
        );
    }

    public function delete_block($block_id) {
        global $wpdb;

        return (bool) $wpdb->delete($this->blocks_table(), array('id' => (int) $block_id), array('%d'));
    }

    protected function send_booking_email($booking, $context) {
        if (empty($booking) || empty($booking['customer_email'])) {
            return;
        }

        $property_title = get_the_title((int) $booking['property_id']);
        $booking_url    = admin_url('admin.php?page=staybook-bookings');
        $admin_email    = sbm_get_setting('notification_email', get_option('admin_email'));

        if ('created' === $context) {
            $subject_customer = 'Booking cua ban da duoc ghi nhan';
            $message_customer = "Xin chao {$booking['customer_name']},\n\nBooking {$booking['booking_code']} cho {$property_title} da duoc tao.\nCheck-in: {$booking['check_in']}\nCheck-out: {$booking['check_out']}\nTong tien: " . wp_strip_all_tags(sbm_format_money($booking['total_amount'])) . "\nTrang thai: " . sbm_label($booking['status'], sbm_get_booking_statuses(), $booking['status']) . "\n\nChung toi se lien he voi ban som nhat.";
            wp_mail($booking['customer_email'], $subject_customer, $message_customer);

            $subject_admin = 'Co booking moi tren StayBook';
            $message_admin = "Ma booking: {$booking['booking_code']}\nKhach: {$booking['customer_name']}\nEmail: {$booking['customer_email']}\nCho o: {$property_title}\nTong tien: {$booking['total_amount']} {$booking['currency']}\nXem chi tiet: {$booking_url}";
            wp_mail($admin_email, $subject_admin, $message_admin);
            return;
        }

        $subject_customer = 'Trang thai booking cua ban da thay doi';
        $message_customer = "Booking {$booking['booking_code']} cua ban hien o trang thai: " . sbm_label($booking['status'], sbm_get_booking_statuses(), $booking['status']) . ".\nTrang thai thanh toan: " . sbm_label($booking['payment_status'], sbm_get_payment_statuses(), $booking['payment_status']) . ".";
        wp_mail($booking['customer_email'], $subject_customer, $message_customer);
    }
}
