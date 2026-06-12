<?php
if (! defined('ABSPATH')) { exit; }
get_header();
?>

<!-- Page Banner -->
<div class="page-banner">
    <img class="page-banner__bg" src="https://picsum.photos/seed/hotel-interior/1920/400" alt="" loading="eager">
    <div class="page-banner__overlay"></div>
    <div class="page-banner__content container">
        <h1 class="page-banner__title"><?php the_title(); ?></h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
            <span class="breadcrumb__sep">|</span>
            <span class="breadcrumb__current"><?php the_title(); ?></span>
        </nav>
    </div>
</div>

<!-- Page Content -->
<div class="page-content-wrap">
    <div class="container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

            <?php if (is_page('dat-phong') || is_page('booking')) : ?>
                <!-- Booking page — render booking shortcode full width -->
                <div data-reveal>
                    <?php echo do_shortcode('[staybook_booking_form]'); ?>
                </div>

            <?php elseif (is_page('booking-cua-toi') || is_page('my-bookings')) : ?>
                <!-- My bookings page -->
                <div data-reveal>
                    <?php echo do_shortcode('[staybook_my_bookings]'); ?>
                </div>

            <?php elseif (is_page(array('gallery', 'nha-hang', 'blog', 'gioi-thieu', 'lien-he'))) : ?>
                <!-- Static marketing pages -->
                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

            <?php else : ?>
                <!-- Generic page -->
                <article class="page-content-card" data-reveal>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </article>

            <?php endif; ?>

        <?php endwhile; endif; ?>
    </div>
</div>

<?php get_footer(); ?>
