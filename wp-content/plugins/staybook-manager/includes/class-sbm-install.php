<?php

if (! defined('ABSPATH')) {
    exit;
}

class SBM_Install {
    const SEED_VERSION = '2026-06-12-pages';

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
                'title'   => 'Trang chủ',
                'slug'    => 'trang-chu',
                'content' => '<!-- wp:shortcode -->[staybook_search]<!-- /wp:shortcode -->
<!-- wp:shortcode -->[staybook_listings limit="6"]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Đặt phòng',
                'slug'    => 'dat-phong',
                'content' => '<!-- wp:shortcode -->[staybook_property]<!-- /wp:shortcode -->
<!-- wp:shortcode -->[staybook_booking_form]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Booking của tôi',
                'slug'    => 'booking-cua-toi',
                'content' => '<!-- wp:shortcode -->[staybook_my_bookings]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Gallery',
                'slug'    => 'gallery',
                'content' => '<!-- wp:shortcode -->[staybook_gallery]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Nha hang',
                'slug'    => 'nha-hang',
                'content' => '<!-- wp:shortcode -->[staybook_restaurant]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Blog',
                'slug'    => 'blog',
                'content' => '<!-- wp:shortcode -->[staybook_blog]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Gioi thieu',
                'slug'    => 'gioi-thieu',
                'content' => '<!-- wp:shortcode -->[staybook_about]<!-- /wp:shortcode -->',
            ),
            array(
                'title'   => 'Lien he',
                'slug'    => 'lien-he',
                'content' => '<!-- wp:shortcode -->[staybook_contact]<!-- /wp:shortcode -->',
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
                'content'      => 'Không gian trên đồi với tầm nhìn núi mở rộng, phù hợp cho cặp đôi, gia đình nhỏ và nhóm bạn thích nghỉ dưỡng chậm.',
                'meta'         => array(
                    'property_type'   => 'homestay',
                    'address'         => 'Tả Van, Sa Pa, Lào Cai',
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
                    'amenities'       => "View núi\nBBQ ngoài trời\nMáy sưởi\nBếp riêng",
                    'highlight_text'  => 'Ngắm mây sớm và sống chậm giữa núi rừng.',
                    'image_url'       => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'     => 'sapa',
            ),
            array(
                'key'          => 'hoi-an-riverside-boutique',
                'legacy_title' => 'Hoi An Riverside Boutique',
                'title'        => 'Hoi An Riverside Boutique',
                'content'      => 'Phòng boutique gần phố cổ, thuận tiện đi bộ, có bể bơi nhỏ trong sân vườn và dịch vụ đón sân bay theo yêu cầu.',
                'meta'         => array(
                    'property_type'   => 'hotel',
                    'address'         => 'Cẩm Nam, Hội An, Quảng Nam',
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
                    'amenities'       => "Hồ bơi\nBữa sáng\nDọn phòng hằng ngày\nXe đạp miễn phí",
                    'highlight_text'  => 'Phù hợp cho kỳ nghỉ lãng mạn tại phố cổ.',
                    'image_url'       => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1502672023488-70e25813eb80?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'     => 'hoi-an',
            ),
            array(
                'key'          => 'da-lat-pine-villa',
                'legacy_title' => 'Da Lat Pine Villa',
                'title'        => 'Da Lat Pine Villa',
                'content'      => 'Villa riêng với nhiều ô cửa kính, sân vườn rộng và không khí lạnh dễ chịu, phù hợp cho nhóm gia đình hoặc team building nhỏ.',
                'meta'         => array(
                    'property_type'   => 'villa',
                    'address'         => 'Phường 3, Đà Lạt, Lâm Đồng',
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
                    'amenities'       => "Bếp lớn\nBãi đỗ xe riêng\nMáy pha cà phê\nLò sưởi",
                    'highlight_text'  => 'Không gian riêng tư giữa thông reo.',
                    'image_url'       => 'https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'     => 'da-lat',
            ),
            array(
                'key'      => 'phu-quoc-sea-breeze-resort',
                'title'    => 'Phú Quốc Sea Breeze Resort',
                'content'  => 'Khu nghỉ sát biển với hồ bơi vô cực, bãi cát riêng và phòng nghỉ hướng hoàng hôn lý tưởng cho cặp đôi.',
                'meta'     => array(
                    'property_type'   => 'resort',
                    'address'         => 'Dương Tơ, Phú Quốc, Kiên Giang',
                    'base_price'      => 2650000,
                    'weekend_price'   => 3150000,
                    'cleaning_fee'    => 150000,
                    'extra_guest_fee' => 300000,
                    'included_guests' => 2,
                    'max_guests'      => 4,
                    'bedrooms'        => 1,
                    'bathrooms'       => 1,
                    'check_in_time'   => '14:00',
                    'check_out_time'  => '12:00',
                    'amenities'       => "Hồ bơi vô cực\nBãi biển riêng\nXe đưa đón sân bay\nSpa",
                    'highlight_text'  => 'Mở cửa là thấy biển, chiều xuống là có hoàng hôn.',
                    'image_url'       => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1505693416388-c4f3496f1f71?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1501117716987-c8e2a0f97999?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'  => 'phu-quoc',
            ),
            array(
                'key'      => 'ninh-binh-limestone-eco-lodge',
                'title'    => 'Ninh Bình Limestone Eco Lodge',
                'content'  => 'Lodge nép mình giữa núi đá vôi và hồ sen, phù hợp cho hành trình thư giãn, đạp xe và khám phá Tràng An.',
                'meta'     => array(
                    'property_type'   => 'homestay',
                    'address'         => 'Trường Yên, Hoa Lư, Ninh Bình',
                    'base_price'      => 1450000,
                    'weekend_price'   => 1750000,
                    'cleaning_fee'    => 120000,
                    'extra_guest_fee' => 180000,
                    'included_guests' => 2,
                    'max_guests'      => 4,
                    'bedrooms'        => 2,
                    'bathrooms'       => 2,
                    'check_in_time'   => '14:00',
                    'check_out_time'  => '11:30',
                    'amenities'       => "Xe đạp miễn phí\nBữa sáng địa phương\nTour chèo thuyền\nSân vườn lớn",
                    'highlight_text'  => 'Thức dậy giữa non nước và mùi cỏ mới cắt.',
                    'image_url'       => 'https://images.unsplash.com/photo-1445019980597-93fa8acb246c?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1445019980597-93fa8acb246c?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'  => 'ninh-binh',
            ),
            array(
                'key'      => 'da-nang-ocean-view-apartment',
                'title'    => 'Đà Nẵng Ocean View Apartment',
                'content'  => 'Căn hộ hiện đại gần biển Mỹ Khê, có ban công rộng và khu bếp đầy đủ cho chuyến đi dài ngày.',
                'meta'     => array(
                    'property_type'   => 'apartment',
                    'address'         => 'Sơn Trà, Đà Nẵng',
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
                    'amenities'       => "Ban công biển\nMáy giặt\nBếp đầy đủ\nBãi đỗ xe",
                    'highlight_text'  => 'Đi biển buổi sáng, ngắm thành phố lên đèn buổi tối.',
                    'image_url'       => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1484154218962-a197022b5858?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'  => 'da-nang',
            ),
            array(
                'key'      => 'ha-giang-cloud-loop-house',
                'title'    => 'Hà Giang Cloud Loop House',
                'content'  => 'Nhà nghỉ ấm cúng trên cung đường vòng cung Đông Bắc, có sân ngắm núi và bếp lửa cho buổi tối se lạnh.',
                'meta'     => array(
                    'property_type'   => 'homestay',
                    'address'         => 'Quản Bạ, Hà Giang',
                    'base_price'      => 980000,
                    'weekend_price'   => 1180000,
                    'cleaning_fee'    => 80000,
                    'extra_guest_fee' => 160000,
                    'included_guests' => 2,
                    'max_guests'      => 4,
                    'bedrooms'        => 2,
                    'bathrooms'       => 1,
                    'check_in_time'   => '13:30',
                    'check_out_time'  => '11:00',
                    'amenities'       => "Bếp lửa\nSân ngắm núi\nCho thuê xe máy\nĂn tối tại nhà",
                    'highlight_text'  => 'Hợp cho hành trình phượt muốn nghỉ ấm và ngắm mây.',
                    'image_url'       => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1472396961693-142e6e269027?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1500534314209-a25ddb2bd429?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'  => 'ha-giang',
            ),
            array(
                'key'      => 'nha-trang-bayfront-hotel',
                'title'    => 'Nha Trang Bayfront Hotel',
                'content'  => 'Khách sạn mặt tiền biển với nhà hàng trên cao và hồ bơi tầng thượng, phù hợp cho gia đình nhỏ và khách công tác.',
                'meta'     => array(
                    'property_type'   => 'hotel',
                    'address'         => 'Trần Phú, Nha Trang, Khánh Hòa',
                    'base_price'      => 1900000,
                    'weekend_price'   => 2280000,
                    'cleaning_fee'    => 90000,
                    'extra_guest_fee' => 240000,
                    'included_guests' => 2,
                    'max_guests'      => 4,
                    'bedrooms'        => 1,
                    'bathrooms'       => 1,
                    'check_in_time'   => '14:00',
                    'check_out_time'  => '12:00',
                    'amenities'       => "Hồ bơi tầng thượng\nNhà hàng\nPhòng gym\nDịch vụ tour",
                    'highlight_text'  => 'Một bên là biển, một bên là nhịp sống trung tâm thành phố.',
                    'image_url'       => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1578683010236-d716f9a3f461?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'  => 'nha-trang',
            ),
            array(
                'key'      => 'mui-ne-sand-dune-villa',
                'title'    => 'Mũi Né Sand Dune Villa',
                'content'  => 'Villa nghỉ dưỡng gần đồi cát với hồ bơi riêng, khoảng sân lớn và khu bếp ngoài trời cho nhóm bạn đông người.',
                'meta'     => array(
                    'property_type'   => 'villa',
                    'address'         => 'Hàm Tiến, Phan Thiết, Bình Thuận',
                    'base_price'      => 3550000,
                    'weekend_price'   => 4200000,
                    'cleaning_fee'    => 280000,
                    'extra_guest_fee' => 320000,
                    'included_guests' => 6,
                    'max_guests'      => 12,
                    'bedrooms'        => 4,
                    'bathrooms'       => 4,
                    'check_in_time'   => '14:00',
                    'check_out_time'  => '12:00',
                    'amenities'       => "Hồ bơi riêng\nBếp ngoài trời\nKaraoke phòng khách\nXe jeep tour",
                    'highlight_text'  => 'Đủ rộng cho kỳ nghỉ đông người nhưng vẫn giữ được chất nghỉ dưỡng riêng tư.',
                    'image_url'       => 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1400&q=80',
                    'gallery_urls'    => "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1505693416388-c4f3496f1f71?auto=format&fit=crop&w=1400&q=80\nhttps://images.unsplash.com/photo-1499793983690-e29da59ef1c2?auto=format&fit=crop&w=1400&q=80",
                ),
                'location'  => 'mui-ne',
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
            'hoi-an'     => 'Hội An',
            'da-lat'     => 'Đà Lạt',
            'phu-quoc'   => 'Phú Quốc',
            'ninh-binh'  => 'Ninh Bình',
            'da-nang'    => 'Đà Nẵng',
            'ha-giang'   => 'Hà Giang',
            'nha-trang'  => 'Nha Trang',
            'mui-ne'     => 'Mũi Né',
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
