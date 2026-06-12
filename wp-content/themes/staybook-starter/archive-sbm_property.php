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

<!-- Page Banner -->
<div class="page-banner">
    <img class="page-banner__bg" src="https://picsum.photos/seed/rooms-listing/1920/400" alt="" loading="eager">
    <div class="page-banner__overlay"></div>
    <div class="page-banner__content container">
        <h1 class="page-banner__title">Phòng &amp; Suite</h1>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Trang chủ</a>
            <span class="breadcrumb__sep">|</span>
            <span class="breadcrumb__current">Phòng &amp; Suite</span>
        </nav>
    </div>
</div>

<!-- Archive Content -->
<div class="archive-page">
    <div class="container">

        <?php if (! empty($_GET['royelle_seeded'])) : ?>
        <div class="sbm-alert sbm-alert-success" style="margin-bottom:var(--sp-6);">
            ✓ Đã tạo thành công <?php echo (int) $_GET['royelle_seeded']; ?> phòng demo!
        </div>
        <?php endif; ?>

        <!-- Search / Filter -->
        <div class="archive-search-wrap" data-reveal>
            <?php echo do_shortcode('[staybook_search]'); ?>
        </div>

        <?php if (current_user_can('manage_options') && ! get_option('royelle_demo_seeded')) : ?>
        <div class="royelle-admin-seed" data-reveal>
            <div>
                <strong>Dữ liệu demo</strong>
                <p>Tạo 20 phòng demo để xem giao diện đầy đủ.</p>
            </div>
            <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
                <?php wp_nonce_field('royelle_seed_demo'); ?>
                <input type="hidden" name="action" value="royelle_seed_demo">
                <button type="submit" class="btn btn--primary">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    Tạo 20 phòng demo
                </button>
            </form>
        </div>
        <?php endif; ?>

        <?php if ($loop->have_posts()) : ?>

        <!-- Listings grid -->
        <div class="sbm-property-grid" data-reveal-group>
            <?php while ($loop->have_posts()) : $loop->the_post();
                $pid     = get_the_ID();
                $details = sbm_get_property_details($pid);
                $img     = sbm_get_property_image_url($pid, 'large');
                $terms   = get_the_terms($pid, 'sbm_location');
                $loc     = (! empty($terms) && ! is_wp_error($terms)) ? $terms[0]->name : 'Vị trí đẹp';
                $type    = sbm_label($details['property_type'], sbm_get_property_types(), $details['property_type']);
            ?>
            <article class="sbm-property-card" data-reveal>
                <a class="sbm-property-media" href="<?php echo esc_url(get_permalink()); ?>">
                    <img src="<?php echo esc_url($img ?: 'https://picsum.photos/seed/room-' . $pid . '/800/500'); ?>"
                         alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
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
                    <h3><a href="<?php echo esc_url(get_permalink()); ?>"><?php the_title(); ?></a></h3>
                    <p><?php echo esc_html($details['highlight_text'] ?: wp_trim_words(get_the_content(), 16)); ?></p>
                    <div class="sbm-property-footer">
                        <div>
                            <strong><?php echo esc_html(sbm_format_money($details['base_price'])); ?></strong>
                            <span> / đêm</span>
                        </div>
                        <a class="sbm-link-button" href="<?php echo esc_url(get_permalink()); ?>">Xem chi tiết</a>
                    </div>
                </div>
            </article>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>

        <!-- Pagination -->
        <?php if ($loop->max_num_pages > 1) : ?>
        <nav class="royelle-pagination" aria-label="Phân trang">
            <?php
            echo paginate_links(array(
                'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
                'format'    => '?paged=%#%',
                'current'   => $paged,
                'total'     => $loop->max_num_pages,
                'prev_text' => '&larr; Trước',
                'next_text' => 'Tiếp &rarr;',
            ));
            ?>
        </nav>
        <?php endif; ?>

        <?php else : ?>

        <div class="archive-empty" data-reveal>
            <div class="archive-empty__icon">🏨</div>
            <h3>Chưa có phòng nào</h3>
            <p>Hiện chưa có phòng nào được đăng. Vui lòng quay lại sau.</p>
            <?php if (current_user_can('manage_options')) : ?>
            <p style="margin-top:var(--sp-4);">
                <a class="btn btn--primary" href="<?php echo esc_url(admin_url('post-new.php?post_type=sbm_property')); ?>">Thêm phòng mới</a>
            </p>
            <?php endif; ?>
        </div>

        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>
