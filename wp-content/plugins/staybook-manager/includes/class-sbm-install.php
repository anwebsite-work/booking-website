<?php

if (! defined('ABSPATH')) {
    exit;
}

class SBM_Install {
    const SEED_VERSION = '2026-06-12-english';

    public static function activate() {
        self::create_tables();
        SBM_Post_Types::register();
        self::sync_site_content(true);
        flush_rewrite_rules();
    }

    public static function deactivate() {
        flush_rewrite_rules();
    }

    public static function maybe_upgrade() {
        if (self::SEED_VERSION === get_option('sbm_seed_version')) {
            return;
        }

        self::sync_site_content(false);
    }

    protected static function sync_site_content($force) {
        self::create_pages();
        self::seed_properties($force);
        self::sync_locations();
        update_option('sbm_seed_version', self::SEED_VERSION);
    }

    protected static function create_tables() {
        global $wpdb;

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $charset_collate = $wpdb->get_charset_collate();
        $bookings_table  = $wpdb->prefix . 'sbm_bookings';
        $blocks_table    = $wpdb->prefix . 'sbm_blocks';

        $sql_bookings = "CREATE TABLE {$bookings_table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            booking_code varchar(50) NOT NULL,
            property_id bigint(20) unsigned NOT NULL,
            user_id bigint(20) unsigned DEFAULT 0,
            customer_name varchar(190) NOT NULL,
            customer_email varchar(190) NOT NULL,
            customer_phone varchar(60) DEFAULT '',
            check_in date NOT NULL,
            check_out date NOT NULL,
            guests int(11) NOT NULL DEFAULT 1,
            nights int(11) NOT NULL DEFAULT 1,
            subtotal decimal(12,2) NOT NULL DEFAULT 0,
            cleaning_fee decimal(12,2) NOT NULL DEFAULT 0,
            service_fee decimal(12,2) NOT NULL DEFAULT 0,
            total_amount decimal(12,2) NOT NULL DEFAULT 0,
            currency varchar(10) DEFAULT 'VND',
            status varchar(30) NOT NULL DEFAULT 'pending',
            payment_status varchar(30) NOT NULL DEFAULT 'pending',
            payment_method varchar(30) NOT NULL DEFAULT 'pay_later',
            source varchar(30) DEFAULT 'website',
            notes text NULL,
            created_at datetime NOT NULL,
            updated_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY property_id (property_id),
            KEY user_id (user_id),
            KEY booking_code (booking_code),
            KEY date_range (check_in,check_out),
            KEY status (status)
        ) {$charset_collate};";

        $sql_blocks = "CREATE TABLE {$blocks_table} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            property_id bigint(20) unsigned NOT NULL,
            start_date date NOT NULL,
            end_date date NOT NULL,
            reason varchar(190) DEFAULT '',
            created_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY property_id (property_id),
            KEY date_range (start_date,end_date)
        ) {$charset_collate};";

        dbDelta($sql_bookings);
        dbDelta($sql_blocks);

        if (! get_option(SBM_OPTION_KEY)) {
            update_option(SBM_OPTION_KEY, sbm_get_settings());
        }
    }

    protected static function create_pages() {
        $pages = array(
            array(
                'title'   => 'Home',
                'slug'    => 'trang-chu',
                'content' => '<!-- wp:shortcode -->[staybook_search]<!-- /wp:shortcode -->
<!-- wp:shortcode -->[staybook_listings limit="6"]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Book a Room',
                'slug'    => 'dat-phong',
                'content' => '<!-- wp:shortcode -->[staybook_property]<!-- /wp:shortcode -->
<!-- wp:shortcode -->[staybook_booking_form]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'My Booking',
                'slug'    => 'booking-cua-toi',
                'content' => '<!-- wp:shortcode -->[staybook_my_bookings]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Gallery',
                'slug'    => 'gallery',
                'content' => '<!-- wp:shortcode -->[staybook_gallery_en]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Restaurant',
                'slug'    => 'nha-hang',
                'content' => '<!-- wp:shortcode -->[staybook_restaurant_en]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Blog',
                'slug'    => 'blog',
                'content' => '<!-- wp:shortcode -->[staybook_blog_en]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'About',
                'slug'    => 'gioi-thieu',
                'content' => '<!-- wp:shortcode -->[staybook_about_en]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Contact',
                'slug'    => 'lien-he',
                'content' => '<!-- wp:shortcode -->[staybook_contact_en]<!-- /wp:shortcode -->',
            ),
        );

        foreach ($pages as $page) {
            $existing = get_page_by_path($page['slug']);

            if (! $existing) {
                wp_insert_post(
                    array(
                        'post_title'   => $page['title'],
                        'post_name'    => $page['slug'],
                        'post_status'  => 'publish',
                        'post_type'    => 'page',
                        'post_content' => $page['content'],
                    )
                );
                continue;
            }

            if ('auto-draft' === $existing->post_status) {
                wp_update_post(
                    array(
                        'ID'           => $existing->ID,
                        'post_title'   => $page['title'],
                        'post_status'  => 'publish',
                        'post_content' => $page['content'],
                    )
                );
            }
        }
    }

    protected static function get_demo_properties() {
        return array(
            array(
                'key'          => 'sapa-cloud-retreat',
                'legacy_title' => 'Sapa Cloud Retreat',
                'title'        => 'Sapa Cloud Retreat',
                'content'      => 'A quiet hill retreat with wide mountain views, warm rooms, and slow mornings for couples or small families.',
                'meta'         => array(
                    'property_type'   => 'homestay',
                    'address'         => 'Ta Van, Sa Pa, Lao Cai',
                    'base_price'      => 1200000,
                    'weekend_price'   => 1500000,
                    'cleaning_fee'    => 150000,
                    'extra_guest_fee' => 200000,
                    'included_guests' => 2,
                    'max_guests'      => 4,
                    'bedrooms'        => 2,
                    'bathrooms'       => 1,
                    'check_in_time'   => '14:00',
                    'check_out_time'  => '12:00',
                    'amenities'       => "Mountain view\nOutdoor BBQ\nHeater\nPrivate kitchen",
                    'highlight_text'  => 'Wake up above the clouds and enjoy a slower mountain stay.',
                    'image_url'       => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'     => 'sapa',
            ),
            array(
                'key'          => 'hoi-an-riverside-boutique',
                'legacy_title' => 'Hoi An Riverside Boutique',
                'title'        => 'Hoi An Riverside Boutique',
                'content'      => 'A boutique room near the old town with a small garden pool, walkable streets, and airport pickup on request.',
                'meta'         => array(
                    'property_type'   => 'hotel',
                    'address'         => 'Cam Nam, Hoi An, Quang Nam',
                    'base_price'      => 1800000,
                    'weekend_price'   => 2100000,
                    'cleaning_fee'    => 100000,
                    'extra_guest_fee' => 250000,
                    'included_guests' => 2,
                    'max_guests'      => 3,
                    'bedrooms'        => 1,
                    'bathrooms'       => 1,
                    'check_in_time'   => '15:00',
                    'check_out_time'  => '11:30',
                    'amenities'       => "Pool\nBreakfast\nDaily cleaning\nFree bicycles",
                    'highlight_text'  => 'A comfortable choice for a romantic old-town stay.',
                    'image_url'       => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1502672023488-70e25813eb80?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'     => 'hoi-an',
            ),
            array(
                'key'          => 'da-lat-pine-villa',
                'legacy_title' => 'Da Lat Pine Villa',
                'title'        => 'Da Lat Pine Villa',
                'content'      => 'A private villa with large windows, a wide garden, cool weather, and enough space for families or small teams.',
                'meta'         => array(
                    'property_type'   => 'villa',
                    'address'         => 'Ward 3, Da Lat, Lam Dong',
                    'base_price'      => 3200000,
                    'weekend_price'   => 3800000,
                    'cleaning_fee'    => 300000,
                    'extra_guest_fee' => 350000,
                    'included_guests' => 6,
                    'max_guests'      => 10,
                    'bedrooms'        => 4,
                    'bathrooms'       => 4,
                    'check_in_time'   => '14:00',
                    'check_out_time'  => '12:00',
                    'amenities'       => "Large kitchen\nPrivate parking\nCoffee machine\nFireplace",
                    'highlight_text'  => 'A private green space surrounded by pine trees.',
                    'image_url'       => 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'     => 'da-lat',
            ),
            array(
                'key'      => 'da-nang-ocean-view-apartment',
                'title'    => 'Da Nang Ocean View Apartment',
                'content'  => 'A modern apartment near My Khe Beach with a wide balcony and a full kitchen for longer stays.',
                'meta'     => array(
                    'property_type'   => 'apartment',
                    'address'         => 'Son Tra, Da Nang',
                    'base_price'      => 1600000,
                    'weekend_price'   => 1950000,
                    'cleaning_fee'    => 100000,
                    'extra_guest_fee' => 220000,
                    'included_guests' => 2,
                    'max_guests'      => 5,
                    'bedrooms'        => 2,
                    'bathrooms'       => 2,
                    'check_in_time'   => '14:30',
                    'check_out_time'  => '12:00',
                    'amenities'       => "Ocean balcony\nWasher\nFull kitchen\nParking",
                    'highlight_text'  => 'Beach mornings and bright city evenings in one easy stay.',
                    'image_url'       => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'  => 'da-nang',
            ),
        );
    }
    protected static function seed_properties($force) {
        foreach (self::get_demo_properties() as $property) {
            $post_id = self::find_demo_property($property);

            if (! $post_id) {
                $post_id = wp_insert_post(
                    array(
                        'post_title'   => $property['title'],
                        'post_content' => $property['content'],
                        'post_status'  => 'publish',
                        'post_type'    => 'sbm_property',
                    )
                );
            } else {
                wp_update_post(
                    array(
                        'ID'           => $post_id,
                        'post_title'   => $property['title'],
                        'post_content' => self::should_update_post_content($post_id, $property, $force) ? $property['content'] : get_post_field('post_content', $post_id),
                    )
                );
            }

            if (is_wp_error($post_id) || ! $post_id) {
                continue;
            }

            update_post_meta($post_id, '_sbm_demo_key', $property['key']);

            foreach ($property['meta'] as $meta_key => $value) {
                $existing = get_post_meta($post_id, '_sbm_' . $meta_key, true);

                if ($force || '' === $existing || self::looks_legacy($existing)) {
                    update_post_meta($post_id, '_sbm_' . $meta_key, $value);
                }
            }

            $detail_defaults = self::get_property_detail_defaults($property);
            foreach ($detail_defaults as $meta_key => $value) {
                $existing = get_post_meta($post_id, '_sbm_' . $meta_key, true);
                if ($force || '' === $existing || self::looks_legacy($existing)) {
                    update_post_meta($post_id, '_sbm_' . $meta_key, $value);
                }
            }

            $location_term_id = self::ensure_location_term($property['location']);
            if ($location_term_id) {
                wp_set_object_terms($post_id, array($location_term_id), 'sbm_location', false);
            }
        }
    }

    protected static function should_update_post_content($post_id, $property, $force) {
        if ($force) {
            return true;
        }

        $current_content = trim((string) get_post_field('post_content', $post_id));

        if ('' === $current_content) {
            return true;
        }

        return self::looks_legacy($current_content);
    }

    protected static function get_property_detail_defaults($property) {
        $location_name = self::format_location_name($property['location']);
        $type          = isset($property['meta']['property_type']) ? $property['meta']['property_type'] : 'hotel';
        $bedrooms      = isset($property['meta']['bedrooms']) ? (int) $property['meta']['bedrooms'] : 1;
        $room_size     = max(32, $bedrooms * 34 + ('villa' === $type ? 60 : 18));

        return array(
            'room_size'        => $room_size . ' m2',
            'view_type'        => 'View ' . $location_name,
            'rating'           => 4.7 + (($bedrooms % 3) * 0.1),
            'review_count'     => 86 + ($bedrooms * 37),
            'deposit_percent'  => '30',
            'cancellation'     => 'Huy mien phi truoc 7 ngay. Sau thoi han nay, phi huy tuong duong 30% tong booking.',
            'nearby_places'    => "Trung tam {$location_name} - 10 phut\nNha hang dia phuong - 5 phut\nDiem tham quan noi bat - 15 phut",
            'experience_notes' => "Goi y lich trinh rieng theo nhom khach\nHo tro bua sang va dua don theo yeu cau\nSet up phong cho sinh nhat, ky niem hoac trang mat",
            'house_rules'      => "Giu yen lang sau 22:00\nKhong hut thuoc trong phong\nBao truoc neu can check-in som hoac check-out muon",
        );
    }

    protected static function find_demo_property($property) {
        $posts = get_posts(
            array(
                'post_type'      => 'sbm_property',
                'post_status'    => array('publish', 'draft', 'pending'),
                'posts_per_page' => 1,
                'meta_key'       => '_sbm_demo_key',
                'meta_value'     => $property['key'],
                'fields'         => 'ids',
            )
        );

        if (! empty($posts)) {
            return (int) $posts[0];
        }

        $candidate_titles = array_filter(
            array(
                isset($property['legacy_title']) ? $property['legacy_title'] : '',
                $property['title'],
            )
        );

        foreach ($candidate_titles as $title) {
            $existing = get_page_by_title($title, OBJECT, 'sbm_property');
            if ($existing) {
                return (int) $existing->ID;
            }
        }

        return 0;
    }

    protected static function looks_legacy($value) {
        $legacy_markers = array(
            'Khong',
            'Phu hop',
            'Ho boi',
            'Bua sang',
            'May',
            'song cham',
            'Thong reo',
            'Can phong',
            'Phuong 3',
        );

        foreach ($legacy_markers as $marker) {
            if (false !== strpos((string) $value, $marker)) {
                return true;
            }
        }

        return false;
    }

    protected static function sync_locations() {
        foreach (array_keys(self::location_map()) as $slug) {
            self::ensure_location_term($slug);
        }
    }

    protected static function format_location_name($slug) {
        $map = self::location_map();

        return isset($map[$slug]) ? $map[$slug] : ucfirst(str_replace('-', ' ', $slug));
    }

    protected static function location_map() {
        return array(
            'sapa'       => 'Sa Pa',
            'hoi-an'     => 'Hoi An',
            'da-lat'     => 'Da Lat',
            'phu-quoc'   => 'Phu Quoc',
            'ninh-binh'  => 'Ninh Binh',
            'da-nang'    => 'Da Nang',
            'ha-giang'   => 'Ha Giang',
            'nha-trang'  => 'Nha Trang',
            'mui-ne'     => 'Mui Ne',
        );
    }

    protected static function ensure_location_term($slug) {
        $name = self::format_location_name($slug);
        $term = get_term_by('slug', $slug, 'sbm_location');

        if (! $term || is_wp_error($term)) {
            $existing_by_name = term_exists($name, 'sbm_location');

            if ($existing_by_name) {
                $term_id = is_array($existing_by_name) ? (int) $existing_by_name['term_id'] : (int) $existing_by_name;
                wp_update_term(
                    $term_id,
                    'sbm_location',
                    array(
                        'name' => $name,
                        'slug' => $slug,
                    )
                );
                $term = get_term($term_id, 'sbm_location');
            } else {
                $created = wp_insert_term($name, 'sbm_location', array('slug' => $slug));
                if (! is_wp_error($created)) {
                    $term = get_term((int) $created['term_id'], 'sbm_location');
                }
            }
        } elseif ($term->name !== $name) {
            wp_update_term($term->term_id, 'sbm_location', array('name' => $name));
            $term = get_term($term->term_id, 'sbm_location');
        }

        if (! $term || is_wp_error($term)) {
            return 0;
        }

        $duplicates = get_terms(
            array(
                'taxonomy'   => 'sbm_location',
                'hide_empty' => false,
            )
        );

        foreach ($duplicates as $duplicate) {
            if ((int) $duplicate->term_id === (int) $term->term_id || $duplicate->name !== $name) {
                continue;
            }

            $object_ids = get_objects_in_term($duplicate->term_id, 'sbm_location');
            foreach ($object_ids as $object_id) {
                wp_set_object_terms((int) $object_id, array((int) $term->term_id), 'sbm_location', false);
            }

            wp_delete_term($duplicate->term_id, 'sbm_location');
        }

        return (int) $term->term_id;
    }
}
