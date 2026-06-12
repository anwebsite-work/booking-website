<?php

if (! defined('ABSPATH')) {
    exit;
}

function sbm_get_settings() {
    $defaults = array(
        'currency_symbol'         => 'VND',
        'currency_code'           => 'VND',
        'service_fee_type'        => 'percent',
        'service_fee_amount'      => '5',
        'allow_guest_booking'     => 'yes',
        'require_login_to_book'   => 'no',
        'default_booking_status'  => 'pending',
        'notification_email'      => get_option('admin_email'),
        'bank_transfer_text'      => "Please transfer the deposit and include your booking code in the payment note.
Bank: StayBook Bank
Account number: 123456789",
    );

    return wp_parse_args(get_option(SBM_OPTION_KEY, array()), $defaults);
}

function sbm_get_setting($key, $default = '') {
    $settings = sbm_get_settings();

    return isset($settings[$key]) ? $settings[$key] : $default;
}

function sbm_get_property_meta($post_id, $key, $default = '') {
    $value = get_post_meta($post_id, '_sbm_' . $key, true);

    return '' === $value ? $default : $value;
}

function sbm_get_property_details($post_id) {
    return array(
        'property_type'    => sbm_get_property_meta($post_id, 'property_type', 'homestay'),
        'address'          => sbm_get_property_meta($post_id, 'address'),
        'room_size'        => sbm_get_property_meta($post_id, 'room_size', '45 m2'),
        'view_type'        => sbm_get_property_meta($post_id, 'view_type', 'City view'),
        'rating'           => (float) sbm_get_property_meta($post_id, 'rating', 4.8),
        'review_count'     => (int) sbm_get_property_meta($post_id, 'review_count', 128),
        'base_price'       => (float) sbm_get_property_meta($post_id, 'base_price', 0),
        'weekend_price'    => (float) sbm_get_property_meta($post_id, 'weekend_price', 0),
        'cleaning_fee'     => (float) sbm_get_property_meta($post_id, 'cleaning_fee', 0),
        'extra_guest_fee'  => (float) sbm_get_property_meta($post_id, 'extra_guest_fee', 0),
        'deposit_percent'  => (int) sbm_get_property_meta($post_id, 'deposit_percent', 30),
        'cancellation'     => sbm_get_property_meta($post_id, 'cancellation', 'Free cancellation up to 7 days before arrival. After that, the cancellation fee is 30% of the booking total.'),
        'nearby_places'    => sbm_get_property_meta($post_id, 'nearby_places'),
        'experience_notes' => sbm_get_property_meta($post_id, 'experience_notes'),
        'house_rules'      => sbm_get_property_meta($post_id, 'house_rules'),
        'included_guests'  => (int) sbm_get_property_meta($post_id, 'included_guests', 2),
        'max_guests'       => (int) sbm_get_property_meta($post_id, 'max_guests', 4),
        'bedrooms'         => (int) sbm_get_property_meta($post_id, 'bedrooms', 1),
        'bathrooms'        => (int) sbm_get_property_meta($post_id, 'bathrooms', 1),
        'check_in_time'    => sbm_get_property_meta($post_id, 'check_in_time', '14:00'),
        'check_out_time'   => sbm_get_property_meta($post_id, 'check_out_time', '12:00'),
        'amenities'        => sbm_get_property_meta($post_id, 'amenities'),
        'highlight_text'   => sbm_get_property_meta($post_id, 'highlight_text'),
        'image_url'        => sbm_get_property_meta($post_id, 'image_url'),
        'gallery_urls'     => sbm_get_property_meta($post_id, 'gallery_urls'),
    );
}

function sbm_format_money($amount) {
    $symbol = sbm_get_setting('currency_symbol', 'VND');

    return number_format_i18n((float) $amount, 0) . ' ' . $symbol;
}

function sbm_get_property_types() {
    return array(
        'hotel'     => 'Hotel',
        'homestay'  => 'Homestay',
        'villa'     => 'Villa',
        'apartment' => 'Apartment',
        'resort'    => 'Resort',
    );
}

function sbm_get_booking_statuses() {
    return array(
        'pending'    => 'Waiting for confirmation',
        'confirmed'  => 'Confirmed',
        'checked_in' => 'Checked in',
        'completed'  => 'Completed',
        'cancelled'  => 'Cancelled',
    );
}

function sbm_get_payment_statuses() {
    return array(
        'pending'  => 'Unpaid',
        'paid'     => 'Paid',
        'refunded' => 'Refunded',
    );
}

function sbm_label($value, $choices, $fallback = '') {
    return isset($choices[$value]) ? $choices[$value] : $fallback;
}

function sbm_get_date_diff($check_in, $check_out) {
    try {
        $start = new DateTimeImmutable($check_in);
        $end   = new DateTimeImmutable($check_out);
    } catch (Exception $exception) {
        return 0;
    }

    $days = (int) $start->diff($end)->format('%a');

    return $end > $start ? $days : 0;
}

function sbm_notice() {
    $notice  = isset($_GET['sbm_notice']) ? sanitize_text_field(wp_unslash($_GET['sbm_notice'])) : '';
    $message = isset($_GET['sbm_message']) ? sanitize_text_field(wp_unslash($_GET['sbm_message'])) : '';
    $code    = isset($_GET['sbm_code']) ? sanitize_text_field(wp_unslash($_GET['sbm_code'])) : '';

    if (! $notice || ! $message) {
        return '';
    }

    $class  = 'success' === $notice ? 'sbm-alert sbm-alert-success' : 'sbm-alert sbm-alert-error';
    $suffix = $code ? ' Booking code: <strong>' . esc_html($code) . '</strong>.' : '';

    return '<div class="' . esc_attr($class) . '">' . esc_html($message) . wp_kses_post($suffix) . '</div>';
}

function sbm_redirect_back($redirect_to, $notice, $message, $code = '') {
    $url = $redirect_to ? $redirect_to : home_url('/');
    $url = add_query_arg(
        array(
            'sbm_notice'  => $notice,
            'sbm_message' => $message,
            'sbm_code'    => $code,
        ),
        $url
    );

    wp_safe_redirect($url);
    exit;
}

function sbm_get_property_image_url($post_id, $size = 'large') {
    if (has_post_thumbnail($post_id)) {
        $featured_url = get_the_post_thumbnail_url($post_id, $size);
        if ($featured_url) {
            return $featured_url;
        }
    }

    return sbm_get_property_meta($post_id, 'image_url');
}

function sbm_get_property_gallery_urls($post_id) {
    $gallery_raw = sbm_get_property_meta($post_id, 'gallery_urls');
    $items       = preg_split('/\r\n|\r|\n|,/', (string) $gallery_raw);
    $items       = array_filter(array_map('trim', $items));

    if (empty($items)) {
        $primary = sbm_get_property_image_url($post_id, 'large');
        if ($primary) {
            $items[] = $primary;
        }
    }

    return array_values(array_unique($items));
}

function sbm_get_page_url_by_path($path, $fallback = '/') {
    $page = get_page_by_path(trim($path, '/'));

    if ($page) {
        return get_permalink($page);
    }

    return home_url($fallback);
}

function sbm_get_booking_page_url($args = array()) {
    $url = sbm_get_page_url_by_path('dat-phong', '/');

    return ! empty($args) ? add_query_arg($args, $url) : $url;
}

function sbm_get_my_bookings_page_url() {
    return sbm_get_page_url_by_path('booking-cua-toi', '/');
}
