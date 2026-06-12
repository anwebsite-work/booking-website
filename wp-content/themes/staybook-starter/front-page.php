<?php
if (! defined('ABSPATH')) { exit; }
get_header();
$featured = royelle_home_properties(6);
?>

<!-- ═══════ HERO ═══════ -->
<section class="hero-section" aria-label="Hero">

    <!-- Background media — overflow:hidden clips the parallax image -->
    <div class="hero-media">
        <?php $hero_img = get_option('royelle_hero_image', ''); ?>
        <img class="hero-bg"
             src="<?php echo esc_url($hero_img ?: 'https://picsum.photos/seed/royelle-hero/1920/900'); ?>"
             alt="Hero"
             loading="eager"
             fetchpriority="high">
        <div class="hero-section__overlay"></div>
    </div>

    <div class="hero-section__content">
        <span class="hero-section__label">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5z"/></svg>
            Khách sạn đẳng cấp 5 sao
        </span>

        <h1 class="hero-section__title">
            Khám phá <em>kỳ nghỉ</em><br>trong mơ của bạn
        </h1>

        <p class="hero-section__sub">
            Trải nghiệm dịch vụ sang trọng, phòng ốc tinh tế và ẩm thực đỉnh cao —<br>
            tất cả trong một không gian được thiết kế dành riêng cho bạn.
        </p>

        <div class="hero-section__ctas">
            <a class="btn btn--gold btn--lg" href="<?php echo esc_url(sbm_get_booking_page_url()); ?>">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                Đặt phòng ngay
            </a>
            <a class="btn btn--outline btn--lg" href="<?php echo esc_url(get_post_type_archive_link('sbm_property') ?: home_url('/phong')); ?>">
                Khám phá phòng
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </div><!-- /.hero-section__content -->

</section><!-- /.hero-section -->

<!-- Search bar — overlaps hero bottom via negative margin -->
<div class="hero-search-wrap">
    <div class="container">
        <div class="hero-search">
            <div class="hero-search__card">
                <?php $archive_url = esc_js(get_post_type_archive_link('sbm_property') ?: home_url('/phong')); ?>
                <div class="hero-search__field">
                    <label class="hero-search__label">Check-in</label>
                    <input class="hero-search__input" type="date" id="hs-checkin" name="check_in">
                </div>
                <div class="hero-search__field">
                    <label class="hero-search__label">Check-out</label>
                    <input class="hero-search__input" type="date" id="hs-checkout" name="check_out">
                </div>
                <div class="hero-search__field">
                    <label class="hero-search__label">Số khách</label>
                    <input class="hero-search__input" type="number" id="hs-guests" name="guests" value="2" min="1" max="20">
                </div>
                <div class="hero-search__field">
                    <label class="hero-search__label">Loại phòng</label>
                    <select class="hero-search__input" id="hs-type" name="property_type">
                        <option value="">Tất cả</option>
                        <?php foreach (sbm_get_property_types() as $v => $l) : ?>
                            <option value="<?php echo esc_attr($v); ?>"><?php echo esc_html($l); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="hero-search__btn" type="button" onclick="
                    var u='<?php echo $archive_url; ?>';
                    var p=new URLSearchParams({
                        check_in:document.getElementById('hs-checkin').value,
                        check_out:document.getElementById('hs-checkout').value,
                        guests:document.getElementById('hs-guests').value,
                        property_type:document.getElementById('hs-type').value
                    });
                    location.href=u+'?'+p.toString();">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607z"/></svg>
                    Tìm phòng
                </button>
            </div>
        </div>
    </div>
</div><!-- /.hero-search-wrap -->

<!-- ═══════ FEATURES ═══════ -->
<section class="features-section section">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="section-label">Tại sao chọn chúng tôi</span>
            <h2>Trải nghiệm đẳng cấp mỗi khoảnh khắc</h2>
            <p>Từ phòng nghỉ sang trọng đến ẩm thực tinh tế, chúng tôi mang đến mọi thứ bạn cần cho kỳ nghỉ hoàn hảo.</p>
        </div>

        <div class="features-grid" data-reveal-group>
            <div class="feature-card" data-reveal>
                <div class="feature-card__icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                </div>
                <h4 class="feature-card__title">Phòng & Suite cao cấp</h4>
                <p>Mỗi phòng được thiết kế tỉ mỉ với nội thất sang trọng, đảm bảo sự thoải mái và riêng tư tuyệt đối.</p>
            </div>

            <div class="feature-card" data-reveal>
                <div class="feature-card__icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5M3 15c0 1.35.8 2.5 1.975 2.925L12 21l7.025-3.075A3 3 0 0 0 21 15v-3a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v3z"/></svg>
                </div>
                <h4 class="feature-card__title">Ẩm thực đỉnh cao</h4>
                <p>Thưởng thức menu đa dạng từ đầu bếp tài năng, kết hợp hương vị Á — Âu trong không gian nhà hàng đẹp mắt.</p>
            </div>

            <div class="feature-card" data-reveal>
                <div class="feature-card__icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                </div>
                <h4 class="feature-card__title">An toàn & Bảo mật</h4>
                <p>Hệ thống bảo mật 24/7, nhân viên chuyên nghiệp luôn sẵn sàng đảm bảo sự an toàn cho mọi vị khách.</p>
            </div>

            <div class="feature-card" data-reveal>
                <div class="feature-card__icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.59 14.37a6 6 0 0 1-5.84 7.38v-4.8m5.84-2.58a14.98 14.98 0 0 0 6.16-12.12A14.98 14.98 0 0 0 9.631 8.41m5.96 5.96a14.926 14.926 0 0 1-5.841 2.58m-.119-8.54a6 6 0 0 0-7.381 5.84h4.8m2.581-5.84a14.927 14.927 0 0 0-2.58 5.84m2.699 2.7c-.103.021-.207.041-.311.06a15.09 15.09 0 0 1-2.448-2.448 14.9 14.9 0 0 1 .06-.312m-2.24 2.39a4.493 4.493 0 0 0-1.757 4.306 4.493 4.493 0 0 0 4.306-1.758M16.5 9a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/></svg>
                </div>
                <h4 class="feature-card__title">Spa & Wellness</h4>
                <p>Không gian spa đẳng cấp với liệu trình thư giãn chuyên sâu giúp bạn tái tạo năng lượng hoàn toàn.</p>
            </div>

            <div class="feature-card" data-reveal>
                <div class="feature-card__icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6.115 5.19l.319 1.913A6 6 0 0 0 8.11 10.36L9.75 12l-.387.775c-.217.433-.132.956.21 1.298l1.348 1.348c.21.21.329.497.329.795v1.089c0 .426.24.815.622 1.006l.153.076c.433.217.956.132 1.298-.21l.723-.723a8.7 8.7 0 0 0 2.288-4.042 1.087 1.087 0 0 0-.358-1.099l-1.33-1.108c-.251-.21-.582-.299-.905-.245l-1.17.195a1.125 1.125 0 0 1-.98-.314l-.295-.295a1.125 1.125 0 0 1 0-1.591l.13-.132a1.125 1.125 0 0 1 1.3-.21l.603.302a.809.809 0 0 0 1.086-1.086L14.25 7.5l1.258-.943c.065-.049.116-.1.158-.153 1.054-1.185.929-2.998-.28-4.02z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6.115 5.19A9 9 0 1 0 17.18 18.854M6.115 5.19A8.965 8.965 0 0 1 12 3c1.929 0 3.72.607 5.18 1.635"/></svg>
                </div>
                <h4 class="feature-card__title">Đặt phòng online</h4>
                <p>Quy trình đặt phòng đơn giản, nhanh chóng ngay trên website — xác nhận tức thì qua email.</p>
            </div>

            <div class="feature-card" data-reveal>
                <div class="feature-card__icon">
                    <svg width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 9.75a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0zm0 0h-.375m-13.5 3.01c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.184-4.183a1.14 1.14 0 0 1 .778-.332 48.294 48.294 0 0 0 5.83-.498c1.585-.233 2.708-1.626 2.708-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/></svg>
                </div>
                <h4 class="feature-card__title">Hỗ trợ 24/7</h4>
                <p>Đội ngũ concierge tận tâm sẵn sàng phục vụ bạn bất cứ lúc nào, bất kỳ ngày nào trong năm.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════ FEATURED ROOMS ═══════ -->
<?php if (! empty($featured)) : ?>
<section class="section" style="background:var(--clr-cream);">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="section-label">Phòng nổi bật</span>
            <h2>Lựa chọn hoàn hảo cho kỳ nghỉ</h2>
            <p>Từ phòng standard tiện nghi đến suite sang trọng, chúng tôi có đủ mọi lựa chọn phù hợp với nhu cầu của bạn.</p>
        </div>

        <div class="sbm-property-grid" data-reveal-group>
            <?php foreach ($featured as $property) :
                $pid     = $property->ID;
                $details = sbm_get_property_details($pid);
                $img     = sbm_get_property_image_url($pid, 'large');
                $terms   = get_the_terms($pid, 'sbm_location');
                $loc     = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Vị trí đẹp';
                $type    = sbm_label($details['property_type'], sbm_get_property_types(), $details['property_type']);
            ?>
            <article class="sbm-property-card" data-reveal>
                <a class="sbm-property-media" href="<?php echo esc_url(get_permalink($pid)); ?>">
                    <img src="<?php echo esc_url($img ?: 'https://picsum.photos/seed/room-' . $pid . '/800/500'); ?>"
                         alt="<?php echo esc_attr(get_the_title($pid)); ?>" loading="lazy">
                    <span class="sbm-badge"><?php echo esc_html($type); ?></span>
                </a>
                <div class="sbm-property-body">
                    <div class="sbm-property-meta">
                        <span>
                            <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0z"/></svg>
                            <?php echo esc_html($loc); ?>
                        </span>
                        <span><?php echo esc_html($details['bedrooms']); ?> PN</span>
                        <span><?php echo esc_html($details['max_guests']); ?> khách</span>
                    </div>
                    <h3><a href="<?php echo esc_url(get_permalink($pid)); ?>"><?php echo esc_html(get_the_title($pid)); ?></a></h3>
                    <p><?php echo esc_html($details['highlight_text'] ?: wp_trim_words(get_post_field('post_content', $pid), 16)); ?></p>
                    <div class="sbm-property-footer">
                        <div>
                            <strong><?php echo esc_html(sbm_format_money($details['base_price'])); ?></strong>
                            <span> / đêm</span>
                        </div>
                        <a class="sbm-link-button" href="<?php echo esc_url(get_permalink($pid)); ?>">Xem chi tiết</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <div style="text-align:center;margin-top:var(--sp-10);" data-reveal>
            <a class="btn btn--outline-dark" href="<?php echo esc_url(get_post_type_archive_link('sbm_property') ?: home_url('/phong')); ?>">
                Xem tất cả phòng
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ═══════ ABOUT / SPLIT ═══════ -->
<section class="about-section section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image-wrap" data-reveal="left">
                <?php $about_img = get_option('royelle_about_image', ''); ?>
                <img src="<?php echo esc_url($about_img ?: 'https://picsum.photos/seed/hotel-lobby/800/600'); ?>"
                     alt="Về chúng tôi" loading="lazy">
                <div class="about-badge">
                    <strong>15+</strong>
                    <span>Năm kinh nghiệm</span>
                </div>
            </div>

            <div class="about-content" data-reveal="right">
                <span class="section-label">Về chúng tôi</span>
                <h2>Nơi sang trọng gặp gỡ sự ấm áp</h2>
                <p>Chúng tôi tin rằng mỗi kỳ nghỉ là một câu chuyện đặc biệt. Với hơn 15 năm kinh nghiệm, chúng tôi đã tạo ra những trải nghiệm không thể quên cho hàng nghìn vị khách quý.</p>

                <div class="about-features">
                    <div class="about-feature">
                        <div class="about-feature__icon">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5z"/></svg>
                        </div>
                        <div>
                            <p class="about-feature__title">Dịch vụ 5 sao được công nhận</p>
                            <p>Đạt chứng nhận quốc tế về chất lượng dịch vụ khách sạn từ năm 2012.</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature__icon">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253M3 12a8.954 8.954 0 0 0 .282 2.253"/></svg>
                        </div>
                        <div>
                            <p class="about-feature__title">Vị trí trung tâm thuận tiện</p>
                            <p>Tọa lạc ngay trung tâm thành phố, gần các điểm tham quan và trung tâm thương mại.</p>
                        </div>
                    </div>
                    <div class="about-feature">
                        <div class="about-feature__icon">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0z"/></svg>
                        </div>
                        <div>
                            <p class="about-feature__title">Đội ngũ chuyên nghiệp</p>
                            <p>Hơn 200 nhân viên được đào tạo bài bản, sẵn sàng phục vụ với nụ cười thân thiện.</p>
                        </div>
                    </div>
                </div>

                <div style="margin-top:var(--sp-8);">
                    <a class="btn btn--primary" href="<?php echo esc_url(home_url('/gioi-thieu')); ?>">
                        Tìm hiểu thêm
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════ STATS ═══════ -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid" data-reveal-group>
            <div class="stat-item" data-reveal>
                <div class="stat-number" data-count="500" data-suffix="+">0+</div>
                <div class="stat-label">Phòng cao cấp</div>
            </div>
            <div class="stat-item" data-reveal>
                <div class="stat-number" data-count="10000" data-suffix="+">0+</div>
                <div class="stat-label">Khách hài lòng</div>
            </div>
            <div class="stat-item" data-reveal>
                <div class="stat-number" data-count="15" data-suffix="+">0+</div>
                <div class="stat-label">Năm kinh nghiệm</div>
            </div>
            <div class="stat-item" data-reveal>
                <div class="stat-number" data-count="4.9" data-suffix="★" data-decimals="1">0★</div>
                <div class="stat-label">Đánh giá trung bình</div>
            </div>
        </div>
    </div>
</section>

<!-- ═══════ TESTIMONIALS ═══════ -->
<section class="testimonials-section section">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="section-label">Đánh giá từ khách hàng</span>
            <h2>Điều khách nói về chúng tôi</h2>
            <p>Hàng nghìn vị khách đã tin tưởng lựa chọn chúng tôi cho những kỳ nghỉ đáng nhớ nhất.</p>
        </div>

        <div class="testimonials-wrapper" data-reveal>
            <div class="testimonials-track">
                <div class="testimonial-card">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"Phòng ốc cực kỳ sang trọng, nhân viên phục vụ tận tình và chu đáo. Đây chắc chắn sẽ là lựa chọn của tôi mỗi khi đến thành phố này. Mọi thứ đều vượt quá kỳ vọng!"</p>
                    <div class="testimonial-author">
                        <div class="testimonial-author__avatar">N</div>
                        <div>
                            <p class="testimonial-author__name">Nguyễn Thị Mai</p>
                            <p class="testimonial-author__sub">Hà Nội · Tháng 3, 2025</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"Trải nghiệm không thể tuyệt vời hơn. Bữa sáng tại nhà hàng thật tuyệt, view từ phòng Deluxe Suite nhìn ra thành phố rực rỡ về đêm. Chắc chắn sẽ quay lại!"</p>
                    <div class="testimonial-author">
                        <div class="testimonial-author__avatar">T</div>
                        <div>
                            <p class="testimonial-author__name">Trần Minh Tuấn</p>
                            <p class="testimonial-author__sub">TP. HCM · Tháng 2, 2025</p>
                        </div>
                    </div>
                </div>

                <div class="testimonial-card">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"Kỳ nghỉ trăng mật tuyệt vời nhất chúng tôi từng có. Đội ngũ nhân viên đã chuẩn bị surprise rất lãng mạn cho phòng. Cảm ơn rất nhiều, chúng tôi sẽ nhớ mãi!"</p>
                    <div class="testimonial-author">
                        <div class="testimonial-author__avatar">L</div>
                        <div>
                            <p class="testimonial-author__name">Lê Thanh Hương</p>
                            <p class="testimonial-author__sub">Đà Nẵng · Tháng 1, 2025</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="testimonials-controls">
                <button class="testi-prev" aria-label="Trước">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                </button>
                <div class="testimonials-dots">
                    <button class="testi-dot" aria-label="1"></button>
                    <button class="testi-dot" aria-label="2"></button>
                    <button class="testi-dot" aria-label="3"></button>
                </div>
                <button class="testi-next" aria-label="Tiếp">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>

<!-- ═══════ CTA BANNER ═══════ -->
<section class="cta-section">
    <div class="container" style="position:relative;z-index:1;">
        <div data-reveal>
            <span class="section-label" style="justify-content:center;">Đặt phòng ngay hôm nay</span>
            <h2 class="cta-section__title">Kỳ nghỉ hoàn hảo chỉ còn<br>một cú nhấp chuột</h2>
            <p>Đặt phòng trực tuyến dễ dàng, nhận xác nhận ngay lập tức và tận hưởng ưu đãi đặc biệt dành cho khách đặt trực tiếp.</p>
            <div style="display:flex;align-items:center;justify-content:center;gap:var(--sp-4);flex-wrap:wrap;">
                <a class="btn btn--gold btn--lg" href="<?php echo esc_url(sbm_get_booking_page_url()); ?>">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                    Đặt phòng ngay
                </a>
                <a class="btn btn--outline btn--lg" href="tel:<?php echo esc_attr(get_option('royelle_phone', '1000000000')); ?>">
                    <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.338c0-.314.049-.616.14-.9.355-1.077 1.382-1.838 2.61-1.838.553 0 1.066.146 1.502.4l3.027 1.732a2.25 2.25 0 0 1 1.02 1.42l.48 2.157a.75.75 0 0 1-.22.686L8.94 11.37c.977 2.025 2.666 3.713 4.691 4.69l1.374-1.87a.75.75 0 0 1 .686-.22l2.157.48a2.25 2.25 0 0 1 1.42 1.02l1.732 3.027c.254.436.4.949.4 1.502 0 1.228-.761 2.255-1.838 2.61-.284.091-.586.14-.9.14C8.82 22.75 1.25 15.18 1.25 6.338z"/></svg>
                    Gọi cho chúng tôi
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
