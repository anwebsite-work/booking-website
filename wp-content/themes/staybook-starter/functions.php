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
                'primary' => 'Menu chính',
                'footer'  => 'Menu footer',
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

/* ── Fallback navigation ── */
function royelle_fallback_menu($location = 'primary') {
    $links = array(
        'Trang chủ'    => home_url('/'),
        'Phòng & Suite' => get_post_type_archive_link('sbm_property') ?: home_url('/'),
        'Nhà hàng'     => home_url('/nha-hang'),
        'Gallery'      => home_url('/gallery'),
        'Blog'         => home_url('/blog'),
        'Giới thiệu'   => home_url('/gioi-thieu'),
        'Liên hệ'      => home_url('/lien-he'),
    );

    $class = 'primary' === $location ? 'header-nav js-mobile-nav' : 'footer-links';

    echo '<nav class="' . esc_attr($class) . '">';
    foreach ($links as $label => $url) {
        echo '<a href="' . esc_url($url) . '">' . esc_html($label) . '</a>';
    }
    echo '</nav>';
}

/* ── Demo property seeder ── */
function royelle_seed_demo_properties() {
    if (! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'] ?? '')), 'royelle_seed_demo')) {
        wp_die('Security check failed.');
    }
    if (! current_user_can('manage_options')) {
        wp_die('Unauthorized.');
    }

    $items = array(
        array(
            'title'     => 'Phòng Superior Hướng Biển',
            'content'   => 'Phòng Superior với tầm nhìn biển tuyệt đẹp, nội thất hiện đại và đầy đủ tiện nghi cao cấp dành cho cặp đôi.',
            'type'      => 'hotel',
            'price'     => 1800000,
            'weekend'   => 2200000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'Ban công riêng nhìn ra biển, bồn tắm đứng, minibar',
            'address'   => '24 Trần Phú, Nha Trang, Khánh Hòa',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nMini bar\nBan công",
            'seed'      => 'beach-superior',
        ),
        array(
            'title'     => 'Phòng Deluxe Hướng Vườn',
            'content'   => 'Phòng Deluxe nhìn ra khu vườn nhiệt đới xanh mát, lý tưởng để nghỉ ngơi và thư giãn.',
            'type'      => 'hotel',
            'price'     => 2200000,
            'weekend'   => 2700000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'View vườn nhiệt đới, bồn tắm riêng, sàn gỗ tự nhiên',
            'address'   => '15 Lê Lợi, Hội An, Quảng Nam',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nTủ lạnh\nBãi đỗ xe",
            'seed'      => 'garden-deluxe',
        ),
        array(
            'title'     => 'Suite Junior Thành Phố',
            'content'   => 'Suite Junior hiện đại với tầm nhìn toàn cảnh thành phố, phòng khách và phòng ngủ tách biệt, phù hợp cho chuyến công tác.',
            'type'      => 'hotel',
            'price'     => 3500000,
            'weekend'   => 4200000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'View thành phố từ tầng cao, phòng khách riêng, executive lounge',
            'address'   => '68 Lê Thánh Tôn, Quận 1, TP. HCM',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nMini bar\nKitchenette",
            'seed'      => 'junior-suite-city',
        ),
        array(
            'title'     => 'Suite Senior Sky View',
            'content'   => 'Suite Senior cao cấp với cửa sổ kính từ sàn đến trần, mang đến cảm giác lơ lửng giữa bầu trời đêm rực rỡ.',
            'type'      => 'hotel',
            'price'     => 5000000,
            'weekend'   => 6000000,
            'bedrooms'  => 1,
            'bathrooms' => 2,
            'guests'    => 2,
            'highlight' => 'Cửa sổ sàn-trần, bồn tắm kính, phòng thay đồ walk-in',
            'address'   => '32 Nguyễn Huệ, Quận 1, TP. HCM',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nMini bar\nPhòng thay đồ",
            'seed'      => 'sky-view-suite',
        ),
        array(
            'title'     => 'Phòng Classic Tiêu Chuẩn',
            'content'   => 'Phòng Classic với thiết kế truyền thống ấm cúng, đầy đủ tiện nghi cơ bản, giá cả phải chăng cho kỳ nghỉ ngắn ngày.',
            'type'      => 'hotel',
            'price'     => 950000,
            'weekend'   => 1200000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'Giá tốt, gần trung tâm, bãi đỗ xe miễn phí',
            'address'   => '10 Đinh Tiên Hoàng, Hoàn Kiếm, Hà Nội',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBãi đỗ xe",
            'seed'      => 'classic-standard',
        ),
        array(
            'title'     => 'Penthouse Hoàng Gia',
            'content'   => 'Penthouse sang trọng bậc nhất tại tầng thượng, sân thượng riêng tư với hồ bơi nhỏ và view 360 độ thành phố.',
            'type'      => 'hotel',
            'price'     => 12000000,
            'weekend'   => 15000000,
            'bedrooms'  => 3,
            'bathrooms' => 3,
            'guests'    => 6,
            'highlight' => 'Sân thượng riêng, hồ bơi plunge pool, butler riêng',
            'address'   => '1 Đại lộ Lê Duẩn, Quận 1, TP. HCM',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nPool\nKitchen\nBãi đỗ xe",
            'seed'      => 'royal-penthouse',
        ),
        array(
            'title'     => 'Villa Bờ Biển',
            'content'   => 'Villa riêng tư ngay bờ biển với hồ bơi tràn viền, sân vườn nhiệt đới và bãi biển riêng, hoàn hảo cho gia đình.',
            'type'      => 'villa',
            'price'     => 8000000,
            'weekend'   => 10000000,
            'bedrooms'  => 3,
            'bathrooms' => 3,
            'guests'    => 8,
            'highlight' => 'Hồ bơi tràn viền, bãi biển riêng, bếp ngoài trời',
            'address'   => '5 Võ Nguyên Giáp, Ngũ Hành Sơn, Đà Nẵng',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nPool\nKitchen\nBBQ",
            'seed'      => 'beach-villa',
        ),
        array(
            'title'     => 'Phòng Gia Đình Deluxe',
            'content'   => 'Phòng Gia Đình rộng rãi với 2 phòng ngủ kết nối, lý tưởng cho gia đình có trẻ nhỏ hoặc nhóm bạn.',
            'type'      => 'hotel',
            'price'     => 4000000,
            'weekend'   => 4800000,
            'bedrooms'  => 2,
            'bathrooms' => 2,
            'guests'    => 5,
            'highlight' => '2 phòng ngủ kết nối, khu vực sinh hoạt chung, ghế sofa giường',
            'address'   => '88 Bạch Đằng, Hải Châu, Đà Nẵng',
            'amenities' => "WiFi\nĐiều hòa\nTV\nTủ lạnh\nMicrowave\nBãi đỗ xe",
            'seed'      => 'family-deluxe',
        ),
        array(
            'title'     => 'Suite Cặp Đôi Hướng Sông',
            'content'   => 'Suite lãng mạn dành riêng cho cặp đôi, nhìn ra sông Hàn lung linh về đêm, bồn tắm jacuzzi đôi và giường king size.',
            'type'      => 'hotel',
            'price'     => 5500000,
            'weekend'   => 6800000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'View sông Hàn, Jacuzzi đôi, giường King, champagne welcome',
            'address'   => '200 Trần Phú, Hải Châu, Đà Nẵng',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nMini bar\nBan công",
            'seed'      => 'couple-suite-river',
        ),
        array(
            'title'     => 'Căn Hộ Pool Access',
            'content'   => 'Căn hộ hiện đại với cửa thẳng ra hồ bơi, không gian bếp đầy đủ, phù hợp cho kỳ nghỉ dài ngày tự túc.',
            'type'      => 'apartment',
            'price'     => 4500000,
            'weekend'   => 5500000,
            'bedrooms'  => 2,
            'bathrooms' => 1,
            'guests'    => 4,
            'highlight' => 'Cửa thẳng ra hồ bơi, bếp đầy đủ, giặt riêng',
            'address'   => '36 Phạm Văn Đồng, Sơn Trà, Đà Nẵng',
            'amenities' => "WiFi\nĐiều hòa\nTV\nKitchen\nPool\nMáy giặt",
            'seed'      => 'pool-access-apt',
        ),
        array(
            'title'     => 'Biệt Thự Riêng Tư 4PN',
            'content'   => 'Biệt thự sang trọng 4 phòng ngủ trong khuôn viên resort, hồ bơi riêng, bếp đầy đủ và dịch vụ butler 24/7.',
            'type'      => 'villa',
            'price'     => 15000000,
            'weekend'   => 18000000,
            'bedrooms'  => 4,
            'bathrooms' => 4,
            'guests'    => 10,
            'highlight' => 'Hồ bơi riêng, butler 24/7, xe đưa đón sân bay',
            'address'   => 'Khu resort Phú Quốc, Kiên Giang',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nPool\nKitchen\nGym\nBBQ",
            'seed'      => 'private-villa-4br',
        ),
        array(
            'title'     => 'Phòng Superior Phố Cổ',
            'content'   => 'Phòng Superior mang đậm phong cách Hội An cổ điển, nằm ngay trong lòng phố cổ, cách Chùa Cầu 200m.',
            'type'      => 'homestay',
            'price'     => 1200000,
            'weekend'   => 1500000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'Phong cách Hội An cổ điển, ngay phố cổ, bữa sáng miễn phí',
            'address'   => '7 Nguyễn Thị Minh Khai, Hội An, Quảng Nam',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBãi đỗ xe",
            'seed'      => 'hoian-superior',
        ),
        array(
            'title'     => 'Suite Honeymoon Đặc Biệt',
            'content'   => 'Suite lãng mạn nhất dành cho tuần trăng mật, với cánh hoa hồng, nến thơm, bồn tắm cánh hoa và view biển tuyệt đẹp.',
            'type'      => 'resort',
            'price'     => 7000000,
            'weekend'   => 8500000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'Trang trí hoa hồng, bồn tắm bong bóng, view biển, bữa tối riêng',
            'address'   => 'Resort Vinpearl, Nha Trang, Khánh Hòa',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nPool\nMini bar\nBan công",
            'seed'      => 'honeymoon-suite',
        ),
        array(
            'title'     => 'Phòng Executive Business',
            'content'   => 'Phòng Executive dành cho doanh nhân với bàn làm việc rộng, phòng họp mini và kết nối executive lounge.',
            'type'      => 'hotel',
            'price'     => 3800000,
            'weekend'   => 3800000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'Executive lounge, phòng họp riêng, in ấn miễn phí',
            'address'   => '50 Lý Thường Kiệt, Hoàn Kiếm, Hà Nội',
            'amenities' => "WiFi\nĐiều hòa\nTV\nMini bar\nBãi đỗ xe",
            'seed'      => 'executive-business',
        ),
        array(
            'title'     => 'Studio Cao Cấp Trung Tâm',
            'content'   => 'Studio hiện đại và tiện nghi ngay trung tâm thành phố, lý tưởng cho chuyến công tác ngắn ngày hoặc kỳ nghỉ cuối tuần.',
            'type'      => 'apartment',
            'price'     => 1600000,
            'weekend'   => 2000000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'Trung tâm thành phố, bếp mini, view đường phố sầm uất',
            'address'   => '120 Đinh Tiên Hoàng, Quận 1, TP. HCM',
            'amenities' => "WiFi\nĐiều hòa\nTV\nKitchenette\nTủ lạnh",
            'seed'      => 'city-studio',
        ),
        array(
            'title'     => 'Bungalow Mộc Nhiên',
            'content'   => 'Bungalow độc lập giữa thiên nhiên núi rừng Đà Lạt, lò sưởi vintage, hồ tắm ngoài trời và vườn hoa đủ màu sắc.',
            'type'      => 'homestay',
            'price'     => 2500000,
            'weekend'   => 3200000,
            'bedrooms'  => 1,
            'bathrooms' => 1,
            'guests'    => 2,
            'highlight' => 'Lò sưởi, hồ tắm ngoài trời, vườn hoa, view đồi chè',
            'address'   => 'Đường Trần Hưng Đạo, Đà Lạt, Lâm Đồng',
            'amenities' => "WiFi\nTV\nTủ lạnh\nBBQ\nVườn",
            'seed'      => 'dalat-bungalow',
        ),
        array(
            'title'     => 'Grand Suite 2 Phòng Ngủ',
            'content'   => 'Grand Suite rộng hơn 120m² với 2 phòng ngủ sang trọng, phòng khách riêng, bếp nhỏ và tầm nhìn panorama thành phố.',
            'type'      => 'hotel',
            'price'     => 8500000,
            'weekend'   => 10500000,
            'bedrooms'  => 2,
            'bathrooms' => 2,
            'guests'    => 4,
            'highlight' => '120m², phòng khách riêng, bếp nhỏ, view toàn thành phố',
            'address'   => '1 Công Trường Mê Linh, Quận 1, TP. HCM',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nMini bar\nKitchenette\nPool",
            'seed'      => 'grand-suite-2br',
        ),
        array(
            'title'     => 'Sky Villa Panorama',
            'content'   => 'Sky Villa tầng thượng với hồ bơi vô cực riêng tư, tầm nhìn 360 độ ôm trọn thành phố và vịnh biển, trải nghiệm xa xỉ đỉnh cao.',
            'type'      => 'villa',
            'price'     => 18000000,
            'weekend'   => 22000000,
            'bedrooms'  => 3,
            'bathrooms' => 3,
            'guests'    => 6,
            'highlight' => 'Hồ bơi vô cực riêng, view 360°, butler riêng, limousine',
            'address'   => 'Rooftop Tower, 2 Lê Lợi, Nha Trang, Khánh Hòa',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nPool\nKitchen\nGym\nSpa",
            'seed'      => 'sky-villa-panorama',
        ),
        array(
            'title'     => 'Phòng Kết Nối Gia Đình',
            'content'   => 'Hai phòng kết nối liền nhau, cửa thông giữa 2 phòng, phù hợp cho gia đình lớn hoặc nhóm bạn đi du lịch cùng nhau.',
            'type'      => 'hotel',
            'price'     => 3200000,
            'weekend'   => 3900000,
            'bedrooms'  => 2,
            'bathrooms' => 2,
            'guests'    => 5,
            'highlight' => '2 phòng thông nhau, tiện nghi đầy đủ, sát thang máy',
            'address'   => '45 Trần Phú, Hà Đông, Hà Nội',
            'amenities' => "WiFi\nĐiều hòa\nTV\nTủ lạnh\nBãi đỗ xe",
            'seed'      => 'connected-family',
        ),
        array(
            'title'     => 'Presidential Suite',
            'content'   => 'Đỉnh cao của sự xa xỉ — Presidential Suite 4 phòng ngủ với phòng ăn riêng, bếp full, phòng họp, đội ngũ butler và xe limousine đưa đón.',
            'type'      => 'hotel',
            'price'     => 25000000,
            'weekend'   => 30000000,
            'bedrooms'  => 4,
            'bathrooms' => 4,
            'guests'    => 8,
            'highlight' => 'Butler 24/7, limousine, chef riêng, phòng họp, hồ bơi riêng',
            'address'   => 'Tầng 40, 10 Phạm Ngọc Thạch, Quận 3, TP. HCM',
            'amenities' => "WiFi\nĐiều hòa\nTV\nBồn tắm\nPool\nKitchen\nGym\nSpa\nBãi đỗ xe",
            'seed'      => 'presidential-suite',
        ),
    );

    $created = 0;
    foreach ($items as $data) {
        $exists = get_posts(array(
            'post_type'  => 'sbm_property',
            'name'       => sanitize_title($data['title']),
            'fields'     => 'ids',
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

/* ── Home featured properties ── */
function royelle_home_properties($limit = 6) {
    return get_posts(
        array(
            'post_type'      => 'sbm_property',
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
        )
    );
}

/* ── Amenity icon map ── */
function royelle_amenity_icon($amenity) {
    $name = mb_strtolower(trim($amenity));
    $map  = array(
        'air conditioning' => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3v2.25M14.25 3v2.25M12 3v2.25M3 12h2.25M18.75 12H21M3.75 7.5l1.6 1.6M18.65 7.5l-1.6 1.6M12 8.25A3.75 3.75 0 1 0 12 15.75 3.75 3.75 0 0 0 12 8.25z"/></svg>',
        'điều hòa'         => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3v2.25M14.25 3v2.25M12 3v2.25M3 12h2.25M18.75 12H21M3.75 7.5l1.6 1.6M18.65 7.5l-1.6 1.6M12 8.25A3.75 3.75 0 1 0 12 15.75 3.75 3.75 0 0 0 12 8.25z"/></svg>',
        'wi-fi'            => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0z"/></svg>',
        'wifi'             => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 0 1 1.06 0z"/></svg>',
        'tv'               => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><rect x="2" y="3" width="20" height="14" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8M12 17v4"/></svg>',
        'bathtub'          => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16v3a7 7 0 0 1-14 0v-3zm0 0V5a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v6M9 21l-1 1M15 21l1 1"/></svg>',
        'bồn tắm'          => '<svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16v3a7 7 0 0 1-14 0v-3zm0 0V5a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v6M9 21l-1 1M15 21l1 1"/></svg>',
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
