<?php
if (!defined('ABSPATH')) {
    exit;
}
$logo_dark = get_template_directory_uri() . '/assets/img/logo-dark.png';
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="wk-skip" href="#main">Skip to content</a>

<div class="wk-topbar" data-el="container">
    <div class="wk-container wk-topbar__inner">
        <ul class="wk-topbar__list">
            <li><?php echo wk_icon('map-pin', 15); // phpcs:ignore ?><a href="<?php echo esc_url(wk_get('maps_url')); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(wk_get('city')); ?></a></li>
            <li><?php echo wk_icon('phone', 15); // phpcs:ignore ?><a href="<?php echo esc_attr(wk_phone_href()); ?>"><?php echo esc_html(wk_get('phone')); ?></a></li>
        </ul>
        <p class="wk-topbar__note"><?php echo esc_html(wk_get('topbar_note')); ?></p>
    </div>
</div>

<header class="wk-header" data-el="header">
    <div class="wk-container wk-header__inner">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="wk-header__logo" aria-label="<?php echo esc_attr(wk_get('brand_name') . ' — home'); ?>">
            <img src="<?php echo esc_url($logo_dark); ?>" alt="<?php echo esc_attr(wk_get('legal_name')); ?>" width="196" height="52">
        </a>

        <nav class="wk-nav" aria-label="Primary">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'items_wrap'     => '<ul class="wk-nav__list">%3$s</ul>',
                'walker'         => new WK_Walker_Desktop(),
                'fallback_cb'    => function () { wk_menu_fallback(false); },
            ));
            ?>
        </nav>

        <a class="wk-btn wk-btn--green wk-header__cta" href="<?php echo esc_url(wk_url(wk_get('header_cta_url'))); ?>"><span><?php echo esc_html(wk_get('header_cta_label')); ?></span><?php echo wk_icon('arrow-right', 17, 'wk-btn__icon'); // phpcs:ignore ?></a>

        <button type="button" class="wk-burger" aria-label="Open menu" aria-expanded="false" aria-controls="wk-mobile-menu">
            <span class="wk-burger__open"><?php echo wk_icon('menu', 24); // phpcs:ignore ?></span>
            <span class="wk-burger__close"><?php echo wk_icon('x', 24); // phpcs:ignore ?></span>
        </button>
    </div>

    <div id="wk-mobile-menu" class="wk-mobile" hidden>
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container'      => false,
            'items_wrap'     => '<ul class="wk-mobile__list">%3$s</ul>',
            'walker'         => new WK_Walker_Mobile(),
            'fallback_cb'    => function () { wk_menu_fallback(true); },
        ));
        ?>
        <div class="wk-mobile__foot">
            <a class="wk-btn wk-btn--green wk-btn--block" href="<?php echo esc_url(wk_url(wk_get('header_cta_url'))); ?>"><span><?php echo esc_html(wk_get('header_cta_label')); ?></span><?php echo wk_icon('arrow-right', 17, 'wk-btn__icon'); // phpcs:ignore ?></a>
            <a class="wk-btn wk-btn--line wk-btn--block" href="<?php echo esc_attr(wk_phone_href()); ?>"><?php echo wk_icon('phone', 17); // phpcs:ignore ?><span><?php echo esc_html(wk_get('phone')); ?></span></a>
        </div>
    </div>
</header>

<main id="main" class="wk-main">
