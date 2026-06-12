<?php
if (! defined('ABSPATH')) { exit; }

get_header();

while (have_posts()) :
    the_post();

    $pid          = get_the_ID();
    $details      = sbm_get_property_details($pid);
    $gallery_urls = sbm_get_property_gallery_urls($pid);
    $primary      = sbm_get_property_image_url($pid, 'large');
    $amenities    = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $details['amenities']))));
    $nearby       = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $details['nearby_places']))));
    $experiences  = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $details['experience_notes']))));
    $house_rules  = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $details['house_rules']))));
    $terms        = get_the_terms($pid, 'sbm_location');
    $location     = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : '';
    $type_label   = sbm_label($details['property_type'], sbm_get_property_types(), $details['property_type']);

    if (empty($gallery_urls) && $primary) {
        $gallery_urls = [$primary];
    }
?>

<!-- Page Banner -->
<div class="page-banner">
    <img class="page-banner__bg"
         src="<?php echo esc_url($primary ?: 'https://picsum.photos/seed/room-' . $pid . '/1920/400'); ?>"
         alt="<?php echo esc_attr(get_the_title()); ?>"
         loading="eager">
    <div class="page-banner__overlay"></div>
    <div class="page-banner__content container">
        <h1 class="page-banner__title">Chi tiết phòng</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
            <span class="breadcrumb__sep">|</span>
            <span class="breadcrumb__current">Chi tiết phòng</span>
        </nav>
    </div>
</div>

<!-- Main Content — full width -->
<div class="property-page">
    <div class="container">
        <?php echo wp_kses_post(sbm_notice()); ?>

        <div class="property-layout property-layout--full">
            <div class="property-content">

                <!-- Gallery -->
                <?php if (! empty($gallery_urls)) : ?>
                <div class="property-gallery" data-gallery data-reveal>
                    <div class="property-gallery__thumbs">
                        <?php foreach ($gallery_urls as $i => $url) : ?>
                            <button class="property-gallery__thumb<?php echo $i === 0 ? ' is-active' : ''; ?>"
                                    type="button" aria-label="Ảnh <?php echo esc_attr($i + 1); ?>">
                                <img src="<?php echo esc_url($url); ?>"
                                     alt="<?php echo esc_attr(get_the_title() . ' - ' . ($i + 1)); ?>"
                                     loading="<?php echo $i === 0 ? 'eager' : 'lazy'; ?>">
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="property-gallery__main">
                        <img data-gallery-main
                             src="<?php echo esc_url($gallery_urls[0]); ?>"
                             alt="<?php echo esc_attr(get_the_title()); ?>"
                             loading="eager"
                             style="transition:opacity .25s ease,transform .25s ease;">
                        <span class="gallery-count">1 / <?php echo esc_html(count($gallery_urls)); ?></span>
                    </div>
                </div>
                <?php else : ?>
                <div class="property-gallery property-gallery--single" data-reveal>
                    <div class="property-gallery__main" style="border-radius:var(--r-2xl);overflow:hidden;">
                        <img src="https://picsum.photos/seed/room-<?php echo $pid; ?>/1200/600"
                             alt="<?php echo esc_attr(get_the_title()); ?>"
                             loading="eager"
                             style="width:100%;height:100%;object-fit:cover;">
                    </div>
                </div>
                <?php endif; ?>

                <!-- Room info header -->
                <div class="property-info-header" data-reveal>
                    <div>
                        <div class="property-badges" style="margin-bottom:var(--sp-3);">
                            <span class="property-badge">Phòng tiêu chuẩn</span>
                            <span class="property-badge is-active"><?php echo esc_html($type_label); ?></span>
                        </div>
                        <?php if ($location || $details['address']) : ?>
                        <div class="property-address">
                            <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0z"/></svg>
                            <?php if ($location) echo esc_html($location); ?>
                            <?php if ($location && $details['address']) echo ' — '; ?>
                            <?php if ($details['address']) echo esc_html($details['address']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="property-rating">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#c9a96e"><path d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5z"/></svg>
                        <?php echo esc_html(number_format_i18n((float) $details['rating'], 1)); ?>
                        <span style="font-weight:400;color:var(--clr-muted);">(<?php echo esc_html(number_format_i18n((int) $details['review_count'])); ?> đánh giá)</span>
                    </div>
                </div>

                <!-- Title & Price -->
                <div class="property-title-row" data-reveal>
                    <h1 class="property-title"><?php the_title(); ?></h1>
                    <div class="property-price">
                        <?php echo esc_html(sbm_format_money($details['base_price'])); ?>
                        <span>/ đêm</span>
                    </div>
                </div>

                <!-- Quick facts -->
                <div class="property-facts" data-reveal>
                    <div class="property-fact">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V8.25A2.25 2.25 0 0 1 4.5 6h15a2.25 2.25 0 0 1 2.25 2.25v4.5M2.25 12.75h19.5M2.25 12.75a.75.75 0 0 1 .75.75v4.5a2.25 2.25 0 0 0 2.25 2.25h13.5A2.25 2.25 0 0 0 21.75 18v-4.5a.75.75 0 0 1 .75-.75"/></svg>
                        <?php echo esc_html($details['bedrooms']); ?> Phòng ngủ
                    </div>
                    <div class="property-fact">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 11h16v3a7 7 0 0 1-14 0v-3zm0 0V5a2 2 0 0 1 2-2h1a2 2 0 0 1 2 2v6M9 21l-1 1M15 21l1 1"/></svg>
                        <?php echo esc_html($details['bathrooms']); ?> Phòng tắm
                    </div>
                    <div class="property-fact">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/></svg>
                        <?php echo esc_html($details['room_size']); ?>
                    </div>
                    <div class="property-fact">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0z"/></svg>
                        <?php echo esc_html($details['max_guests']); ?> Khách
                    </div>
                    <div class="property-fact">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5M4.5 9.75V18A1.5 1.5 0 0 0 6 19.5h12a1.5 1.5 0 0 0 1.5-1.5V9.75M9 19.5v-6h6v6"/></svg>
                        <?php echo esc_html($details['view_type']); ?>
                    </div>
                    <!-- Inline book button for medium screens -->
                    <button class="btn btn--primary js-open-booking" style="margin-left:auto;" aria-expanded="false" aria-controls="booking-modal">
                        <svg width="17" height="17" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                        Đặt phòng ngay
                    </button>
                </div>

                <!-- Overview -->
                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--clr-gold)" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9z"/></svg>
                        Tổng quan
                    </h2>
                    <?php if ($details['highlight_text']) : ?>
                        <p style="font-size:1.05rem;color:var(--clr-text);margin-bottom:var(--sp-4);"><?php echo esc_html($details['highlight_text']); ?></p>
                    <?php endif; ?>
                    <div class="entry-content" style="font-size:.9375rem;">
                        <?php echo wp_kses_post(wpautop(get_post_field('post_content', $pid) ?: 'Phòng được thiết kế sang trọng với không gian rộng rãi, thoáng đãng. Nội thất cao cấp kết hợp hài hòa giữa phong cách hiện đại và truyền thống. View nhìn ra thành phố hoặc vườn xanh mát, mang lại cảm giác thư giãn tuyệt vời sau một ngày dài.')); ?>
                    </div>
                </div>

                <!-- Amenities -->
                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--clr-gold)" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09zM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456zM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423z"/></svg>
                        Tiện nghi phòng
                    </h2>
                    <div class="amenities-grid">
                        <?php
                        $list = !empty($amenities) ? $amenities : ['Điều hòa', 'Tivi màn hình phẳng', 'Wi-Fi tốc độ cao', 'Két an toàn điện tử', 'Hệ thống âm thanh', 'Gương trang điểm', 'Bồn tắm', 'Khu vực ngồi', 'Đồng hồ báo thức'];
                        foreach ($list as $item) : ?>
                            <div class="amenity-item">
                                <?php echo royelle_amenity_icon($item); ?>
                                <?php echo esc_html($item); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Experience notes -->
                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--clr-gold)" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3.75 14.13 8.1l4.8.7-3.47 3.38.82 4.78L12 14.7l-4.28 2.26.82-4.78L5.07 8.8l4.8-.7L12 3.75z"/></svg>
                        Điểm đáng trải nghiệm
                    </h2>
                    <div class="detail-highlight-grid">
                        <?php
                        $experience_list = ! empty($experiences) ? $experiences : array(
                            'Set up phòng theo dịp đặc biệt khi đặt trước.',
                            'Gợi ý lịch trình địa phương theo nhu cầu nghỉ dưỡng hoặc công tác.',
                            'Hỗ trợ bữa sáng, đưa đón và dịch vụ thêm theo yêu cầu.',
                        );
                        foreach ($experience_list as $item) : ?>
                            <div class="detail-highlight-card">
                                <span class="detail-highlight-card__icon">✓</span>
                                <p><?php echo esc_html($item); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Booking Rules -->
                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--clr-gold)" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/></svg>
                        Quy định đặt phòng
                    </h2>
                    <div class="rules-grid">
                        <div class="rules-col">
                            <p class="rules-col__title">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                                Nhận phòng
                            </p>
                            <ul class="rules-list">
                                <li>Nhận phòng từ <?php echo esc_html($details['check_in_time']); ?></li>
                                <li>Mang theo giấy tờ tùy thân hợp lệ</li>
                                <li>Thông báo trước nếu đến muộn sau 22:00</li>
                            </ul>
                        </div>
                        <div class="rules-col">
                            <p class="rules-col__title">
                                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75"/></svg>
                                Trả phòng
                            </p>
                            <ul class="rules-list">
                                <li>Trả phòng trước <?php echo esc_html($details['check_out_time']); ?></li>
                                <li>Hoàn trả đồ dùng đúng vị trí ban đầu</li>
                                <li>Phí phát sinh sẽ trừ vào đặt cọc</li>
                            </ul>
                        </div>
                    </div>
                    <div class="policy-panel">
                        <div>
                            <span class="policy-panel__label">Đặt cọc</span>
                            <strong><?php echo esc_html((int) $details['deposit_percent']); ?>% tổng booking</strong>
                            <p>Khoản đặt cọc giúp giữ lịch ngay sau khi admin xác nhận.</p>
                        </div>
                        <div>
                            <span class="policy-panel__label">Chính sách hủy</span>
                            <p><?php echo esc_html($details['cancellation']); ?></p>
                        </div>
                    </div>
                    <?php if (! empty($house_rules)) : ?>
                        <ul class="detail-check-list">
                            <?php foreach ($house_rules as $rule) : ?>
                                <li><?php echo esc_html($rule); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>

                <!-- Location -->
                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">
                        <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="var(--clr-gold)" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/></svg>
                        Vị trí
                    </h2>
                    <?php if ($details['address']) : ?>
                        <p style="margin-bottom:var(--sp-4);"><?php echo esc_html($details['address']); ?></p>
                    <?php endif; ?>
                    <?php if (! empty($nearby)) : ?>
                        <div class="nearby-list">
                            <?php foreach ($nearby as $place) : ?>
                                <span><?php echo esc_html($place); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="property-map">
                        <div class="property-map__placeholder">
                            <svg width="40" height="40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0z"/></svg>
                            <span>Thêm Google Maps embed tại đây</span>
                        </div>
                    </div>
                </div>

            </div><!-- /property-content -->
        </div><!-- /property-layout -->
    </div><!-- /container -->
</div><!-- /property-page -->

<!-- ══════ FLOATING BOOK BAR ══════ -->
<button class="property-book-bar js-open-booking" aria-expanded="false" aria-controls="booking-modal">
    <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
    <span class="property-book-bar__divider"></span>
    <span class="property-book-bar__price"><?php echo esc_html(sbm_format_money($details['base_price'])); ?>/đêm</span>
    <span class="property-book-bar__divider"></span>
    Đặt phòng ngay
    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
</button>

<!-- ══════ BOOKING MODAL DRAWER ══════ -->
<div class="booking-modal-overlay js-booking-overlay" aria-hidden="true"></div>

<div class="booking-modal" id="booking-modal" role="dialog" aria-modal="true" aria-labelledby="booking-modal-title">
    <!-- Header -->
    <div class="booking-modal__head">
        <div>
            <p class="booking-modal__title" id="booking-modal-title">Đặt phòng — <?php the_title(); ?></p>
            <p class="booking-modal__price"><?php echo esc_html(sbm_format_money($details['base_price'])); ?> / đêm</p>
        </div>
        <button class="booking-modal__close js-close-booking" aria-label="Đóng">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <!-- Body with booking form shortcode -->
    <div class="booking-modal__body">
        <?php echo do_shortcode('[staybook_booking_form id="' . $pid . '"]'); ?>
    </div>
</div>

<?php endwhile; ?>
<?php get_footer(); ?>
