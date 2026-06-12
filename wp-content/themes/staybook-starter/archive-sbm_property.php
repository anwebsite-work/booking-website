<?php
if (! defined('ABSPATH')) { exit; }

$paged    = max(1, get_query_var('paged', 1));
$per_page = 9;

$loop = new WP_Query(array(
    'post_type'      => 'sbm_property',
    'post_status'    => 'publish',
    'posts_per_page' => $per_page,
    'paged'          => $paged,
    'orderby'        => 'date',
    'order'          => 'DESC',
));

get_header();
?>

<div class="page-banner">
    <img class="page-banner__bg" src="https://picsum.photos/seed/rooms-listing/1920/400" alt="" loading="eager">
    <div class="page-banner__overlay"></div>
    <div class="page-banner__content container">
        <h1 class="page-banner__title">Rooms &amp; Suites</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
            <span class="breadcrumb__sep">|</span>
            <span class="breadcrumb__current">Rooms &amp; Suites</span>
        </nav>
    </div>
</div>

<div class="archive-page">
    <div class="container">
        <?php if (! empty($_GET['royelle_seeded'])) : ?>
            <div class="sbm-alert sbm-alert-success" style="margin-bottom:var(--sp-6);">
                Created <?php echo (int) $_GET['royelle_seeded']; ?> demo rooms successfully.
            </div>
        <?php endif; ?>

        <div class="archive-search-wrap" data-reveal>
            <?php echo do_shortcode('[staybook_search]'); ?>
        </div>

        <?php if (current_user_can('manage_options') && ! get_option('royelle_demo_seeded')) : ?>
            <div class="royelle-admin-seed" data-reveal>
                <div>
                    <strong>Demo data</strong>
                    <p>Create 20 demo rooms to preview the full layout.</p>
                </div>
                <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                    <?php wp_nonce_field('royelle_seed_demo'); ?>
                    <input type="hidden" name="action" value="royelle_seed_demo">
                    <button type="submit" class="btn btn--primary">Create Demo Rooms</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if ($loop->have_posts()) : ?>
            <div class="sbm-property-grid" data-reveal-group>
                <?php while ($loop->have_posts()) : $loop->the_post();
                    $pid     = get_the_ID();
                    $details = sbm_get_property_details($pid);
                    $img     = sbm_get_property_image_url($pid, 'large');
                    $terms   = get_the_terms($pid, 'sbm_location');
                    $loc     = (! empty($terms) && ! is_wp_error($terms)) ? $terms[0]->name : 'Great location';
                    $type    = sbm_label($details['property_type'], sbm_get_property_types(), $details['property_type']);
                ?>
                    <article class="sbm-property-card" data-reveal>
                        <a class="sbm-property-media" href="<?php echo esc_url(get_permalink()); ?>">
                            <img src="<?php echo esc_url($img ?: 'https://picsum.photos/seed/room-' . $pid . '/800/500'); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                            <span class="sbm-badge"><?php echo esc_html($type); ?></span>
                        </a>
                        <div class="sbm-property-body">
                            <div class="sbm-property-meta">
                                <span><?php echo esc_html($loc); ?></span>
                                <span><?php echo esc_html($details['bedrooms']); ?> bedrooms</span>
                                <span><?php echo esc_html($details['max_guests']); ?> guests</span>
                            </div>
                            <h3><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h3>
                            <p><?php echo esc_html($details['highlight_text'] ?: wp_trim_words(get_the_content(), 16)); ?></p>
                            <div class="sbm-property-footer">
                                <div><strong><?php echo esc_html(sbm_format_money($details['base_price'])); ?></strong><span> / night</span></div>
                                <a class="sbm-link-button" href="<?php echo esc_url(get_permalink()); ?>">View Details</a>
                            </div>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            </div>

            <?php if ($loop->max_num_pages > 1) : ?>
                <nav class="royelle-pagination" aria-label="Pagination">
                    <?php
                    echo paginate_links(array(
                        'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                        'format'    => '?paged=%#%',
                        'current'   => $paged,
                        'total'     => $loop->max_num_pages,
                        'prev_text' => '&larr; Previous',
                        'next_text' => 'Next &rarr;',
                    ));
                    ?>
                </nav>
            <?php endif; ?>
        <?php else : ?>
            <div class="archive-empty" data-reveal>
                <div class="archive-empty__icon">Hotel</div>
                <h3>No rooms yet</h3>
                <p>No rooms have been published. Please check again later.</p>
                <?php if (current_user_can('manage_options')) : ?>
                    <p style="margin-top:var(--sp-4);">
                        <a class="btn btn--primary" href="<?php echo esc_url(admin_url('post-new.php?post_type=sbm_property')); ?>">Add New Room</a>
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php get_footer(); ?>
