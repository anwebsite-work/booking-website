<?php
if (! defined('ABSPATH')) { exit; }
get_header();
$featured = royelle_home_properties(6);
?>

<section class="hero-section" aria-label="Hero">
    <div class="hero-media">
        <?php $hero_img = get_option('royelle_hero_image', ''); ?>
        <img class="hero-bg" src="<?php echo esc_url($hero_img ?: 'https://picsum.photos/seed/royelle-hero/1920/900'); ?>" alt="Hotel room" loading="eager" fetchpriority="high">
        <div class="hero-section__overlay"></div>
    </div>

    <div class="hero-section__content">
        <span class="hero-section__label">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5z"/></svg>
            Simple hotel booking
        </span>
        <h1 class="hero-section__title">Find a stay that<br><em>feels right</em></h1>
        <p class="hero-section__sub">Browse rooms, compare details, and send a booking request in a few easy steps.</p>
        <div class="hero-section__ctas">
            <a class="btn btn--gold btn--lg" href="<?php echo esc_url(sbm_get_booking_page_url()); ?>">
                <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/></svg>
                Book Now
            </a>
            <a class="btn btn--outline btn--lg" href="<?php echo esc_url(get_post_type_archive_link('sbm_property') ?: home_url('/phong')); ?>">View Rooms</a>
        </div>
    </div>
</section>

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
                    <label class="hero-search__label">Guests</label>
                    <input class="hero-search__input" type="number" id="hs-guests" name="guests" value="2" min="1" max="20">
                </div>
                <div class="hero-search__field">
                    <label class="hero-search__label">Room Type</label>
                    <select class="hero-search__input" id="hs-type" name="property_type">
                        <option value="">All types</option>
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
                    Search
                </button>
            </div>
        </div>
    </div>
</div>

<section class="features-section section">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="section-label">Why StayBook</span>
            <h2>Everything guests need to decide quickly</h2>
            <p>Clear room details, useful filters, simple booking forms, and a friendly layout for repeat use.</p>
        </div>
        <div class="features-grid" data-reveal-group>
            <?php
            $features = array(
                array('title' => 'Clear room details', 'text' => 'See price, capacity, room size, amenities, rules, and nearby places before booking.'),
                array('title' => 'Easy booking flow', 'text' => 'Guests can choose dates, add contact details, and send a request in minutes.'),
                array('title' => 'Helpful support', 'text' => 'The team can confirm requests, update payment status, and manage blocked dates.'),
            );
            foreach ($features as $feature) : ?>
                <div class="feature-card" data-reveal>
                    <div class="feature-card__icon">✓</div>
                    <h4 class="feature-card__title"><?php echo esc_html($feature['title']); ?></h4>
                    <p><?php echo esc_html($feature['text']); ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if (! empty($featured)) : ?>
<section class="section" style="background:var(--clr-cream);">
    <div class="container">
        <div class="section-head" data-reveal>
            <span class="section-label">Featured Rooms</span>
            <h2>Popular choices for your next stay</h2>
            <p>Compare our highlighted rooms and open each detail page for more information.</p>
        </div>
        <div class="sbm-property-grid" data-reveal-group>
            <?php foreach ($featured as $property) :
                $pid     = $property->ID;
                $details = sbm_get_property_details($pid);
                $img     = sbm_get_property_image_url($pid, 'large');
                $terms   = get_the_terms($pid, 'sbm_location');
                $loc     = (!empty($terms) && !is_wp_error($terms)) ? $terms[0]->name : 'Great location';
                $type    = sbm_label($details['property_type'], sbm_get_property_types(), $details['property_type']);
            ?>
            <article class="sbm-property-card" data-reveal>
                <a class="sbm-property-media" href="<?php echo esc_url(get_permalink($pid)); ?>">
                    <img src="<?php echo esc_url($img ?: 'https://picsum.photos/seed/room-' . $pid . '/800/500'); ?>" alt="<?php echo esc_attr(get_the_title($pid)); ?>" loading="lazy">
                    <span class="sbm-badge"><?php echo esc_html($type); ?></span>
                </a>
                <div class="sbm-property-body">
                    <div class="sbm-property-meta">
                        <span><?php echo esc_html($loc); ?></span>
                        <span><?php echo esc_html($details['bedrooms']); ?> bedrooms</span>
                        <span><?php echo esc_html($details['max_guests']); ?> guests</span>
                    </div>
                    <h3><a href="<?php echo esc_url(get_permalink($pid)); ?>"><?php echo esc_html(get_the_title($pid)); ?></a></h3>
                    <p><?php echo esc_html($details['highlight_text'] ?: wp_trim_words(get_post_field('post_content', $pid), 16)); ?></p>
                    <div class="sbm-property-footer">
                        <div><strong><?php echo esc_html(sbm_format_money($details['base_price'])); ?></strong><span> / night</span></div>
                        <a class="sbm-link-button" href="<?php echo esc_url(get_permalink($pid)); ?>">View Details</a>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="about-section section">
    <div class="container">
        <div class="about-grid">
            <div class="about-image-wrap" data-reveal="left">
                <img src="<?php echo esc_url(get_option('royelle_about_image', '') ?: 'https://picsum.photos/seed/hotel-lobby/800/600'); ?>" alt="Hotel lobby" loading="lazy">
                <div class="about-badge"><strong>15+</strong><span>Years of service</span></div>
            </div>
            <div class="about-content" data-reveal="right">
                <span class="section-label">About Us</span>
                <h2>Comfort, clarity, and easy planning</h2>
                <p>We help guests choose the right stay with clear information and a booking process that feels simple from the first click.</p>
                <div style="margin-top:var(--sp-8);">
                    <a class="btn btn--primary" href="<?php echo esc_url(home_url('/gioi-thieu')); ?>">Learn More</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container">
        <div class="stats-grid" data-reveal-group>
            <div class="stat-item" data-reveal><div class="stat-number" data-count="500" data-suffix="+">0+</div><div class="stat-label">Rooms listed</div></div>
            <div class="stat-item" data-reveal><div class="stat-number" data-count="10000" data-suffix="+">0+</div><div class="stat-label">Happy guests</div></div>
            <div class="stat-item" data-reveal><div class="stat-number" data-count="15" data-suffix="+">0+</div><div class="stat-label">Years of experience</div></div>
            <div class="stat-item" data-reveal><div class="stat-number" data-count="4.9" data-suffix="/5" data-decimals="1">0/5</div><div class="stat-label">Average rating</div></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container" style="position:relative;z-index:1;">
        <div data-reveal>
            <span class="section-label" style="justify-content:center;">Ready to book?</span>
            <h2 class="cta-section__title">Your next stay is only<br>one request away</h2>
            <p>Choose a room, pick your dates, and send your booking request online.</p>
            <a class="btn btn--gold btn--lg" href="<?php echo esc_url(sbm_get_booking_page_url()); ?>">Book Now</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
