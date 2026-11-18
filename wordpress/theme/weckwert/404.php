<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<section class="wk-404" data-el="container">
    <div class="wk-container wk-404__inner">
        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/img/mark-light.png'); ?>" alt="" class="wk-404__mark" width="120" height="114">
        <p class="wk-eyebrow wk-eyebrow--line">Error 404</p>
        <h1 class="wk-404__title">This page isn’t on the plans.</h1>
        <p class="wk-404__text">The page you’re looking for may have moved. Try one of these instead.</p>
        <div class="wk-404__actions">
            <a class="wk-btn wk-btn--gold" href="<?php echo esc_url(home_url('/')); ?>"><span>Back to home</span><?php echo wk_icon('arrow-right', 17, 'wk-btn__icon'); // phpcs:ignore ?></a>
            <a class="wk-btn wk-btn--ghost" href="<?php echo esc_url(wk_type_page_url('commercial')); ?>"><span>Commercial</span></a>
            <a class="wk-btn wk-btn--ghost" href="<?php echo esc_url(wk_type_page_url('residential')); ?>"><span>Residential</span></a>
        </div>
    </div>
</section>
<?php
get_footer();
