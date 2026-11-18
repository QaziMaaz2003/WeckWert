<?php
/** Fallback template (used for anything without a more specific template). */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<section class="wk-pagehero wk-pagehero--plain" data-el="container">
    <div class="wk-container wk-pagehero__inner">
        <h1 class="wk-pagehero__title"><?php echo is_home() ? esc_html(get_bloginfo('name')) : esc_html(get_the_archive_title()); ?></h1>
    </div>
</section>
<div class="wk-content wk-section wk-section--light wk-pad--lg">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <article <?php post_class(); ?>>
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <?php the_excerpt(); ?>
        </article>
    <?php endwhile; else : ?>
        <p>Nothing found.</p>
    <?php endif; ?>
</div>
<?php
get_footer();
