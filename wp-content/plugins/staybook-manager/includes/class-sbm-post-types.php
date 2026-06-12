<?php

if (! defined('ABSPATH')) {
    exit;
}

class SBM_Post_Types {
    public static function register() {
        register_post_type(
            'sbm_property',
            array(
                'labels'       => array(
                    'name'          => 'Chỗ ở',
                    'singular_name' => 'Chỗ ở',
                    'add_new_item'  => 'Thêm chỗ ở mới',
                    'edit_item'     => 'Sửa chỗ ở',
                    'menu_name'     => 'Chỗ ở',
                ),
                'public'       => true,
                'show_in_rest' => true,
                'menu_icon'    => 'dashicons-building',
                'supports'     => array('title', 'editor', 'excerpt', 'thumbnail'),
                'has_archive'  => true,
                'rewrite'      => array('slug' => 'cho-o'),
            )
        );

        register_taxonomy(
            'sbm_location',
            'sbm_property',
            array(
                'labels'            => array(
                    'name'          => 'Khu vực',
                    'singular_name' => 'Khu vực',
                ),
                'hierarchical'      => true,
                'show_admin_column' => true,
                'show_in_rest'      => true,
                'rewrite'           => array('slug' => 'khu-vuc'),
            )
        );
    }

    public static function register_meta_boxes() {
        add_meta_box(
            'sbm-property-details',
            'Thông tin chỗ ở',
            array(__CLASS__, 'render_property_meta_box'),
            'sbm_property',
            'normal',
            'high'
        );
    }

    public static function render_property_meta_box($post) {
        $details = sbm_get_property_details($post->ID);
        $types   = sbm_get_property_types();
        wp_nonce_field('sbm_save_property_meta', 'sbm_property_meta_nonce');
        ?>
        <div class="sbm-admin-grid">
            <p>
                <label for="sbm_property_type"><strong>Loại hình</strong></label><br>
                <select name="sbm_property_type" id="sbm_property_type">
                    <?php foreach ($types as $value => $label) : ?>
                        <option value="<?php echo esc_attr($value); ?>" <?php selected($details['property_type'], $value); ?>><?php echo esc_html($label); ?></option>
                    <?php endforeach; ?>
                </select>
            </p>
            <p>
                <label for="sbm_address"><strong>Địa chỉ</strong></label><br>
                <input class="widefat" type="text" name="sbm_address" id="sbm_address" value="<?php echo esc_attr($details['address']); ?>">
            </p>
            <p>
                <label for="sbm_room_size"><strong>Dien tich</strong></label><br>
                <input class="widefat" type="text" name="sbm_room_size" id="sbm_room_size" value="<?php echo esc_attr($details['room_size']); ?>" placeholder="45 m2">
            </p>
            <p>
                <label for="sbm_view_type"><strong>Huong nhin</strong></label><br>
                <input class="widefat" type="text" name="sbm_view_type" id="sbm_view_type" value="<?php echo esc_attr($details['view_type']); ?>" placeholder="Bien, thanh pho, san vuon...">
            </p>
            <p>
                <label for="sbm_rating"><strong>Diem danh gia</strong></label><br>
                <input type="number" min="0" max="5" step="0.1" name="sbm_rating" id="sbm_rating" value="<?php echo esc_attr($details['rating']); ?>">
            </p>
            <p>
                <label for="sbm_review_count"><strong>So luot danh gia</strong></label><br>
                <input type="number" min="0" step="1" name="sbm_review_count" id="sbm_review_count" value="<?php echo esc_attr($details['review_count']); ?>">
            </p>
            <p>
                <label for="sbm_base_price"><strong>Giá cơ bản / đêm</strong></label><br>
                <input type="number" min="0" step="1000" name="sbm_base_price" id="sbm_base_price" value="<?php echo esc_attr($details['base_price']); ?>">
            </p>
            <p>
                <label for="sbm_weekend_price"><strong>Giá cuối tuần / đêm</strong></label><br>
                <input type="number" min="0" step="1000" name="sbm_weekend_price" id="sbm_weekend_price" value="<?php echo esc_attr($details['weekend_price']); ?>">
            </p>
            <p>
                <label for="sbm_cleaning_fee"><strong>Phí vệ sinh</strong></label><br>
                <input type="number" min="0" step="1000" name="sbm_cleaning_fee" id="sbm_cleaning_fee" value="<?php echo esc_attr($details['cleaning_fee']); ?>">
            </p>
            <p>
                <label for="sbm_extra_guest_fee"><strong>Phí khách phụ / đêm</strong></label><br>
                <input type="number" min="0" step="1000" name="sbm_extra_guest_fee" id="sbm_extra_guest_fee" value="<?php echo esc_attr($details['extra_guest_fee']); ?>">
            </p>
            <p>
                <label for="sbm_deposit_percent"><strong>Dat coc (%)</strong></label><br>
                <input type="number" min="0" max="100" step="1" name="sbm_deposit_percent" id="sbm_deposit_percent" value="<?php echo esc_attr($details['deposit_percent']); ?>">
            </p>
            <p>
                <label for="sbm_included_guests"><strong>Số khách bao gồm</strong></label><br>
                <input type="number" min="1" step="1" name="sbm_included_guests" id="sbm_included_guests" value="<?php echo esc_attr($details['included_guests']); ?>">
            </p>
            <p>
                <label for="sbm_max_guests"><strong>Số khách tối đa</strong></label><br>
                <input type="number" min="1" step="1" name="sbm_max_guests" id="sbm_max_guests" value="<?php echo esc_attr($details['max_guests']); ?>">
            </p>
            <p>
                <label for="sbm_bedrooms"><strong>Số phòng ngủ</strong></label><br>
                <input type="number" min="0" step="1" name="sbm_bedrooms" id="sbm_bedrooms" value="<?php echo esc_attr($details['bedrooms']); ?>">
            </p>
            <p>
                <label for="sbm_bathrooms"><strong>Số phòng tắm</strong></label><br>
                <input type="number" min="0" step="1" name="sbm_bathrooms" id="sbm_bathrooms" value="<?php echo esc_attr($details['bathrooms']); ?>">
            </p>
            <p>
                <label for="sbm_check_in_time"><strong>Giờ check-in</strong></label><br>
                <input type="time" name="sbm_check_in_time" id="sbm_check_in_time" value="<?php echo esc_attr($details['check_in_time']); ?>">
            </p>
            <p>
                <label for="sbm_check_out_time"><strong>Giờ check-out</strong></label><br>
                <input type="time" name="sbm_check_out_time" id="sbm_check_out_time" value="<?php echo esc_attr($details['check_out_time']); ?>">
            </p>
        </div>
        <p>
            <label for="sbm_highlight_text"><strong>Thông điệp nổi bật</strong></label><br>
            <input class="widefat" type="text" name="sbm_highlight_text" id="sbm_highlight_text" value="<?php echo esc_attr($details['highlight_text']); ?>">
        </p>
        <p>
            <label for="sbm_amenities"><strong>Tiện ích, mỗi dòng một mục</strong></label><br>
            <textarea class="widefat" rows="6" name="sbm_amenities" id="sbm_amenities"><?php echo esc_textarea($details['amenities']); ?></textarea>
        </p>
        <p>
            <label for="sbm_nearby_places"><strong>Diem gan cho o, moi dong mot muc</strong></label><br>
            <textarea class="widefat" rows="5" name="sbm_nearby_places" id="sbm_nearby_places" placeholder="Bai bien My Khe - 5 phut di bo"><?php echo esc_textarea($details['nearby_places']); ?></textarea>
        </p>
        <p>
            <label for="sbm_experience_notes"><strong>Goi y trai nghiem, moi dong mot muc</strong></label><br>
            <textarea class="widefat" rows="5" name="sbm_experience_notes" id="sbm_experience_notes" placeholder="Bua sang rieng tai ban cong"><?php echo esc_textarea($details['experience_notes']); ?></textarea>
        </p>
        <p>
            <label for="sbm_house_rules"><strong>Quy dinh rieng, moi dong mot muc</strong></label><br>
            <textarea class="widefat" rows="5" name="sbm_house_rules" id="sbm_house_rules"><?php echo esc_textarea($details['house_rules']); ?></textarea>
        </p>
        <p>
            <label for="sbm_cancellation"><strong>Chinh sach huy</strong></label><br>
            <textarea class="widefat" rows="3" name="sbm_cancellation" id="sbm_cancellation"><?php echo esc_textarea($details['cancellation']); ?></textarea>
        </p>
        <p>
            <label for="sbm_image_url"><strong>Ảnh đại diện URL</strong></label><br>
            <input class="widefat" type="url" name="sbm_image_url" id="sbm_image_url" value="<?php echo esc_attr($details['image_url']); ?>">
        </p>
        <p>
            <label for="sbm_gallery_urls"><strong>Bộ sưu tập ảnh URL, mỗi dòng một ảnh</strong></label><br>
            <textarea class="widefat" rows="5" name="sbm_gallery_urls" id="sbm_gallery_urls"><?php echo esc_textarea($details['gallery_urls']); ?></textarea>
        </p>
        <?php
    }

    public static function save_property_meta($post_id) {
        if (! isset($_POST['sbm_property_meta_nonce']) || ! wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['sbm_property_meta_nonce'])), 'sbm_save_property_meta')) {
            return;
        }

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }

        if (! current_user_can('edit_post', $post_id)) {
            return;
        }

        $fields = array(
            'property_type'   => 'sanitize_text_field',
            'address'         => 'sanitize_text_field',
            'room_size'       => 'sanitize_text_field',
            'view_type'       => 'sanitize_text_field',
            'rating'          => 'floatval',
            'review_count'    => 'intval',
            'base_price'      => 'floatval',
            'weekend_price'   => 'floatval',
            'cleaning_fee'    => 'floatval',
            'extra_guest_fee' => 'floatval',
            'deposit_percent' => 'intval',
            'included_guests' => 'intval',
            'max_guests'      => 'intval',
            'bedrooms'        => 'intval',
            'bathrooms'       => 'intval',
            'check_in_time'   => 'sanitize_text_field',
            'check_out_time'  => 'sanitize_text_field',
            'highlight_text'  => 'sanitize_text_field',
            'amenities'       => 'sanitize_textarea_field',
            'nearby_places'   => 'sanitize_textarea_field',
            'experience_notes'=> 'sanitize_textarea_field',
            'house_rules'     => 'sanitize_textarea_field',
            'cancellation'    => 'sanitize_textarea_field',
            'image_url'       => 'esc_url_raw',
            'gallery_urls'    => 'sanitize_textarea_field',
        );

        foreach ($fields as $field => $sanitizer) {
            $posted_value = isset($_POST['sbm_' . $field]) ? wp_unslash($_POST['sbm_' . $field]) : '';
            update_post_meta($post_id, '_sbm_' . $field, call_user_func($sanitizer, $posted_value));
        }
    }
}
