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
        $gallery_urls = array($primary);
    }
?>

<div class="page-banner">
    <img class="page-banner__bg" src="<?php echo esc_url($primary ?: 'https://picsum.photos/seed/room-' . $pid . '/1920/400'); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="eager">
    <div class="page-banner__overlay"></div>
    <div class="page-banner__content container">
        <h1 class="page-banner__title">Room Details</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <span class="breadcrumb__sep">|</span>
            <span class="breadcrumb__current">Room Details</span>
        </nav>
    </div>
</div>

<div class="property-page">
    <div class="container">
        <?php echo wp_kses_post(sbm_notice()); ?>

        <div class="property-layout property-layout--full">
            <div class="property-content">
                <?php if (! empty($gallery_urls)) : ?>
                    <div class="property-gallery" data-gallery data-reveal>
                        <div class="property-gallery__thumbs">
                            <?php foreach ($gallery_urls as $i => $url) : ?>
                                <button class="property-gallery__thumb<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" aria-label="Image <?php echo esc_attr($i + 1); ?>">
                                    <img src="<?php echo esc_url($url); ?>" alt="<?php echo esc_attr(get_the_title() . ' - ' . ($i + 1)); ?>" loading="<?php echo 0 === $i ? 'eager' : 'lazy'; ?>">
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <div class="property-gallery__main">
                            <img data-gallery-main src="<?php echo esc_url($gallery_urls[0]); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="eager" style="transition:opacity .25s ease,transform .25s ease;">
                            <span class="gallery-count">1 / <?php echo esc_html(count($gallery_urls)); ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="property-info-header" data-reveal>
                    <div>
                        <div class="property-badges" style="margin-bottom:var(--sp-3);">
                            <span class="property-badge">Recommended stay</span>
                            <span class="property-badge is-active"><?php echo esc_html($type_label); ?></span>
                        </div>
                        <?php if ($location || $details['address']) : ?>
                            <div class="property-address">
                                <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0z"/></svg>
                                <?php if ($location) echo esc_html($location); ?>
                                <?php if ($location && $details['address']) echo ' - '; ?>
                                <?php if ($details['address']) echo esc_html($details['address']); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="property-rating">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="#c9a96e"><path d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5z"/></svg>
                        <?php echo esc_html(number_format_i18n((float) $details['rating'], 1)); ?>
                        <span style="font-weight:400;color:var(--clr-muted);">(<?php echo esc_html(number_format_i18n((int) $details['review_count'])); ?> reviews)</span>
                    </div>
                </div>

                <div class="property-title-row" data-reveal>
                    <h1 class="property-title"><?php the_title(); ?></h1>
                    <div class="property-price"><?php echo esc_html(sbm_format_money($details['base_price'])); ?><span> / night</span></div>
                </div>

                <div class="property-facts" data-reveal>
                    <div class="property-fact"><?php echo esc_html($details['bedrooms']); ?> bedrooms</div>
                    <div class="property-fact"><?php echo esc_html($details['bathrooms']); ?> bathrooms</div>
                    <div class="property-fact"><?php echo esc_html($details['room_size']); ?></div>
                    <div class="property-fact"><?php echo esc_html($details['max_guests']); ?> guests</div>
                    <div class="property-fact"><?php echo esc_html($details['view_type']); ?></div>
                    <button class="btn btn--primary js-open-booking" style="margin-left:auto;" aria-expanded="false" aria-controls="booking-modal">Book Now</button>
                </div>

                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">Overview</h2>
                    <?php if ($details['highlight_text']) : ?>
                        <p style="font-size:1.05rem;color:var(--clr-text);margin-bottom:var(--sp-4);"><?php echo esc_html($details['highlight_text']); ?></p>
                    <?php endif; ?>
                    <div class="entry-content" style="font-size:.9375rem;">
                        <?php echo wp_kses_post(wpautop(get_post_field('post_content', $pid) ?: 'A comfortable stay with clear details, practical amenities, and a simple booking flow.')); ?>
                    </div>
                </div>

                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">Amenities</h2>
                    <div class="amenities-grid">
                        <?php
                        $list = !empty($amenities) ? $amenities : array('Air conditioning', 'Flat-screen TV', 'Fast Wi-Fi', 'Safe box', 'Bathtub', 'Sitting area');
                        foreach ($list as $item) : ?>
                            <div class="amenity-item"><?php echo royelle_amenity_icon($item); ?><?php echo esc_html($item); ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">Guest Experience</h2>
                    <div class="detail-highlight-grid">
                        <?php
                        $experience_list = ! empty($experiences) ? $experiences : array(
                            'Special room setup is available when requested in advance.',
                            'Local trip ideas can be shared based on your travel style.',
                            'Breakfast, pickup, and extra services can be arranged on request.',
                        );
                        foreach ($experience_list as $item) : ?>
                            <div class="detail-highlight-card"><span class="detail-highlight-card__icon">✓</span><p><?php echo esc_html($item); ?></p></div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">Booking Rules</h2>
                    <div class="rules-grid">
                        <div class="rules-col">
                            <p class="rules-col__title">Check-in</p>
                            <ul class="rules-list">
                                <li>Check-in from <?php echo esc_html($details['check_in_time']); ?></li>
                                <li>Please bring a valid ID or passport.</li>
                                <li>Tell us in advance if you arrive after 22:00.</li>
                            </ul>
                        </div>
                        <div class="rules-col">
                            <p class="rules-col__title">Check-out</p>
                            <ul class="rules-list">
                                <li>Check-out before <?php echo esc_html($details['check_out_time']); ?></li>
                                <li>Please return room items to their original place.</li>
                                <li>Extra charges may be deducted from the deposit.</li>
                            </ul>
                        </div>
                    </div>
                    <div class="policy-panel">
                        <div>
                            <span class="policy-panel__label">Deposit</span>
                            <strong><?php echo esc_html((int) $details['deposit_percent']); ?>% of total booking</strong>
                            <p>The deposit helps us hold your dates after confirmation.</p>
                        </div>
                        <div>
                            <span class="policy-panel__label">Cancellation</span>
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

                <div class="detail-section" data-reveal>
                    <h2 class="detail-section__title">Location</h2>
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
                            <span>Google Maps embed can be added here</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<button class="property-book-bar js-open-booking" aria-expanded="false" aria-controls="booking-modal">
    <span class="property-book-bar__price"><?php echo esc_html(sbm_format_money($details['base_price'])); ?>/night</span>
    <span class="property-book-bar__divider"></span>
    Book Now
</button>

<div class="booking-modal-overlay js-booking-overlay" aria-hidden="true"></div>
<div class="booking-modal" id="booking-modal" role="dialog" aria-modal="true" aria-labelledby="booking-modal-title">
    <div class="booking-modal__head">
        <div>
            <p class="booking-modal__title" id="booking-modal-title">Book <?php the_title(); ?></p>
            <p class="booking-modal__price"><?php echo esc_html(sbm_format_money($details['base_price'])); ?> / night</p>
        </div>
        <button class="booking-modal__close js-close-booking" aria-label="Close">
            <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
    </div>
    <div class="booking-modal__body">
        <?php echo do_shortcode('[staybook_booking_form id="' . $pid . '"]'); ?>
    </div>
</div>

<?php endwhile; ?>
<?php get_footer(); ?>
