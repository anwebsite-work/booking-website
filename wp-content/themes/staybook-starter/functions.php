<?php

if (! defined('ABSPATH')) {
    exit;
}

add_action(
    'after_setup_theme',
    function () {
        add_theme_support('title-tag');
        add_theme_support('post-thumbnails');
        add_theme_support('html5', array('search-form', 'gallery', 'caption', 'style', 'script'));
        add_image_size('royelle-hero', 1920, 900, true);
        add_image_size('royelle-card', 800, 500, true);
        add_image_size('royelle-thumb', 200, 160, true);

        register_nav_menus(
            array(
                'primary' => 'Primary Menu',
                'footer'  => 'Footer Menu',
            )
        );
    }
);

add_action(
    'wp_enqueue_scripts',
    function () {
        wp_enqueue_style(
            'royelle-fonts',
            'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500;1,600&family=Inter:wght@400;500;600;700&display=swap',
            array(),
            null
        );

        wp_enqueue_style(
            'royelle-style',
            get_stylesheet_uri(),
            array('royelle-fonts'),
            '2.0.0'
        );

        wp_enqueue_script(
            'royelle-main',
            get_template_directory_uri() . '/assets/js/main.js',
            array(),
            '2.0.0',
            true
        );
    }
);

function royelle_fallback_menu($location = 'primary') {
    $links = array(
        'Home'           => home_url('/'),
        'Rooms & Suites' => get_post_type_archive_link('sbm_property') ?: home_url('/cho-o'),
        'Restaurant'     => home_url('/nha-hang'),
        'Gallery'        => home_url('/gallery'),
        'Blog'           => home_url('/blog'),
        'About'          => home_url('/gioi-thieu'),
        'Contact'        => home_url('/lien-he'),
    );

    $class = 'primary' === $location ? 'header-nav js-mobile-nav' : 'footer-links';

    echo '<nav class="' . esc_attr($class) . '">';
    foreach ($links as $label => $url) {
        echo '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
    }
    echo '</nav>';
}

function royelle_seed_demo_properties() {
    if (! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'] ?? '')), 'royelle_seed_demo')) {
        wp_die('Security check failed.');
    }
    if (! current_user_can('manage_options')) {
        wp_die('Unauthorized.');
    }

    $items = array(
        array(
            'title'     => 'Ocean View Superior Room',
            'content'   => 'A bright room with a sea view, soft bedding, and a calm space for couples or short beach trips.',
            'type'      => 'hotel',
            'price'     => 1800000,
            'weekend'   => 2200000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'Private balcony, sea view, minibar',
            'address'   => '24 Tran Phu, Nha Trang',
            'amenities' => "WiFi\nAir conditioning\nTV\nBathtub\nMini bar\nBalcony",
            'seed'      => 'ocean-superior',
        ),
        array(
            'title'     => 'Garden Deluxe Room',
            'content'   => 'A quiet room facing a green garden, designed for easy rest after a day of exploring.',
            'type'      => 'hotel',
            'price'     => 2200000,
            'weekend'   => 2700000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'Garden view, wood floor, calm seating corner',
            'address'   => '15 Le Loi, Hoi An',
            'amenities' => "WiFi\nAir conditioning\nTV\nBathtub\nFridge\nParking",
            'seed'      => 'garden-deluxe',
        ),
        array(
            'title'     => 'City Junior Suite',
            'content'   => 'A modern suite with city views, a separate lounge, and a practical layout for work or leisure.',
            'type'      => 'hotel',
            'price'     => 3500000,
            'weekend'   => 4200000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'High-floor view, separate lounge, work desk',
            'address'   => '68 Le Thanh Ton, District 1, Ho Chi Minh City',
            'amenities' => "WiFi\nAir conditioning\nTV\nBathtub\nMini bar\nKitchenette",
            'seed'      => 'city-junior-suite',
        ),
        array(
            'title'     => 'Private Beach Villa',
            'content'   => 'A spacious villa near the beach with a private pool, outdoor kitchen, and room for a family stay.',
            'type'      => 'villa',
            'price'     => 8000000,
            'weekend'   => 10000000,
            'bedrooms'  => 3,
            'bathrooms' => 3,
            'guests'    => 8,
            'highlight' => 'Private pool, beach access, outdoor kitchen',
            'address'   => '5 Vo Nguyen Giap, Da Nang',
            'amenities' => "WiFi\nAir conditioning\nTV\nBathtub\nPool\nKitchen\nBBQ",
            'seed'      => 'private-beach-villa',
        ),
        array(
            'title'     => 'Family Deluxe Room',
            'content'   => 'Two connected bedrooms with a shared living area, made for families and small groups.',
            'type'      => 'hotel',
            'price'     => 4000000,
            'weekend'   => 4800000,
            'bedrooms'  => 2,
            'bathrooms' => 2,
            'guests'    => 5,
            'highlight' => 'Connected bedrooms, sofa bed, family layout',
            'address'   => '88 Bach Dang, Da Nang',
            'amenities' => "WiFi\nAir conditioning\nTV\nFridge\nMicrowave\nParking",
            'seed'      => 'family-deluxe',
        ),
        array(
            'title'     => 'Pool Access Apartment',
            'content'   => 'A serviced apartment with direct pool access, a full kitchen, and useful amenities for longer stays.',
            'type'      => 'apartment',
            'price'     => 4500000,
            'weekend'   => 5500000,
            'bedrooms'  => 2,
            'bathrooms' => 1,
            'guests'    => 4,
            'highlight' => 'Direct pool access, full kitchen, laundry area',
            'address'   => '36 Pham Van Dong, Da Nang',
            'amenities' => "WiFi\nAir conditioning\nTV\nKitchen\nPool\nWasher",
            'seed'      => 'pool-access-apartment',
        ),
    );

    $created = 0;
    foreach ($items as $data) {
        $exists = get_posts(array(
            'post_type'   => 'sbm_property',
            'name'        => sanitize_title($data['title']),
            'fields'      => 'ids',
            'numberposts' => 1,
        ));
        if (! empty($exists)) {
            continue;
        }

        $pid = wp_insert_post(array(
            'post_title'   => $data['title'],
            'post_content' => $data['content'],
            'post_status'  => 'publish',
            'post_type'    => 'sbm_property',
            'post_author'  => get_current_user_id(),
        ));

        if (is_wp_error($pid)) {
            continue;
        }

        update_post_meta($pid, '_sbm_property_type', $data['type']);
        update_post_meta($pid, '_sbm_base_price', $data['price']);
        update_post_meta($pid, '_sbm_weekend_price', $data['weekend']);
        update_post_meta($pid, '_sbm_bedrooms', $data['bedrooms']);
        update_post_meta($pid, '_sbm_bathrooms', $data['bathrooms']);
        update_post_meta($pid, '_sbm_max_guests', $data['guests']);
        update_post_meta($pid, '_sbm_highlight_text', $data['highlight']);
        update_post_meta($pid, '_sbm_address', $data['address']);
        update_post_meta($pid, '_sbm_amenities', $data['amenities']);
        update_post_meta($pid, '_sbm_check_in_time', '14:00');
        update_post_meta($pid, '_sbm_check_out_time', '12:00');
        update_post_meta($pid, '_sbm_included_guests', 2);

        $primary_url = 'https://picsum.photos/seed/' . $data['seed'] . '/800/500';
        update_post_meta($pid, '_sbm_image_url', $primary_url);
        update_post_meta($pid, '_sbm_gallery_urls', implode("\n", array(
            $primary_url,
            'https://picsum.photos/seed/' . $data['seed'] . '-2/800/500',
            'https://picsum.photos/seed/' . $data['seed'] . '-3/800/500',
            'https://picsum.photos/seed/' . $data['seed'] . '-4/800/500',
        )));

        $created++;
    }

    update_option('royelle_demo_seeded', true);

    wp_safe_redirect(add_query_arg(
        array('royelle_seeded' => $created),
        wp_get_referer() ?: get_post_type_archive_link('sbm_property')
    ));
    exit;
}
add_action('admin_post_royelle_seed_demo', 'royelle_seed_demo_properties');

function royelle_home_properties($limit = 6) {
    return get_posts(
        array(
            'post_type'      => 'sbm_property',
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
        )
    );
}

function royelle_amenity_icon($amenity) {
    $name = strtolower(trim($amenity));
    $map  = array(
        'air conditioning' => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3v2.25M14.25 3v2.25M12 3v2.25M3 12h2.25M18.75 12H21M3.75 7.5l1.6 1.6M18.65 7.5l-1.6 1.6M12 8.25A3.75 3.75 0 1 0 12 15.75 3.75 3.75 0 0 0 12 8.25z"/></svg>',
        'wi-fi'            => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0z"/></svg>',
        'wifi'             => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0z"/></svg>',
        'tv'               => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="2" y="3" width="20" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8M12 17v4"/></svg>',
        'bathtub'          => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16v3a7 7 0 0 1-14 0v-3zm0 0V5a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v6M9 21l-1 1M15 21l1 1"/></svg>',
        'kitchen'          => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v8.25m0 0H21.75m-19.5 0a2.25 2.25 0 0 0 2.25 2.25h15a2.25 2.25 0 0 0 2.25-2.25"/></svg>',
        'parking'          => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="2" y="2" width="20" height="20" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 16V8h4.5a3 3 0 0 1 0 6H8"/></svg>',
        'pool'             => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12c1.5 2 3.5 2 5 0s3.5-2 5 0 3.5 2 5 0M2 17c1.5 2 3.5 2 5 0s3.5-2 5 0 3.5 2 5 0M12 5.25V8m-4-2.25V8m8-2.25V8"/></svg>',
        'gym'              => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v9.75h-.75M16.5 6.75h.75v9.75h-.75M3 9.75H6M18 9.75h3M3 14.25H6M18 14.25h3M8.25 4.5v15M15.75 4.5v15"/></svg>',
    );

    $icon = '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>';

    foreach ($map as $key => $svg) {
        if (str_contains($name, $key)) {
            $icon = $svg;
            break;
        }
    }

    return $icon;
}
