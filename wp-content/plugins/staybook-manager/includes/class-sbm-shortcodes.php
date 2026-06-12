<?php

if (! defined('ABSPATH')) {
    exit;
}

class SBM_Shortcodes {
    protected $booking_service;

    public function __construct($booking_service) {
        $this->booking_service = $booking_service;

        add_shortcode('staybook_search', array($this, 'render_search'));
        add_shortcode('staybook_listings', array($this, 'render_listings'));
        add_shortcode('staybook_property', array($this, 'render_property'));
        add_shortcode('staybook_booking_form', array($this, 'render_booking_form'));
        add_shortcode('staybook_my_bookings', array($this, 'render_my_bookings'));
        add_shortcode('staybook_gallery', array($this, 'render_gallery'));
        add_shortcode('staybook_restaurant', array($this, 'render_restaurant'));
        add_shortcode('staybook_blog', array($this, 'render_blog'));
        add_shortcode('staybook_about', array($this, 'render_about'));
        add_shortcode('staybook_contact', array($this, 'render_contact'));
        add_shortcode('staybook_gallery_en', array($this, 'render_gallery_en'));
        add_shortcode('staybook_restaurant_en', array($this, 'render_restaurant_en'));
        add_shortcode('staybook_blog_en', array($this, 'render_blog_en'));
        add_shortcode('staybook_about_en', array($this, 'render_about_en'));
        add_shortcode('staybook_contact_en', array($this, 'render_contact_en'));

        add_action('admin_post_nopriv_sbm_submit_booking', array($this, 'handle_booking_submission'));
        add_action('admin_post_sbm_submit_booking', array($this, 'handle_booking_submission'));
    }

    public function render_gallery() {
        $items = array(
            array('seed' => 'staybook-lobby', 'title' => 'Sảnh đón khách', 'cat' => 'Không gian'),
            array('seed' => 'staybook-suite', 'title' => 'Suite hướng biển', 'cat' => 'Phòng nghỉ'),
            array('seed' => 'staybook-pool', 'title' => 'Hồ bơi tầng thượng', 'cat' => 'Tiện ích'),
            array('seed' => 'staybook-breakfast', 'title' => 'Bữa sáng riêng', 'cat' => 'Ẩm thực'),
            array('seed' => 'staybook-spa', 'title' => 'Spa thư giãn', 'cat' => 'Wellness'),
            array('seed' => 'staybook-terrace', 'title' => 'Sân hiên hoàng hôn', 'cat' => 'Trải nghiệm'),
            array('seed' => 'staybook-family-room', 'title' => 'Phòng gia đình', 'cat' => 'Phòng nghỉ'),
            array('seed' => 'staybook-restaurant', 'title' => 'Nhà hàng', 'cat' => 'Ẩm thực'),
            array('seed' => 'staybook-city-view', 'title' => 'View thành phố', 'cat' => 'Không gian'),
        );

        ob_start();
        ?>
        <section class="static-page-section">
            <div class="static-page-head" data-reveal>
                <span class="section-label">Gallery</span>
                <h2>Không gian nghỉ dưỡng qua từng khung hình</h2>
                <p>Những góc nhìn tiêu biểu về phòng nghỉ, tiện ích, ẩm thực và trải nghiệm tại StayBook.</p>
            </div>
            <div class="gallery-masonry" data-reveal-group>
                <?php foreach ($items as $index => $item) : ?>
                    <figure class="gallery-tile<?php echo 0 === $index || 5 === $index ? ' gallery-tile--wide' : ''; ?>" data-reveal>
                        <img src="<?php echo esc_url('https://picsum.photos/seed/' . $item['seed'] . '/900/650'); ?>" alt="<?php echo esc_attr($item['title']); ?>" loading="lazy">
                        <figcaption>
                            <span><?php echo esc_html($item['cat']); ?></span>
                            <strong><?php echo esc_html($item['title']); ?></strong>
                        </figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_restaurant() {
        $menus = array(
            array('name' => 'Signature Breakfast', 'desc' => 'Bữa sáng Á - Âu, trái cây địa phương, cà phê rang mộc.', 'price' => '320.000đ'),
            array('name' => 'Coastal Lunch Set', 'desc' => 'Hải sản theo mùa, salad nhiệt đới, món chính nhẹ.', 'price' => '580.000đ'),
            array('name' => 'Chef Dinner Tasting', 'desc' => 'Set 5 món với pairing rượu vang hoặc mocktail.', 'price' => '1.450.000đ'),
        );

        ob_start();
        ?>
        <section class="static-page-section restaurant-page">
            <div class="static-split">
                <div data-reveal>
                    <span class="section-label">Nhà hàng</span>
                    <h2>Ẩm thực tinh tế cho từng nhịp nghỉ</h2>
                    <p>Không gian nhà hàng mở cả ngày, phục vụ bữa sáng riêng, set trưa nhẹ, tiệc tối lãng mạn và thực đơn theo mùa cho gia đình hoặc nhóm nhỏ.</p>
                    <div class="static-feature-list">
                        <span>Nguyên liệu địa phương</span>
                        <span>Phục vụ tại phòng</span>
                        <span>Set menu riêng theo dịp</span>
                    </div>
                </div>
                <img src="https://picsum.photos/seed/staybook-dining-room/900/650" alt="Nhà hàng StayBook" loading="lazy" data-reveal="right">
            </div>
            <div class="menu-grid" data-reveal-group>
                <?php foreach ($menus as $menu) : ?>
                    <article class="menu-card" data-reveal>
                        <span><?php echo esc_html($menu['price']); ?></span>
                        <h3><?php echo esc_html($menu['name']); ?></h3>
                        <p><?php echo esc_html($menu['desc']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_blog() {
        $posts = array(
            array('seed' => 'staybook-guide-1', 'cat' => 'Cẩm nang', 'title' => 'Cách chọn phòng phù hợp cho kỳ nghỉ gia đình', 'desc' => 'Những tiêu chí nên xem trước khi đặt: sức chứa, bếp, tiện ích trẻ em và chính sách check-in.'),
            array('seed' => 'staybook-guide-2', 'cat' => 'Trải nghiệm', 'title' => 'Một ngày nghỉ dưỡng chậm tại thành phố biển', 'desc' => 'Lịch trình nhẹ nhàng từ bữa sáng, spa, hoàng hôn đến bữa tối riêng tư.'),
            array('seed' => 'staybook-guide-3', 'cat' => 'Mẹo đặt phòng', 'title' => 'Khi nào nên đặt sớm để có giá tốt hơn?', 'desc' => 'Gợi ý thời điểm đặt phòng cuối tuần, mùa cao điểm và các dịp lễ.'),
        );

        ob_start();
        ?>
        <section class="static-page-section">
            <div class="static-page-head" data-reveal>
                <span class="section-label">Blog</span>
                <h2>Cẩm nang lưu trú và cảm hứng du lịch</h2>
                <p>Các bài viết mẫu giúp khách hiểu hơn về phòng, trải nghiệm và cách đặt kỳ nghỉ phù hợp.</p>
            </div>
            <div class="blog-card-grid" data-reveal-group>
                <?php foreach ($posts as $post) : ?>
                    <article class="blog-card" data-reveal>
                        <img src="<?php echo esc_url('https://picsum.photos/seed/' . $post['seed'] . '/760/480'); ?>" alt="<?php echo esc_attr($post['title']); ?>" loading="lazy">
                        <div>
                            <span><?php echo esc_html($post['cat']); ?></span>
                            <h3><?php echo esc_html($post['title']); ?></h3>
                            <p><?php echo esc_html($post['desc']); ?></p>
                            <a href="<?php echo esc_url(get_post_type_archive_link('sbm_property') ?: home_url('/cho-o')); ?>">Xem phòng phù hợp</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_about() {
        ob_start();
        ?>
        <section class="static-page-section">
            <div class="static-split">
                <img src="https://picsum.photos/seed/staybook-about-team/900/650" alt="Đội ngũ StayBook" loading="lazy" data-reveal="left">
                <div data-reveal>
                    <span class="section-label">Giới thiệu</span>
                    <h2>StayBook xây trải nghiệm lưu trú dễ đặt, dễ quản lý</h2>
                    <p>StayBook kết hợp giao diện đặt phòng hiện đại với quy trình quản trị rõ ràng cho khách sạn, homestay, villa và resort nhỏ.</p>
                    <div class="about-number-grid">
                        <div><strong>15+</strong><span>Năm kinh nghiệm vận hành</span></div>
                        <div><strong>24/7</strong><span>Hỗ trợ khách lưu trú</span></div>
                        <div><strong>4.8</strong><span>Điểm hài lòng trung bình</span></div>
                    </div>
                </div>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_contact() {
        ob_start();
        ?>
        <section class="static-page-section contact-page">
            <div class="contact-grid">
                <div class="contact-card" data-reveal>
                    <span class="section-label">Liên hệ</span>
                    <h2>Sẵn sàng hỗ trợ đặt phòng và tư vấn kỳ nghỉ</h2>
                    <p>Gửi yêu cầu cho đội ngũ StayBook hoặc liên hệ trực tiếp qua điện thoại và email.</p>
                    <div class="contact-lines">
                        <a href="tel:<?php echo esc_attr(get_option('royelle_phone', '1000000000')); ?>"><?php echo esc_html(get_option('royelle_phone', '(000) 000-0000')); ?></a>
                        <a href="mailto:<?php echo esc_attr(get_option('royelle_email', 'example@gmail.com')); ?>"><?php echo esc_html(get_option('royelle_email', 'example@gmail.com')); ?></a>
                        <span><?php echo esc_html(get_option('royelle_address', '2464 Royal Ln. Mesa, New Jersey 45463')); ?></span>
                    </div>
                </div>
                <form class="contact-form-card" data-reveal="right">
                    <label>Họ và tên<input type="text" placeholder="Nguyễn Văn A"></label>
                    <label>Email<input type="email" placeholder="email@example.com"></label>
                    <label>Nhu cầu<textarea rows="5" placeholder="Tôi muốn tư vấn phòng cho 2 người cuối tuần này..."></textarea></label>
                    <button class="sbm-button" type="button">Gửi yêu cầu</button>
                </form>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_gallery_en() {
        $items = array(
            array('seed' => 'staybook-lobby', 'title' => 'Welcome lobby', 'cat' => 'Space'),
            array('seed' => 'staybook-suite', 'title' => 'Sea-view suite', 'cat' => 'Rooms'),
            array('seed' => 'staybook-pool', 'title' => 'Rooftop pool', 'cat' => 'Facilities'),
            array('seed' => 'staybook-breakfast', 'title' => 'Private breakfast', 'cat' => 'Dining'),
            array('seed' => 'staybook-spa', 'title' => 'Relaxing spa', 'cat' => 'Wellness'),
            array('seed' => 'staybook-terrace', 'title' => 'Sunset terrace', 'cat' => 'Experience'),
            array('seed' => 'staybook-family-room', 'title' => 'Family room', 'cat' => 'Rooms'),
            array('seed' => 'staybook-restaurant', 'title' => 'Restaurant', 'cat' => 'Dining'),
            array('seed' => 'staybook-city-view', 'title' => 'City view', 'cat' => 'Space'),
        );

        ob_start();
        ?>
        <section class="static-page-section">
            <div class="static-page-head" data-reveal>
                <span class="section-label">Gallery</span>
                <h2>See the stay before you book</h2>
                <p>A simple look at our rooms, dining areas, facilities, and guest experiences.</p>
            </div>
            <div class="gallery-masonry" data-reveal-group>
                <?php foreach ($items as $index => $item) : ?>
                    <figure class="gallery-tile<?php echo 0 === $index || 5 === $index ? ' gallery-tile--wide' : ''; ?>" data-reveal>
                        <img src="<?php echo esc_url('https://picsum.photos/seed/' . $item['seed'] . '/900/650'); ?>" alt="<?php echo esc_attr($item['title']); ?>" loading="lazy">
                        <figcaption><span><?php echo esc_html($item['cat']); ?></span><strong><?php echo esc_html($item['title']); ?></strong></figcaption>
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_restaurant_en() {
        $menus = array(
            array('name' => 'Signature Breakfast', 'desc' => 'Asian and Western breakfast, local fruit, and fresh coffee.', 'price' => '320,000 VND'),
            array('name' => 'Coastal Lunch Set', 'desc' => 'Seasonal seafood, tropical salad, and a light main course.', 'price' => '580,000 VND'),
            array('name' => 'Chef Dinner Tasting', 'desc' => 'A 5-course dinner with wine or mocktail pairing.', 'price' => '1,450,000 VND'),
        );

        ob_start();
        ?>
        <section class="static-page-section restaurant-page">
            <div class="static-split">
                <div data-reveal>
                    <span class="section-label">Restaurant</span>
                    <h2>Easy dining for every part of your stay</h2>
                    <p>Our restaurant is open all day for breakfast, light lunch sets, private dinners, and seasonal menus for couples, families, or small groups.</p>
                    <div class="static-feature-list">
                        <span>Local ingredients</span>
                        <span>Room service</span>
                        <span>Private set menus</span>
                    </div>
                </div>
                <img src="https://picsum.photos/seed/staybook-dining-room/900/650" alt="StayBook restaurant" loading="lazy" data-reveal="right">
            </div>
            <div class="menu-grid" data-reveal-group>
                <?php foreach ($menus as $menu) : ?>
                    <article class="menu-card" data-reveal>
                        <span><?php echo esc_html($menu['price']); ?></span>
                        <h3><?php echo esc_html($menu['name']); ?></h3>
                        <p><?php echo esc_html($menu['desc']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_blog_en() {
        $posts = array(
            array('seed' => 'staybook-guide-1', 'cat' => 'Guide', 'title' => 'How to choose the right room for a family trip', 'desc' => 'Check capacity, kitchen access, family-friendly amenities, and check-in rules before booking.'),
            array('seed' => 'staybook-guide-2', 'cat' => 'Experience', 'title' => 'A slow and simple day by the coast', 'desc' => 'A gentle plan from breakfast and spa time to sunset and a private dinner.'),
            array('seed' => 'staybook-guide-3', 'cat' => 'Booking Tips', 'title' => 'When should you book early for better prices?', 'desc' => 'A clear guide for weekends, peak season, and holiday dates.'),
        );

        ob_start();
        ?>
        <section class="static-page-section">
            <div class="static-page-head" data-reveal>
                <span class="section-label">Blog</span>
                <h2>Simple travel guides and stay ideas</h2>
                <p>Helpful articles about rooms, guest experiences, and how to plan an easier trip.</p>
            </div>
            <div class="blog-card-grid" data-reveal-group>
                <?php foreach ($posts as $post) : ?>
                    <article class="blog-card" data-reveal>
                        <img src="<?php echo esc_url('https://picsum.photos/seed/' . $post['seed'] . '/760/480'); ?>" alt="<?php echo esc_attr($post['title']); ?>" loading="lazy">
                        <div>
                            <span><?php echo esc_html($post['cat']); ?></span>
                            <h3><?php echo esc_html($post['title']); ?></h3>
                            <p><?php echo esc_html($post['desc']); ?></p>
                            <a href="<?php echo esc_url(get_post_type_archive_link('sbm_property') ?: home_url('/cho-o')); ?>">View rooms</a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_about_en() {
        ob_start();
        ?>
        <section class="static-page-section">
            <div class="static-split">
                <img src="https://picsum.photos/seed/staybook-about-team/900/650" alt="StayBook team" loading="lazy" data-reveal="left">
                <div data-reveal>
                    <span class="section-label">About</span>
                    <h2>StayBook makes stays easy to book and simple to manage</h2>
                    <p>StayBook combines a clean booking website with a practical management flow for hotels, homestays, villas, and small resorts.</p>
                    <div class="about-number-grid">
                        <div><strong>15+</strong><span>Years of experience</span></div>
                        <div><strong>24/7</strong><span>Guest support</span></div>
                        <div><strong>4.8</strong><span>Average guest rating</span></div>
                    </div>
                </div>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_contact_en() {
        ob_start();
        ?>
        <section class="static-page-section contact-page">
            <div class="contact-grid">
                <div class="contact-card" data-reveal>
                    <span class="section-label">Contact</span>
                    <h2>Need help with a booking?</h2>
                    <p>Send us a request or contact the StayBook team directly by phone or email.</p>
                    <div class="contact-lines">
                        <a href="tel:<?php echo esc_attr(get_option('royelle_phone', '1000000000')); ?>"><?php echo esc_html(get_option('royelle_phone', '(000) 000-0000')); ?></a>
                        <a href="mailto:<?php echo esc_attr(get_option('royelle_email', 'example@gmail.com')); ?>"><?php echo esc_html(get_option('royelle_email', 'example@gmail.com')); ?></a>
                        <span><?php echo esc_html(get_option('royelle_address', '2464 Royal Ln. Mesa, New Jersey 45463')); ?></span>
                    </div>
                </div>
                <form class="contact-form-card" data-reveal="right">
                    <label>Full name<input type="text" placeholder="Alex Nguyen"></label>
                    <label>Email<input type="email" placeholder="email@example.com"></label>
                    <label>Request<textarea rows="5" placeholder="I need a room for 2 guests this weekend..."></textarea></label>
                    <button class="sbm-button" type="button">Send Request</button>
                </form>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function handle_booking_submission() {
        check_admin_referer('sbm_submit_booking');

        $redirect_to = isset($_POST['redirect_to']) ? esc_url_raw(wp_unslash($_POST['redirect_to'])) : home_url('/');
        $result      = $this->booking_service->create_booking(wp_unslash($_POST));

        if (is_wp_error($result)) {
            sbm_redirect_back($redirect_to, 'error', $result->get_error_message());
        }

        sbm_redirect_back($redirect_to, 'success', 'Booking đã được gửi thành công.', $result['booking_code']);
    }

    public function render_search() {
        $locations = get_terms(array('taxonomy' => 'sbm_location', 'hide_empty' => false));
        $check_in  = isset($_GET['check_in']) ? sanitize_text_field(wp_unslash($_GET['check_in'])) : '';
        $check_out = isset($_GET['check_out']) ? sanitize_text_field(wp_unslash($_GET['check_out'])) : '';
        $guests    = isset($_GET['guests']) ? (int) $_GET['guests'] : 2;
        $type      = isset($_GET['property_type']) ? sanitize_text_field(wp_unslash($_GET['property_type'])) : '';
        $location  = isset($_GET['location']) ? sanitize_text_field(wp_unslash($_GET['location'])) : '';

        ob_start();
        ?>
        <section class="sbm-search-section">
            <div class="sbm-shell">
                <div class="sbm-search-card">
                    <div>
                        <p class="sbm-eyebrow">StayBook</p>
                        <h2>Tìm chỗ ở phù hợp chỉ trong vài thao tác</h2>
                    </div>
                    <form class="sbm-search-form" method="get">
                        <div class="sbm-field">
                            <label>Khu vực</label>
                            <select name="location">
                                <option value="">Mọi nơi</option>
                                <?php foreach ($locations as $term) : ?>
                                    <option value="<?php echo esc_attr($term->slug); ?>" <?php selected($location, $term->slug); ?>><?php echo esc_html($term->name); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="sbm-field">
                            <label>Loại hình</label>
                            <select name="property_type">
                                <option value="">Tất cả</option>
                                <?php foreach (sbm_get_property_types() as $value => $label) : ?>
                                    <option value="<?php echo esc_attr($value); ?>" <?php selected($type, $value); ?>><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="sbm-field">
                            <label>Check-in</label>
                            <input type="date" name="check_in" value="<?php echo esc_attr($check_in); ?>">
                        </div>
                        <div class="sbm-field">
                            <label>Check-out</label>
                            <input type="date" name="check_out" value="<?php echo esc_attr($check_out); ?>">
                        </div>
                        <div class="sbm-field">
                            <label>Số khách</label>
                            <input type="number" min="1" name="guests" value="<?php echo esc_attr($guests); ?>">
                        </div>
                        <button class="sbm-button" type="submit">Tìm ngay</button>
                    </form>
                </div>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_listings($atts) {
        $atts = shortcode_atts(
            array(
                'limit'            => 9,
                'show_unavailable' => 'no',
            ),
            $atts
        );

        $location  = isset($_GET['location']) ? sanitize_text_field(wp_unslash($_GET['location'])) : '';
        $type      = isset($_GET['property_type']) ? sanitize_text_field(wp_unslash($_GET['property_type'])) : '';
        $check_in  = isset($_GET['check_in']) ? sanitize_text_field(wp_unslash($_GET['check_in'])) : '';
        $check_out = isset($_GET['check_out']) ? sanitize_text_field(wp_unslash($_GET['check_out'])) : '';
        $guests    = isset($_GET['guests']) ? max(1, (int) $_GET['guests']) : 2;

        $query_args = array(
            'post_type'      => 'sbm_property',
            'post_status'    => 'publish',
            'posts_per_page' => (int) $atts['limit'],
            'meta_query'     => array('relation' => 'AND'),
        );

        if ($location) {
            $query_args['tax_query'] = array(
                array(
                    'taxonomy' => 'sbm_location',
                    'field'    => 'slug',
                    'terms'    => $location,
                ),
            );
        }

        if ($type) {
            $query_args['meta_query'][] = array(
                'key'   => '_sbm_property_type',
                'value' => $type,
            );
        }

        if ($guests) {
            $query_args['meta_query'][] = array(
                'key'     => '_sbm_max_guests',
                'value'   => $guests,
                'type'    => 'NUMERIC',
                'compare' => '>=',
            );
        }

        $query        = new WP_Query($query_args);
        $rendered_any = false;

        ob_start();
        ?>
        <section class="sbm-listing-section">
            <div class="sbm-shell">
                <div class="sbm-section-head">
                    <div>
                        <p class="sbm-eyebrow">Danh sách chỗ ở</p>
                        <h2>Lựa chọn phù hợp cho kỳ nghỉ tiếp theo</h2>
                    </div>
                    <?php if ($check_in && $check_out) : ?>
                        <p class="sbm-range-pill"><?php echo esc_html(mysql2date('d/m/Y', $check_in)); ?> - <?php echo esc_html(mysql2date('d/m/Y', $check_out)); ?> · <?php echo esc_html($guests); ?> khách</p>
                    <?php endif; ?>
                </div>
                <div class="sbm-property-grid">
                    <?php while ($query->have_posts()) : $query->the_post(); ?>
                        <?php
                        $property_id = get_the_ID();
                        $details     = sbm_get_property_details($property_id);
                        $available   = true;
                        $pricing     = null;

                        if ($check_in && $check_out) {
                            $available = $this->booking_service->is_available($property_id, $check_in, $check_out);
                            $pricing   = $this->booking_service->calculate_price($property_id, $check_in, $check_out, $guests);

                            if (! $available && 'yes' !== $atts['show_unavailable']) {
                                continue;
                            }
                        }

                        $rendered_any = true;
                        $terms        = get_the_terms($property_id, 'sbm_location');
                        $image_url    = sbm_get_property_image_url($property_id, 'large');
                        ?>
                        <article class="sbm-property-card">
                            <a class="sbm-property-media" href="<?php echo esc_url(get_permalink($property_id)); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php echo get_the_post_thumbnail($property_id, 'large'); ?>
                                <?php elseif ($image_url) : ?>
                                    <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title($property_id)); ?>" loading="lazy">
                                <?php else : ?>
                                    <div class="sbm-image-fallback"></div>
                                <?php endif; ?>
                                <span class="sbm-badge"><?php echo esc_html(sbm_label($details['property_type'], sbm_get_property_types(), $details['property_type'])); ?></span>
                            </a>
                            <div class="sbm-property-body">
                                <div class="sbm-property-meta">
                                    <span><?php echo esc_html(! empty($terms) && ! is_wp_error($terms) ? $terms[0]->name : 'Điểm đến đẹp'); ?></span>
                                    <span><?php echo esc_html($details['max_guests']); ?> khách</span>
                                    <span><?php echo esc_html($details['bedrooms']); ?> PN</span>
                                </div>
                                <h3><a href="<?php echo esc_url(get_permalink($property_id)); ?>"><?php the_title(); ?></a></h3>
                                <p><?php echo esc_html($details['highlight_text'] ? $details['highlight_text'] : wp_trim_words(get_the_excerpt(), 18)); ?></p>
                                <div class="sbm-property-footer">
                                    <div>
                                        <?php if ($pricing && ! is_wp_error($pricing)) : ?>
                                            <strong><?php echo esc_html(sbm_format_money($pricing['total_amount'])); ?></strong>
                                            <span>/ <?php echo esc_html($pricing['nights']); ?> đêm</span>
                                        <?php else : ?>
                                            <strong><?php echo esc_html(sbm_format_money($details['base_price'])); ?></strong>
                                            <span>/ đêm</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="sbm-cta-group">
                                        <?php if ($check_in && $check_out) : ?>
                                            <span class="sbm-status-pill <?php echo $available ? 'available' : 'unavailable'; ?>">
                                                <?php echo $available ? 'Còn phòng' : 'Hết phòng'; ?>
                                            </span>
                                        <?php endif; ?>
                                        <a class="sbm-link-button" href="<?php echo esc_url(sbm_get_booking_page_url(array('staybook_property' => $property_id))); ?>">Đặt ngay</a>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                    <?php if (! $rendered_any) : ?>
                        <article class="sbm-empty-state">
                            <h3>Chưa tìm thấy chỗ ở phù hợp</h3>
                            <p>Hãy đổi ngày, địa điểm hoặc số lượng khách để thử lại.</p>
                        </article>
                    <?php endif; ?>
                    <?php wp_reset_postdata(); ?>
                </div>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_property($atts) {
        $atts = shortcode_atts(array('id' => 0), $atts);

        $property_id = (int) $atts['id'];
        if (! $property_id && isset($_GET['staybook_property'])) {
            $property_id = (int) $_GET['staybook_property'];
        }
        if (! $property_id && is_singular('sbm_property')) {
            $property_id = get_the_ID();
        }

        if (! $property_id || 'publish' !== get_post_status($property_id)) {
            return '<div class="sbm-alert sbm-alert-error">Bạn hãy chọn một chỗ ở để xem chi tiết đặt phòng.</div>';
        }

        $details       = sbm_get_property_details($property_id);
        $amenities     = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $details['amenities'])));
        $terms         = get_the_terms($property_id, 'sbm_location');
        $gallery_urls  = sbm_get_property_gallery_urls($property_id);
        $primary_image = sbm_get_property_image_url($property_id, 'large');

        ob_start();
        ?>
        <section class="sbm-property-detail">
            <div class="sbm-shell">
                <div class="sbm-detail-grid">
                    <div class="sbm-detail-main">
                        <div class="sbm-detail-media">
                            <?php if (has_post_thumbnail($property_id)) : ?>
                                <?php echo get_the_post_thumbnail($property_id, 'large'); ?>
                            <?php elseif ($primary_image) : ?>
                                <img src="<?php echo esc_url($primary_image); ?>" alt="<?php echo esc_attr(get_the_title($property_id)); ?>" loading="eager">
                            <?php else : ?>
                                <div class="sbm-image-fallback"></div>
                            <?php endif; ?>
                        </div>
                        <?php if (! empty($gallery_urls)) : ?>
                            <div class="sbm-gallery-strip">
                                <?php foreach ($gallery_urls as $gallery_image) : ?>
                                    <figure class="sbm-gallery-card">
                                        <img src="<?php echo esc_url($gallery_image); ?>" alt="<?php echo esc_attr(get_the_title($property_id)); ?>" loading="lazy">
                                    </figure>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <div class="sbm-detail-copy">
                            <p class="sbm-eyebrow"><?php echo esc_html(! empty($terms) && ! is_wp_error($terms) ? $terms[0]->name : 'Điểm đến'); ?></p>
                            <h1><?php echo esc_html(get_the_title($property_id)); ?></h1>
                            <p class="sbm-highlight"><?php echo esc_html($details['highlight_text']); ?></p>
                            <div class="sbm-property-facts">
                                <span><?php echo esc_html(sbm_label($details['property_type'], sbm_get_property_types(), $details['property_type'])); ?></span>
                                <span><?php echo esc_html($details['bedrooms']); ?> phòng ngủ</span>
                                <span><?php echo esc_html($details['bathrooms']); ?> phòng tắm</span>
                                <span><?php echo esc_html($details['max_guests']); ?> khách</span>
                            </div>
                            <p><?php echo esc_html($details['address']); ?></p>
                            <div class="sbm-accordion-list">
                                <article class="sbm-accordion" data-sbm-accordion>
                                    <button class="sbm-accordion__button" type="button" data-sbm-accordion-button aria-expanded="true">
                                        <span>Mô tả chỗ ở</span>
                                        <span class="sbm-accordion__icon">+</span>
                                    </button>
                                    <div class="sbm-accordion__panel" data-sbm-accordion-panel>
                                        <div class="sbm-content-text"><?php echo wp_kses_post(wpautop(get_post_field('post_content', $property_id))); ?></div>
                                    </div>
                                </article>
                                <?php if ($amenities) : ?>
                                    <article class="sbm-accordion" data-sbm-accordion>
                                        <button class="sbm-accordion__button" type="button" data-sbm-accordion-button aria-expanded="false">
                                            <span>Tiện ích nổi bật</span>
                                            <span class="sbm-accordion__icon">+</span>
                                        </button>
                                        <div class="sbm-accordion__panel" data-sbm-accordion-panel hidden>
                                            <div class="sbm-amenity-list">
                                                <?php foreach ($amenities as $amenity) : ?>
                                                    <span><?php echo esc_html($amenity); ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </article>
                                <?php endif; ?>
                                <article class="sbm-accordion" data-sbm-accordion>
                                    <button class="sbm-accordion__button" type="button" data-sbm-accordion-button aria-expanded="false">
                                        <span>Chính sách nhận và trả phòng</span>
                                        <span class="sbm-accordion__icon">+</span>
                                    </button>
                                    <div class="sbm-accordion__panel" data-sbm-accordion-panel hidden>
                                        <ul class="sbm-policy-list">
                                            <li>Nhận phòng từ <?php echo esc_html($details['check_in_time']); ?></li>
                                            <li>Trả phòng trước <?php echo esc_html($details['check_out_time']); ?></li>
                                            <li>Phụ thu khách vượt số lượng tiêu chuẩn sẽ được tính theo từng đêm.</li>
                                            <li>Booking được giữ lịch ngay sau khi admin xác nhận trên hệ thống.</li>
                                        </ul>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                    <aside class="sbm-detail-side">
                        <div class="sbm-side-card">
                            <h3>Thông tin đặt phòng</h3>
                            <ul>
                                <li>Giá từ: <?php echo esc_html(sbm_format_money($details['base_price'])); ?> / đêm</li>
                                <li>Check-in: <?php echo esc_html($details['check_in_time']); ?></li>
                                <li>Check-out: <?php echo esc_html($details['check_out_time']); ?></li>
                                <li>Phí vệ sinh: <?php echo esc_html(sbm_format_money($details['cleaning_fee'])); ?></li>
                            </ul>
                            <a class="sbm-button" href="#sbm-booking-form">Đặt phòng ngay</a>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_booking_form($atts) {
        $atts = shortcode_atts(array('id' => 0), $atts);

        $property_id = (int) $atts['id'];
        if (! $property_id && isset($_GET['staybook_property'])) {
            $property_id = (int) $_GET['staybook_property'];
        }
        if (! $property_id && is_singular('sbm_property')) {
            $property_id = get_the_ID();
        }

        if (! $property_id) {
            return '<div class="sbm-alert sbm-alert-error">No stay has been selected for booking.</div>';
        }

        if ('yes' === sbm_get_setting('require_login_to_book') && ! is_user_logged_in()) {
            return '<div class="sbm-alert sbm-alert-error">Please log in to book.</div>';
        }

        $check_in    = isset($_GET['check_in']) ? sanitize_text_field(wp_unslash($_GET['check_in'])) : '';
        $check_out   = isset($_GET['check_out']) ? sanitize_text_field(wp_unslash($_GET['check_out'])) : '';
        $guests      = isset($_GET['guests']) ? max(1, (int) $_GET['guests']) : 2;
        $user        = wp_get_current_user();
        $preview     = null;
        $current_url = home_url(sanitize_text_field(wp_unslash($_SERVER['REQUEST_URI'])));

        if ($check_in && $check_out) {
            $preview = $this->booking_service->calculate_price($property_id, $check_in, $check_out, $guests);
        }

        ob_start();
        ?>
        <section class="sbm-booking-section" id="sbm-booking-form">
            <div class="sbm-shell">
                <?php echo wp_kses_post(sbm_notice()); ?>
                <div class="sbm-booking-grid">
                    <div class="sbm-booking-card">
                        <p class="sbm-eyebrow">Booking</p>
                        <h2>Hoàn tất thông tin đặt phòng</h2>
                        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" class="sbm-booking-form">
                            <?php wp_nonce_field('sbm_submit_booking'); ?>
                            <input type="hidden" name="action" value="sbm_submit_booking">
                            <input type="hidden" name="property_id" value="<?php echo esc_attr($property_id); ?>">
                            <input type="hidden" name="redirect_to" value="<?php echo esc_url($current_url); ?>">
                            <div class="sbm-field">
                                <label>Họ và tên</label>
                                <input type="text" name="customer_name" required value="<?php echo esc_attr(is_user_logged_in() ? $user->display_name : ''); ?>">
                            </div>
                            <div class="sbm-form-split">
                                <div class="sbm-field">
                                    <label>Email</label>
                                    <input type="email" name="customer_email" required value="<?php echo esc_attr(is_user_logged_in() ? $user->user_email : ''); ?>">
                                </div>
                                <div class="sbm-field">
                                    <label>Số điện thoại</label>
                                    <input type="text" name="customer_phone" required>
                                </div>
                            </div>
                            <div class="sbm-form-split">
                                <div class="sbm-field">
                                    <label>Check-in</label>
                                    <input type="date" name="check_in" required value="<?php echo esc_attr($check_in); ?>">
                                </div>
                                <div class="sbm-field">
                                    <label>Check-out</label>
                                    <input type="date" name="check_out" required value="<?php echo esc_attr($check_out); ?>">
                                </div>
                            </div>
                            <div class="sbm-form-split">
                                <div class="sbm-field">
                                    <label>Số khách</label>
                                    <input type="number" min="1" name="guests" required value="<?php echo esc_attr($guests); ?>">
                                </div>
                                <div class="sbm-field">
                                    <label>Hình thức thanh toán</label>
                                    <select name="payment_method" data-sbm-payment-select>
                                        <option value="pay_later">Thanh toán sau</option>
                                        <option value="bank_transfer">Chuyển khoản</option>
                                    </select>
                                </div>
                            </div>
                            <div class="sbm-field">
                                <label>Yêu cầu thêm</label>
                                <textarea name="notes" rows="4" placeholder="Giờ đến dự kiến, nhu cầu check-in sớm, trang trí phòng..."></textarea>
                            </div>
                            <div class="sbm-bank-note" data-sbm-bank-note hidden>
                                <?php echo wp_kses_post(nl2br(esc_html(sbm_get_setting('bank_transfer_text')))); ?>
                            </div>
                            <button class="sbm-button" type="submit">Gửi booking</button>
                        </form>
                    </div>
                    <aside class="sbm-price-summary">
                        <h3>Tạm tính</h3>
                        <p class="sbm-summary-title"><?php echo esc_html(get_the_title($property_id)); ?></p>
                        <?php if ($preview && ! is_wp_error($preview)) : ?>
                            <ul>
                                <li>Số đêm: <strong><?php echo esc_html($preview['nights']); ?></strong></li>
                                <li>Tiền phòng: <strong><?php echo esc_html(sbm_format_money($preview['base_subtotal'])); ?></strong></li>
                                <li>Phí khách phụ: <strong><?php echo esc_html(sbm_format_money($preview['extra_guest_fee'])); ?></strong></li>
                                <li>Phí vệ sinh: <strong><?php echo esc_html(sbm_format_money($preview['cleaning_fee'])); ?></strong></li>
                                <li>Phí dịch vụ: <strong><?php echo esc_html(sbm_format_money($preview['service_fee'])); ?></strong></li>
                            </ul>
                            <div class="sbm-summary-total">
                                <span>Tổng tạm tính</span>
                                <strong><?php echo esc_html(sbm_format_money($preview['total_amount'])); ?></strong>
                            </div>
                        <?php else : ?>
                            <p>Nhập ngày nhận và trả phòng để xem tổng tạm tính.</p>
                        <?php endif; ?>
                    </aside>
                </div>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    public function render_my_bookings() {
        $bookings = array();

        if (is_user_logged_in()) {
            $bookings = $this->booking_service->get_bookings(array('user_id' => get_current_user_id(), 'limit' => 20));
        } elseif (! empty($_GET['sbm_lookup_email'])) {
            $bookings = $this->booking_service->get_bookings(
                array(
                    'email' => sanitize_email(wp_unslash($_GET['sbm_lookup_email'])),
                    'limit' => 20,
                )
            );
        }

        ob_start();
        ?>
        <section class="sbm-account-section">
            <div class="sbm-shell">
                <div class="sbm-account-card">
                    <p class="sbm-eyebrow">Theo dõi booking</p>
                    <h2>Trạng thái đặt phòng của bạn</h2>
                    <?php if (! is_user_logged_in()) : ?>
                        <form method="get" class="sbm-lookup-form">
                            <input type="email" name="sbm_lookup_email" placeholder="Nhập email đã dùng để đặt phòng" value="<?php echo isset($_GET['sbm_lookup_email']) ? esc_attr(wp_unslash($_GET['sbm_lookup_email'])) : ''; ?>" required>
                            <button class="sbm-button" type="submit">Tra cứu</button>
                        </form>
                    <?php endif; ?>
                    <div class="sbm-booking-table-wrap">
                        <table class="sbm-booking-table">
                            <thead>
                                <tr>
                                    <th>Mã</th>
                                    <th>Chỗ ở</th>
                                    <th>Lịch ở</th>
                                    <th>Trạng thái</th>
                                    <th>Thanh toán</th>
                                    <th>Tổng tiền</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($bookings)) : ?>
                                    <tr><td colspan="6">Chưa có booking nào được tìm thấy.</td></tr>
                                <?php endif; ?>
                                <?php foreach ($bookings as $booking) : ?>
                                    <tr>
                                        <td><?php echo esc_html($booking['booking_code']); ?></td>
                                        <td><?php echo esc_html(get_the_title((int) $booking['property_id'])); ?></td>
                                        <td><?php echo esc_html(mysql2date('d/m/Y', $booking['check_in'])); ?> - <?php echo esc_html(mysql2date('d/m/Y', $booking['check_out'])); ?></td>
                                        <td><?php echo esc_html(sbm_label($booking['status'], sbm_get_booking_statuses(), $booking['status'])); ?></td>
                                        <td><?php echo esc_html(sbm_label($booking['payment_status'], sbm_get_payment_statuses(), $booking['payment_status'])); ?></td>
                                        <td><?php echo esc_html(sbm_format_money($booking['total_amount'])); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
        <?php

        $html = ob_get_clean();

        return $this->englishize($html);
    }

    protected function englishize($html) {
        $map = array(
            'TÃ¬m chá»— á»Ÿ phÃ¹ há»£p chá»‰ trong vÃ i thao tÃ¡c' => 'Find the right stay in a few easy steps',
            'Khu vá»±c' => 'Location',
            'Má»i nÆ¡i' => 'Any location',
            'Loáº¡i hÃ¬nh' => 'Type',
            'Táº¥t cáº£' => 'All types',
            'Sá»‘ khÃ¡ch' => 'Guests',
            'TÃ¬m ngay' => 'Search',
            'Danh sÃ¡ch chá»— á»Ÿ' => 'Available Stays',
            'Lá»±a chá»n phÃ¹ há»£p cho ká»³ nghá»‰ tiáº¿p theo' => 'Good options for your next trip',
            'khÃ¡ch' => 'guests',
            'Äiá»ƒm Ä‘áº¿n Ä‘áº¹p' => 'Great location',
            'Ä‘Ãªm' => 'night',
            'CÃ²n phÃ²ng' => 'Available',
            'Háº¿t phÃ²ng' => 'Unavailable',
            'Äáº·t ngay' => 'Book Now',
            'ChÆ°a tÃ¬m tháº¥y chá»— á»Ÿ phÃ¹ há»£p' => 'No matching stays found',
            'HÃ£y Ä‘á»•i ngÃ y, Ä‘á»‹a Ä‘iá»ƒm hoáº·c sá»‘ lÆ°á»£ng khÃ¡ch Ä‘á»ƒ thá»­ láº¡i.' => 'Try changing your dates, location, or number of guests.',
            'Báº¡n hÃ£y chá»n má»™t chá»— á»Ÿ Ä‘á»ƒ xem chi tiáº¿t Ä‘áº·t phÃ²ng.' => 'Please choose a stay to view booking details.',
            'Äiá»ƒm Ä‘áº¿n' => 'Destination',
            'phÃ²ng ngá»§' => 'bedrooms',
            'phÃ²ng táº¯m' => 'bathrooms',
            'MÃ´ táº£ chá»— á»Ÿ' => 'Stay Description',
            'Tiá»‡n Ã­ch ná»•i báº­t' => 'Key Amenities',
            'ChÃ­nh sÃ¡ch nháº­n vÃ  tráº£ phÃ²ng' => 'Check-in and Check-out Policy',
            'Nháº­n phÃ²ng tá»«' => 'Check-in from',
            'Tráº£ phÃ²ng trÆ°á»›c' => 'Check-out before',
            'Phá»¥ thu khÃ¡ch vÆ°á»£t sá»‘ lÆ°á»£ng tiÃªu chuáº©n sáº½ Ä‘Æ°á»£c tÃ­nh theo tá»«ng Ä‘Ãªm.' => 'Extra guests may be charged per night.',
            'Booking Ä‘Æ°á»£c giá»¯ lá»‹ch ngay sau khi admin xÃ¡c nháº­n trÃªn há»‡ thá»‘ng.' => 'Your dates are held after the team confirms your booking.',
            'ThÃ´ng tin Ä‘áº·t phÃ²ng' => 'Booking Information',
            'GiÃ¡ tá»«:' => 'Price from:',
            'PhÃ­ vá»‡ sinh:' => 'Cleaning fee:',
            'Äáº·t phÃ²ng ngay' => 'Book Now',
            'ChÆ°a cÃ³ chá»— á»Ÿ nÃ o Ä‘Æ°á»£c chá»n Ä‘á»ƒ Ä‘áº·t phÃ²ng.' => 'No stay has been selected for booking.',
            'Vui lÃ²ng Ä‘Äƒng nháº­p Ä‘á»ƒ Ä‘áº·t phÃ²ng.' => 'Please log in to book.',
            'HoÃ n táº¥t thÃ´ng tin Ä‘áº·t phÃ²ng' => 'Complete Your Booking Details',
            'Há» vÃ  tÃªn' => 'Full Name',
            'Sá»‘ Ä‘iá»‡n thoáº¡i' => 'Phone Number',
            'HÃ¬nh thá»©c thanh toÃ¡n' => 'Payment Method',
            'Thanh toÃ¡n sau' => 'Pay Later',
            'Chuyá»ƒn khoáº£n' => 'Bank Transfer',
            'YÃªu cáº§u thÃªm' => 'Special Requests',
            'Giá» Ä‘áº¿n dá»± kiáº¿n, nhu cáº§u check-in sá»›m, trang trÃ­ phÃ²ng...' => 'Arrival time, early check-in, room setup, or other notes...',
            'Gá»­i booking' => 'Send Booking',
            'Táº¡m tÃ­nh' => 'Price Estimate',
            'Sá»‘ Ä‘Ãªm:' => 'Nights:',
            'Tiá»n phÃ²ng:' => 'Room subtotal:',
            'PhÃ­ khÃ¡ch phá»¥:' => 'Extra guest fee:',
            'PhÃ­ vá»‡ sinh:' => 'Cleaning fee:',
            'PhÃ­ dá»‹ch vá»¥:' => 'Service fee:',
            'Tá»•ng táº¡m tÃ­nh' => 'Estimated Total',
            'Nháº­p ngÃ y nháº­n vÃ  tráº£ phÃ²ng Ä‘á»ƒ xem tá»•ng táº¡m tÃ­nh.' => 'Enter check-in and check-out dates to see the estimate.',
            'Theo dÃµi booking' => 'Track Booking',
            'Tráº¡ng thÃ¡i Ä‘áº·t phÃ²ng cá»§a báº¡n' => 'Your Booking Status',
            'Nháº­p email Ä‘Ã£ dÃ¹ng Ä‘á»ƒ Ä‘áº·t phÃ²ng' => 'Enter the email used for your booking',
            'Tra cá»©u' => 'Search',
            'MÃ£' => 'Code',
            'Chá»— á»Ÿ' => 'Stay',
            'Lá»‹ch á»Ÿ' => 'Stay Dates',
            'Tráº¡ng thÃ¡i' => 'Status',
            'Thanh toÃ¡n' => 'Payment',
            'Tá»•ng tiá»n' => 'Total',
            'ChÆ°a cÃ³ booking nÃ o Ä‘Æ°á»£c tÃ¬m tháº¥y.' => 'No bookings were found.',
            'Booking Ä‘Ã£ Ä‘Æ°á»£c gá»­i thÃ nh cÃ´ng.' => 'Your booking request was sent successfully.',
            'Booking đã được gửi thành công.' => 'Your booking request was sent successfully.',
            'Tìm chỗ ở phù hợp chỉ trong vài thao tác' => 'Find the right stay in a few easy steps',
            'Khu vực' => 'Location',
            'Mọi nơi' => 'Any location',
            'Loại hình' => 'Type',
            'Tất cả' => 'All types',
            'Số khách' => 'Guests',
            'Tìm ngay' => 'Search',
            'Danh sách chỗ ở' => 'Available Stays',
            'Lựa chọn phù hợp cho kỳ nghỉ tiếp theo' => 'Good options for your next trip',
            'khách' => 'guests',
            'Còn phòng' => 'Available',
            'Hết phòng' => 'Unavailable',
            'Đặt ngay' => 'Book Now',
            'Chưa tìm thấy chỗ ở phù hợp' => 'No matching stays found',
            'Hãy đổi ngày, địa điểm hoặc số lượng khách để thử lại.' => 'Try changing your dates, location, or number of guests.',
            'Bạn hãy chọn một chỗ ở để xem chi tiết đặt phòng.' => 'Please choose a stay to view booking details.',
            'Điểm đến' => 'Destination',
            'phòng ngủ' => 'bedrooms',
            'phòng tắm' => 'bathrooms',
            'Mô tả chỗ ở' => 'Stay Description',
            'Tiện ích nổi bật' => 'Key Amenities',
            'Chính sách nhận và trả phòng' => 'Check-in and Check-out Policy',
            'Nhận phòng từ' => 'Check-in from',
            'Trả phòng trước' => 'Check-out before',
            'Phụ thu khách vượt số lượng tiêu chuẩn sẽ được tính theo từng đêm.' => 'Extra guests may be charged per night.',
            'Booking được giữ lịch ngay sau khi admin xác nhận trên hệ thống.' => 'Your dates are held after the team confirms your booking.',
            'Thông tin đặt phòng' => 'Booking Information',
            'Giá từ:' => 'Price from:',
            'Phí vệ sinh:' => 'Cleaning fee:',
            'Đặt phòng ngay' => 'Book Now',
            'Chưa có chỗ ở nào được chọn để đặt phòng.' => 'No stay has been selected for booking.',
            'Vui lòng đăng nhập để đặt phòng.' => 'Please log in to book.',
            'Hoàn tất thông tin đặt phòng' => 'Complete Your Booking Details',
            'Họ và tên' => 'Full Name',
            'Số điện thoại' => 'Phone Number',
            'Hình thức thanh toán' => 'Payment Method',
            'Thanh toán sau' => 'Pay Later',
            'Chuyển khoản' => 'Bank Transfer',
            'Yêu cầu thêm' => 'Special Requests',
            'Giờ đến dự kiến, nhu cầu check-in sớm, trang trí phòng...' => 'Arrival time, early check-in, room setup, or other notes...',
            'Gửi booking' => 'Send Booking',
            'Tạm tính' => 'Price Estimate',
            'Số đêm:' => 'Nights:',
            'Tiền phòng:' => 'Room subtotal:',
            'Phí khách phụ:' => 'Extra guest fee:',
            'Phí dịch vụ:' => 'Service fee:',
            'Tổng tạm tính' => 'Estimated Total',
            'Nhập ngày nhận và trả phòng để xem tổng tạm tính.' => 'Enter check-in and check-out dates to see the estimate.',
            'Theo dõi booking' => 'Track Booking',
            'Trạng thái đặt phòng của bạn' => 'Your Booking Status',
            'Nhập email đã dùng để đặt phòng' => 'Enter the email used for your booking',
            'Tra cứu' => 'Search',
            'Mã' => 'Code',
            'Chỗ ở' => 'Stay',
            'Lịch ở' => 'Stay Dates',
            'Trạng thái' => 'Status',
            'Thanh toán' => 'Payment',
            'Tổng tiền' => 'Total',
            'Chưa có booking nào được tìm thấy.' => 'No bookings were found.',
        );

        return strtr($html, $map);
    }
}
