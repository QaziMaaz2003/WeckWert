<?php
if (!defined('ABSPATH')) {
    exit;
}

/** "Label | Value" lines -> array of [label, value]. */
function wk_parse_pairs($text, $max = 6) {
    $out = array();
    foreach (preg_split('/\r\n|\r|\n/', (string) $text) as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $parts = array_map('trim', explode('|', $line, 2));
        if (count($parts) === 2 && $parts[0] !== '' && $parts[1] !== '') {
            $out[] = $parts;
        }
        if (count($out) >= $max) {
            break;
        }
    }
    return $out;
}

/**
 * Page header (hero). Arguments:
 *  variant   'home' | 'page'
 *  eyebrow, title, text, image_id (attachment), plain (bool), crumbs [[label,url]], stats [[label,value]],
 *  meta_html (already escaped), after_html (already escaped, e.g. contact quick links), buttons, now
 */
function wk_render_hero($a) {
    $a = wp_parse_args($a, array(
        'variant'    => 'page',
        'eyebrow'    => '',
        'title'      => '',
        'text'       => '',
        'image_id'   => 0,
        'plain'      => false,
        'crumbs'     => array(),
        'stats'      => array(),
        'meta_html'  => '',
        'after_html' => '',
        'buttons'    => array(),
        'now'        => array(),
    ));
    $has_image = $a['image_id'] && !$a['plain'];
    $img       = '';
    if ($has_image) {
        $img = wp_get_attachment_image((int) $a['image_id'], 'full', false, array(
            'class'         => 'wk-hero__bg',
            'alt'           => '',
            'fetchpriority' => 'high',
            'sizes'         => '100vw',
            'loading'       => 'eager',
        ));
    }
    $is_home = $a['variant'] === 'home';
    ?>
    <section class="<?php echo $is_home ? 'wk-hero' : 'wk-pagehero' . ($has_image ? '' : ' wk-pagehero--plain'); ?>" data-el="container">
        <?php if ($img) : echo $img; // phpcs:ignore ?><div class="wk-hero__shade" aria-hidden="true"></div><?php endif; ?>
        <div class="wk-container <?php echo $is_home ? 'wk-hero__inner' : 'wk-pagehero__inner'; ?>">
            <?php if ($is_home) : ?><div class="wk-hero__content"><?php endif; ?>

            <?php if (!$is_home && $a['crumbs']) : ?>
                <nav class="wk-crumbs wk-rise" aria-label="Breadcrumb"><ol>
                    <?php $n = count($a['crumbs']); foreach ($a['crumbs'] as $i => $c) : ?>
                        <li><?php echo $c[1] ? '<a href="' . esc_url($c[1]) . '">' . esc_html($c[0]) . '</a>' : '<span aria-current="page">' . esc_html($c[0]) . '</span>'; ?><?php echo $i < $n - 1 ? wk_icon('chevron-right', 13) : ''; // phpcs:ignore ?></li>
                    <?php endforeach; ?>
                </ol></nav>
            <?php endif; ?>

            <?php if ($a['eyebrow']) : ?><p class="wk-eyebrow wk-eyebrow--line wk-rise<?php echo $is_home ? '' : ' wk-rise--2'; ?>"><?php echo esc_html($a['eyebrow']); ?></p><?php endif; ?>

            <h1 class="<?php echo $is_home ? 'wk-hero__title wk-rise wk-rise--2' : 'wk-pagehero__title wk-rise wk-rise--2'; ?>"><?php echo esc_html($a['title']); ?></h1>

            <?php if ($a['meta_html']) : ?><div class="wk-pagehero__meta wk-rise wk-rise--3"><?php echo $a['meta_html']; // phpcs:ignore ?></div><?php endif; ?>

            <?php if ($a['text']) : ?><p class="<?php echo $is_home ? 'wk-hero__text wk-rise wk-rise--3' : 'wk-pagehero__text wk-rise wk-rise--3'; ?>"><?php echo esc_html($a['text']); ?></p><?php endif; ?>

            <?php if ($is_home && $a['buttons']) : ?>
                <div class="wk-hero__actions wk-rise wk-rise--4">
                    <?php foreach ($a['buttons'] as $i => $b) : ?>
                        <a class="wk-btn wk-btn--<?php echo $i === 0 ? 'gold' : 'ghost'; ?>" href="<?php echo esc_url(wk_url($b[1])); ?>"><span><?php echo esc_html($b[0]); ?></span><?php echo $i === 0 ? wk_icon('arrow-right', 17, 'wk-btn__icon') : ''; // phpcs:ignore ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($is_home && !empty($a['now'][1])) : ?>
                <div class="wk-now wk-rise wk-rise--5">
                    <span class="wk-now__dot" aria-hidden="true"></span>
                    <div><p class="wk-now__label"><?php echo esc_html($a['now'][0]); ?></p><p class="wk-now__text"><?php echo esc_html($a['now'][1]); ?></p></div>
                </div>
            <?php endif; ?>

            <?php if ($a['after_html']) : ?><div class="wk-rise wk-rise--4"><?php echo $a['after_html']; // phpcs:ignore ?></div><?php endif; ?>

            <?php if ($is_home) : ?></div><?php endif; ?>
        </div>

        <?php if ($a['stats']) : ?>
            <div class="wk-pagehero__stats"><div class="wk-container"><dl class="wk-herostats">
                <?php foreach ($a['stats'] as $s) : ?>
                    <div class="wk-herostats__item"><dt><?php echo esc_html($s[0]); ?></dt><dd><?php echo esc_html($s[1]); ?></dd></div>
                <?php endforeach; ?>
            </dl></div></div>
        <?php endif; ?>
    </section>
    <?php
}

/** Hero for an ordinary page (title, excerpt, featured image and the "Page header options" box). */
function wk_render_page_hero($post = null) {
    $post = get_post($post);
    $id   = $post->ID;
    $meta = function ($k) use ($id) {
        return get_post_meta($id, $k, true);
    };
    $base = array(
        'eyebrow'  => $meta('wk_hero_eyebrow'),
        'title'    => $meta('wk_hero_title') ?: get_the_title($id),
        'text'     => has_excerpt($id) ? get_the_excerpt($id) : '',
        'image_id' => get_post_thumbnail_id($id),
        'plain'    => $meta('wk_hero_plain') === '1',
        'stats'    => wk_parse_pairs($meta('wk_hero_stats'), 3),
        'crumbs'   => array(array('Home', home_url('/')), array(get_the_title($id), '')),
    );
    if (is_front_page()) {
        wk_render_hero(array_merge($base, array(
            'variant' => 'home',
            'buttons' => array_values(array_filter(array(
                $meta('wk_hero_btn1_label') ? array($meta('wk_hero_btn1_label'), $meta('wk_hero_btn1_url') ?: '#') : null,
                $meta('wk_hero_btn2_label') ? array($meta('wk_hero_btn2_label'), $meta('wk_hero_btn2_url') ?: '#') : null,
            ))),
            'now'     => array($meta('wk_now_label') ?: 'Now developing', $meta('wk_now_text')),
        )));
        return;
    }
    wk_render_hero($base);
}

/** Quick call / email / visit buttons (contact page header). */
function wk_contact_quick_links_html() {
    ob_start();
    ?>
    <div class="wk-quick">
        <a class="wk-quick__item" href="<?php echo esc_attr(wk_phone_href()); ?>"><?php echo wk_icon('phone', 20); // phpcs:ignore ?><span><small>Call</small><?php echo esc_html(wk_get('phone')); ?></span></a>
        <a class="wk-quick__item" href="mailto:<?php echo esc_attr(wk_get('email')); ?>"><?php echo wk_icon('mail', 20); // phpcs:ignore ?><span><small>Email</small><?php echo esc_html(wk_get('email')); ?></span></a>
        <a class="wk-quick__item" href="<?php echo esc_url(wk_get('maps_url')); ?>" target="_blank" rel="noopener noreferrer"><?php echo wk_icon('map-pin', 20); // phpcs:ignore ?><span><small>Visit</small><?php echo esc_html(wk_get('address1') . ', ' . wk_get('address2')); ?></span></a>
    </div>
    <?php
    return ob_get_clean();
}

/** Previous / next / related projects within the same type. */
function wk_project_neighbours($post_id) {
    $type  = wk_project_type($post_id);
    $all   = wk_get_projects(array('type' => $type));
    $ids   = wp_list_pluck($all, 'ID');
    $pos   = array_search($post_id, $ids, true);
    $count = count($all);
    if ($pos === false || $count < 2) {
        return array('prev' => null, 'next' => null, 'related' => array(), 'type' => $type);
    }
    $related = array();
    for ($o = 1; $o <= 3 && count($related) < $count - 1; $o++) {
        $related[] = $all[($pos + $o) % $count];
    }
    return array(
        'prev'    => $all[($pos - 1 + $count) % $count],
        'next'    => $all[($pos + 1) % $count],
        'related' => $related,
        'type'    => $type,
    );
}

/** Green call-to-action band above the footer. */
function wk_render_cta_band() {
    ?>
    <section class="wk-cta" data-el="container"><div class="wk-container wk-cta__inner">
        <div class="wk-cta__copy">
            <p class="wk-eyebrow"><?php echo esc_html(wk_get('cta_eyebrow')); ?></p>
            <h2 class="wk-cta__title"><?php echo esc_html(wk_get('cta_title')); ?></h2>
            <p class="wk-cta__text"><?php echo esc_html(wk_get('cta_text')); ?></p>
        </div>
        <div class="wk-cta__actions">
            <a class="wk-btn wk-btn--gold wk-btn--block" href="<?php echo esc_url(wk_url(wk_get('cta_button_url'))); ?>"><span><?php echo esc_html(wk_get('cta_button_label')); ?></span><?php echo wk_icon('arrow-right', 17, 'wk-btn__icon'); // phpcs:ignore ?></a>
            <a class="wk-btn wk-btn--ghost wk-btn--block" href="<?php echo esc_attr(wk_phone_href()); ?>"><?php echo wk_icon('phone', 17); // phpcs:ignore ?><span>Call <?php echo esc_html(wk_get('phone')); ?></span></a>
            <a class="wk-btn wk-btn--text" href="<?php echo esc_url(wk_get('maps_url')); ?>" target="_blank" rel="noopener noreferrer"><?php echo wk_icon('map-pin', 17); // phpcs:ignore ?><span><?php echo esc_html(wk_get('address1') . ', ' . wk_get('address2')); ?></span></a>
        </div>
    </div></section>
    <?php
}
