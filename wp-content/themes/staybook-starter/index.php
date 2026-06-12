<?php
if (! defined('ABSPATH')) {
    exit;
}

get_header();
?>
<main class="site-shell">
    <section class="page-panel">
        <span class="eyebrow">Blog</span>
        <h1 class="page-title"><?php bloginfo('name'); ?></h1>
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article <?php post_class('band-card'); ?>>
                    <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <div><?php the_excerpt(); ?></div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <p>Chua co noi dung.</p>
        <?php endif; ?>
    </section>
</main>
<?php
get_footer();

