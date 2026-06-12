<?php

if (! defined('ABSPATH')) {
    exit;
}

class SBM_Admin {
    protected $booking_service;

    public function __construct($booking_service) {
        $this->booking_service = $booking_service;

        add_action('admin_menu', array($this, 'register_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_post_sbm_update_booking', array($this, 'handle_booking_update'));
        add_action('admin_post_sbm_add_block', array($this, 'handle_add_block'));
        add_action('admin_post_sbm_delete_block', array($this, 'handle_delete_block'));
    }

    public function register_menu() {
        add_menu_page(
            'StayBook',
            'StayBook',
            'manage_options',
            'staybook-dashboard',
            array($this, 'render_dashboard'),
            'dashicons-calendar-alt',
            26
        );

        add_submenu_page('staybook-dashboard', 'Dashboard', 'Dashboard', 'manage_options', 'staybook-dashboard', array($this, 'render_dashboard'));
        add_submenu_page('staybook-dashboard', 'Bookings', 'Bookings', 'manage_options', 'staybook-bookings', array($this, 'render_bookings'));
        add_submenu_page('staybook-dashboard', 'Lich chan', 'Lich chan', 'manage_options', 'staybook-blocks', array($this, 'render_blocks'));
        add_submenu_page('staybook-dashboard', 'Cai dat', 'Cai dat', 'manage_options', 'staybook-settings', array($this, 'render_settings'));
    }

    public function register_settings() {
        register_setting(
            'sbm_settings_group',
            SBM_OPTION_KEY,
            array($this, 'sanitize_settings')
        );
    }

    public function sanitize_settings($input) {
        return array(
            'currency_symbol'         => sanitize_text_field(isset($input['currency_symbol']) ? $input['currency_symbol'] : '₫'),
            'currency_code'           => sanitize_text_field(isset($input['currency_code']) ? $input['currency_code'] : 'VND'),
            'service_fee_type'        => sanitize_text_field(isset($input['service_fee_type']) ? $input['service_fee_type'] : 'percent'),
            'service_fee_amount'      => sanitize_text_field(isset($input['service_fee_amount']) ? $input['service_fee_amount'] : '5'),
            'allow_guest_booking'     => isset($input['allow_guest_booking']) ? 'yes' : 'no',
            'require_login_to_book'   => isset($input['require_login_to_book']) ? 'yes' : 'no',
            'default_booking_status'  => sanitize_text_field(isset($input['default_booking_status']) ? $input['default_booking_status'] : 'pending'),
            'notification_email'      => sanitize_email(isset($input['notification_email']) ? $input['notification_email'] : get_option('admin_email')),
            'bank_transfer_text'      => sanitize_textarea_field(isset($input['bank_transfer_text']) ? $input['bank_transfer_text'] : ''),
        );
    }

    public function handle_booking_update() {
        if (! current_user_can('manage_options')) {
            wp_die('Khong du quyen.');
        }

        check_admin_referer('sbm_update_booking');

        $booking_id      = isset($_POST['booking_id']) ? (int) $_POST['booking_id'] : 0;
        $status          = isset($_POST['status']) ? sanitize_text_field(wp_unslash($_POST['status'])) : 'pending';
        $payment_status  = isset($_POST['payment_status']) ? sanitize_text_field(wp_unslash($_POST['payment_status'])) : 'pending';

        $this->booking_service->update_booking($booking_id, $status, $payment_status);

        wp_safe_redirect(admin_url('admin.php?page=staybook-bookings&updated=1'));
        exit;
    }

    public function handle_add_block() {
        if (! current_user_can('manage_options')) {
            wp_die('Khong du quyen.');
        }

        check_admin_referer('sbm_add_block');
        $result = $this->booking_service->add_block(wp_unslash($_POST));
        $status = is_wp_error($result) ? 'error=1' : 'updated=1';
        wp_safe_redirect(admin_url('admin.php?page=staybook-blocks&' . $status));
        exit;
    }

    public function handle_delete_block() {
        if (! current_user_can('manage_options')) {
            wp_die('Khong du quyen.');
        }

        check_admin_referer('sbm_delete_block');
        $block_id = isset($_GET['block_id']) ? (int) $_GET['block_id'] : 0;
        $this->booking_service->delete_block($block_id);
        wp_safe_redirect(admin_url('admin.php?page=staybook-blocks&deleted=1'));
        exit;
    }

    public function render_dashboard() {
        $stats = $this->booking_service->get_dashboard_stats();
        ?>
        <div class="wrap">
            <h1>StayBook Dashboard</h1>
            <div class="sbm-stats-grid">
                <div class="sbm-stat-card">
                    <span>Tong booking</span>
                    <strong><?php echo esc_html($stats['total_bookings']); ?></strong>
                </div>
                <div class="sbm-stat-card">
                    <span>Cho xac nhan</span>
                    <strong><?php echo esc_html($stats['pending']); ?></strong>
                </div>
                <div class="sbm-stat-card">
                    <span>Da xac nhan</span>
                    <strong><?php echo esc_html($stats['confirmed']); ?></strong>
                </div>
                <div class="sbm-stat-card">
                    <span>Doanh thu da thu</span>
                    <strong><?php echo esc_html(sbm_format_money($stats['revenue'])); ?></strong>
                </div>
            </div>
            <div class="sbm-admin-panel">
                <h2>Cong viec nhanh</h2>
                <p><a class="button button-primary" href="<?php echo esc_url(admin_url('post-new.php?post_type=sbm_property')); ?>">Them cho o moi</a></p>
                <p><a class="button" href="<?php echo esc_url(admin_url('admin.php?page=staybook-bookings')); ?>">Xem tat ca booking</a></p>
                <p><a class="button" href="<?php echo esc_url(admin_url('admin.php?page=staybook-blocks')); ?>">Quan ly lich chan</a></p>
            </div>
        </div>
        <?php
    }

    public function render_bookings() {
        $filters = array(
            'status'         => isset($_GET['status']) ? sanitize_text_field(wp_unslash($_GET['status'])) : '',
            'payment_status' => isset($_GET['payment_status']) ? sanitize_text_field(wp_unslash($_GET['payment_status'])) : '',
            'search'         => isset($_GET['s']) ? sanitize_text_field(wp_unslash($_GET['s'])) : '',
        );
        $bookings = $this->booking_service->get_bookings($filters);
        ?>
        <div class="wrap">
            <h1>Quan ly booking</h1>
            <form method="get" class="sbm-filter-bar">
                <input type="hidden" name="page" value="staybook-bookings">
                <input type="search" name="s" placeholder="Tim ma booking, ten, email" value="<?php echo esc_attr($filters['search']); ?>">
                <select name="status">
                    <option value="">Tat ca trang thai</option>
                    <?php foreach (sbm_get_booking_statuses() as $value => $label) : ?>
                        <option value="<?php echo esc_attr($value); ?>" <?php selected($filters['status'], $value); ?>><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                </select>
                <select name="payment_status">
                    <option value="">Tat ca thanh toan</option>
                    <?php foreach (sbm_get_payment_statuses() as $value => $label) : ?>
                        <option value="<?php echo esc_attr($value); ?>" <?php selected($filters['payment_status'], $value); ?>><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                </select>
                <button class="button">Loc</button>
            </form>
            <table class="widefat striped">
                <thead>
                    <tr>
                        <th>Ma</th>
                        <th>Khach hang</th>
                        <th>Cho o</th>
                        <th>Lich</th>
                        <th>Khach</th>
                        <th>Tong tien</th>
                        <th>Cap nhat</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)) : ?>
                        <tr><td colspan="7">Chua co booking nao.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($bookings as $booking) : ?>
                        <tr>
                            <td>
                                <strong><?php echo esc_html($booking['booking_code']); ?></strong><br>
                                <small><?php echo esc_html(mysql2date('d/m/Y H:i', $booking['created_at'])); ?></small>
                            </td>
                            <td>
                                <?php echo esc_html($booking['customer_name']); ?><br>
                                <small><?php echo esc_html($booking['customer_email']); ?></small><br>
                                <small><?php echo esc_html($booking['customer_phone']); ?></small>
                            </td>
                            <td><?php echo esc_html(get_the_title((int) $booking['property_id'])); ?></td>
                            <td>
                                <?php echo esc_html(mysql2date('d/m/Y', $booking['check_in'])); ?> - <?php echo esc_html(mysql2date('d/m/Y', $booking['check_out'])); ?><br>
                                <small><?php echo esc_html($booking['nights']); ?> dem</small>
                            </td>
                            <td><?php echo esc_html($booking['guests']); ?></td>
                            <td><?php echo esc_html(sbm_format_money($booking['total_amount'])); ?></td>
                            <td>
                                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                                    <?php wp_nonce_field('sbm_update_booking'); ?>
                                    <input type="hidden" name="action" value="sbm_update_booking">
                                    <input type="hidden" name="booking_id" value="<?php echo esc_attr($booking['id']); ?>">
                                    <select name="status">
                                        <?php foreach (sbm_get_booking_statuses() as $value => $label) : ?>
                                            <option value="<?php echo esc_attr($value); ?>" <?php selected($booking['status'], $value); ?>><?php echo esc_html($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <select name="payment_status">
                                        <?php foreach (sbm_get_payment_statuses() as $value => $label) : ?>
                                            <option value="<?php echo esc_attr($value); ?>" <?php selected($booking['payment_status'], $value); ?>><?php echo esc_html($label); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="button button-small">Luu</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    public function render_blocks() {
        $blocks = $this->booking_service->get_blocks();
        $properties = get_posts(
            array(
                'post_type'      => 'sbm_property',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
            )
        );
        ?>
        <div class="wrap">
            <h1>Lich chan</h1>
            <div class="sbm-two-column">
                <div class="sbm-admin-panel">
                    <h2>Them khoang ngay chan</h2>
                    <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                        <?php wp_nonce_field('sbm_add_block'); ?>
                        <input type="hidden" name="action" value="sbm_add_block">
                        <p>
                            <label><strong>Cho o</strong></label><br>
                            <select name="property_id" required>
                                <option value="">Chon cho o</option>
                                <?php foreach ($properties as $property) : ?>
                                    <option value="<?php echo esc_attr($property->ID); ?>"><?php echo esc_html($property->post_title); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </p>
                        <p>
                            <label><strong>Tu ngay</strong></label><br>
                            <input type="date" name="start_date" required>
                        </p>
                        <p>
                            <label><strong>Den ngay</strong></label><br>
                            <input type="date" name="end_date" required>
                        </p>
                        <p>
                            <label><strong>Ly do</strong></label><br>
                            <input class="widefat" type="text" name="reason">
                        </p>
                        <p><button class="button button-primary">Them lich chan</button></p>
                    </form>
                </div>
                <div class="sbm-admin-panel">
                    <h2>Danh sach lich chan</h2>
                    <table class="widefat striped">
                        <thead>
                            <tr>
                                <th>Cho o</th>
                                <th>Khoang ngay</th>
                                <th>Ly do</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($blocks)) : ?>
                                <tr><td colspan="4">Chua co lich chan nao.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($blocks as $block) : ?>
                                <tr>
                                    <td><?php echo esc_html(get_the_title((int) $block['property_id'])); ?></td>
                                    <td><?php echo esc_html(mysql2date('d/m/Y', $block['start_date'])); ?> - <?php echo esc_html(mysql2date('d/m/Y', $block['end_date'])); ?></td>
                                    <td><?php echo esc_html($block['reason']); ?></td>
                                    <td>
                                        <a class="button button-small" href="<?php echo esc_url(wp_nonce_url(admin_url('admin-post.php?action=sbm_delete_block&block_id=' . (int) $block['id']), 'sbm_delete_block')); ?>">Xoa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php
    }

    public function render_settings() {
        $settings = sbm_get_settings();
        ?>
        <div class="wrap">
            <h1>Cai dat StayBook</h1>
            <form method="post" action="options.php" class="sbm-admin-panel">
                <?php settings_fields('sbm_settings_group'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Ky hieu tien te</th>
                        <td><input type="text" name="<?php echo esc_attr(SBM_OPTION_KEY); ?>[currency_symbol]" value="<?php echo esc_attr($settings['currency_symbol']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row">Ma tien te</th>
                        <td><input type="text" name="<?php echo esc_attr(SBM_OPTION_KEY); ?>[currency_code]" value="<?php echo esc_attr($settings['currency_code']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row">Kieu phi dich vu</th>
                        <td>
                            <select name="<?php echo esc_attr(SBM_OPTION_KEY); ?>[service_fee_type]">
                                <option value="percent" <?php selected($settings['service_fee_type'], 'percent'); ?>>Phan tram</option>
                                <option value="flat" <?php selected($settings['service_fee_type'], 'flat'); ?>>So tien co dinh</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Gia tri phi dich vu</th>
                        <td><input type="number" step="0.01" min="0" name="<?php echo esc_attr(SBM_OPTION_KEY); ?>[service_fee_amount]" value="<?php echo esc_attr($settings['service_fee_amount']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row">Email nhan thong bao</th>
                        <td><input class="regular-text" type="email" name="<?php echo esc_attr(SBM_OPTION_KEY); ?>[notification_email]" value="<?php echo esc_attr($settings['notification_email']); ?>"></td>
                    </tr>
                    <tr>
                        <th scope="row">Trang thai booking mac dinh</th>
                        <td>
                            <select name="<?php echo esc_attr(SBM_OPTION_KEY); ?>[default_booking_status]">
                                <?php foreach (sbm_get_booking_statuses() as $value => $label) : ?>
                                    <option value="<?php echo esc_attr($value); ?>" <?php selected($settings['default_booking_status'], $value); ?>><?php echo esc_html($label); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Cho phep khach vang lai dat phong</th>
                        <td><label><input type="checkbox" name="<?php echo esc_attr(SBM_OPTION_KEY); ?>[allow_guest_booking]" value="yes" <?php checked($settings['allow_guest_booking'], 'yes'); ?>> Bat</label></td>
                    </tr>
                    <tr>
                        <th scope="row">Bat buoc dang nhap de dat</th>
                        <td><label><input type="checkbox" name="<?php echo esc_attr(SBM_OPTION_KEY); ?>[require_login_to_book]" value="yes" <?php checked($settings['require_login_to_book'], 'yes'); ?>> Bat</label></td>
                    </tr>
                    <tr>
                        <th scope="row">Huong dan chuyen khoan</th>
                        <td><textarea class="large-text" rows="6" name="<?php echo esc_attr(SBM_OPTION_KEY); ?>[bank_transfer_text]"><?php echo esc_textarea($settings['bank_transfer_text']); ?></textarea></td>
                    </tr>
                </table>
                <?php submit_button('Luu cai dat'); ?>
            </form>
        </div>
        <?php
    }
}
