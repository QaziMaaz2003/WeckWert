<?php
if (!defined('ABSPATH')) {
    exit;
}
$logo_light = get_template_directory_uri() . '/assets/img/logo-light.png';
$hide_cta   = is_404() || (is_singular('page') && get_post_meta(get_queried_object_id(), 'wk_hide_cta', true) === '1');
$list = function ($type) {
    $out = '';
    foreach (wk_get_projects(array('type' => $type)) as $p) {
        $out .= '<li><a href="' . esc_url(get_permalink($p)) . '">' . esc_html(wk_short_title($p->ID)) . '</a></li>';
    }
    return $out;
};
?>
</main>

<?php if (!$hide_cta) { wk_render_cta_band(); } ?>

<footer class="wk-footer" data-el="footer">
    <div class="wk-container">
        <div class="wk-footer__grid">
            <div class="wk-footer__brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(wk_get('brand_name') . ' — home'); ?>">
                    <img src="<?php echo esc_url($logo_light); ?>" alt="<?php echo esc_attr(wk_get('legal_name')); ?>" width="240" height="64" loading="lazy">
                </a>
                <p><?php echo esc_html(wk_get('footer_blurb')); ?></p>
            </div>

            <div>
                <h2 class="wk-footer__title">Headquarters</h2>
                <address class="wk-footer__address"><span><?php echo esc_html(wk_get('address1')); ?></span><span><?php echo esc_html(wk_get('address2')); ?></span></address>
                <ul class="wk-footer__links wk-footer__links--icons">
                    <li><?php echo wk_icon('phone', 15); // phpcs:ignore ?><a href="<?php echo esc_attr(wk_phone_href()); ?>"><?php echo esc_html(wk_get('phone')); ?></a></li>
                    <li><?php echo wk_icon('mail', 15); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr(wk_get('email')); ?>"><?php echo esc_html(wk_get('email')); ?></a></li>
                    <li><?php echo wk_icon('map', 15); // phpcs:ignore ?><a href="<?php echo esc_url(wk_get('maps_url')); ?>" target="_blank" rel="noopener noreferrer">Get directions</a></li>
                </ul>
            </div>

            <div>
                <h2 class="wk-footer__title"><a href="<?php echo esc_url(wk_type_page_url('commercial')); ?>">Commercial</a></h2>
                <ul class="wk-footer__links wk-footer__links--2col"><?php echo $list('commercial'); // phpcs:ignore ?></ul>
            </div>

            <div>
                <h2 class="wk-footer__title"><a href="<?php echo esc_url(wk_type_page_url('residential')); ?>">Residential</a></h2>
                <ul class="wk-footer__links"><?php echo $list('residential'); // phpcs:ignore ?></ul>
            </div>

            <div>
                <h2 class="wk-footer__title">Company</h2>
                <ul class="wk-footer__links">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                    <?php $about = get_page_by_path('about'); $contact = get_page_by_path('contact'); ?>
                    <?php if ($about) : ?><li><a href="<?php echo esc_url(get_permalink($about)); ?>">About</a></li><li><a href="<?php echo esc_url(get_permalink($about) . '#team'); ?>">Leadership</a></li><?php endif; ?>
                    <?php if ($contact) : ?><li><a href="<?php echo esc_url(get_permalink($contact)); ?>">Contact</a></li><?php endif; ?>
                </ul>
            </div>
        </div>

        <div class="wk-footer__bottom">
            <p>© <?php echo esc_html(wp_date('Y')); ?> <?php echo esc_html(wk_get('legal_name')); ?> All rights reserved.</p>
            <p><?php echo esc_html(wk_get('footer_tagline')); ?></p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
