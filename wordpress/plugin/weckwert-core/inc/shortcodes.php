<?php
if (!defined('ABSPATH')) {
    exit;
}

/** One project card (same markup/classes as the design). */
function wk_render_project_card($post, $wide = false, $hidden = false) {
    $id     = $post->ID;
    $type   = wk_project_type($id);
    $label  = get_post_meta($id, 'wk_status_label', true);
    $tone   = get_post_meta($id, 'wk_status_tone', true) ?: 'complete';
    $stat   = get_post_meta($id, 'wk_card_stat', true);
    $thumb  = get_post_thumbnail_id($id);
    $img    = $thumb ? wp_get_attachment_image($thumb, 'large', false, array(
        'class'    => 'wk-pcard__img',
        'loading'  => 'lazy',
        'decoding' => 'async',
        'sizes'    => '(max-width: 767px) 100vw, (max-width: 1024px) 50vw, 420px',
        'alt'      => get_post_meta($thumb, '_wp_attachment_image_alt', true),
    )) : '';
    ob_start();
    ?>
    <article class="wk-pcard<?php echo $wide ? ' wk-pcard--wide' : ''; ?>" data-widget="loop-item" data-type="<?php echo esc_attr($type); ?>"<?php echo $hidden ? ' hidden' : ''; ?>>
        <?php echo $img; // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <div class="wk-pcard__shade" aria-hidden="true"></div>
        <?php if ($label) : ?><span class="wk-badge wk-badge--<?php echo esc_attr($tone); ?>"><?php echo esc_html($label); ?></span><?php endif; ?>
        <div class="wk-pcard__body">
            <p class="wk-pcard__meta"><?php echo esc_html(wk_project_meta_line($id)); ?></p>
            <div class="wk-pcard__row">
                <h3 class="wk-pcard__title"><a class="wk-pcard__link" href="<?php echo esc_url(get_permalink($id)); ?>"><?php echo esc_html(wk_short_title($id)); ?></a></h3>
                <span class="wk-pcard__arrow" aria-hidden="true"><?php echo wk_icon('arrow-right', 18); // phpcs:ignore ?></span>
            </div>
            <?php if ($stat) : ?><p class="wk-pcard__stat"><?php echo esc_html($stat); ?></p><?php endif; ?>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

/**
 * [wk_projects type="commercial|residential" filter="1" limit="8" feature="1" order="home" layout="grid|spots" slugs="a,b" exclude="ID"]
 */
function wk_projects_shortcode($atts) {
    $a = shortcode_atts(array(
        'type'    => '',
        'filter'  => '',
        'limit'   => '',
        'feature' => '',
        'order'   => 'menu',
        'layout'  => 'grid',
        'slugs'   => '',
        'status'  => '',
        'exclude' => '',
    ), $atts, 'wk_projects');

    $slugs    = array_filter(array_map('trim', explode(',', $a['slugs'])));
    $projects = wk_get_projects(array(
        'type'    => $a['type'],
        'slugs'   => $slugs,
        'status'  => $a['status'],
        'order'   => $a['order'],
        'exclude' => (int) $a['exclude'],
    ));
    if (!$projects) {
        return '';
    }

    ob_start();
    if ($a['layout'] === 'spots') {
        echo '<div class="wk-spots">';
        foreach ($projects as $p) {
            $label = get_post_meta($p->ID, 'wk_status_label', true);
            $tone  = get_post_meta($p->ID, 'wk_status_tone', true) ?: 'complete';
            $meta  = implode(' · ', array_filter(array(get_post_meta($p->ID, 'wk_category', true), get_post_meta($p->ID, 'wk_location', true))));
            $thumb = get_post_thumbnail_id($p->ID);
            echo '<article class="wk-spot">';
            echo '<a class="wk-spot__media" href="' . esc_url(get_permalink($p)) . '" tabindex="-1" aria-hidden="true">';
            echo $thumb ? wp_get_attachment_image($thumb, 'large', false, array('loading' => 'lazy', 'alt' => '')) : '';
            echo '</a><div class="wk-spot__body">';
            if ($label) {
                echo '<span class="wk-badge wk-badge--' . esc_attr($tone) . ' wk-badge--inline">' . esc_html($label) . '</span>';
            }
            echo '<h3 class="wk-spot__title">' . esc_html(wk_short_title($p->ID)) . '</h3>';
            echo '<p class="wk-spot__meta">' . esc_html($meta) . '</p>';
            echo '<p class="wk-spot__text">' . esc_html(get_the_excerpt($p)) . '</p>';
            echo '<a class="wk-btn wk-btn--text" href="' . esc_url(get_permalink($p)) . '"><span>View ' . esc_html(wk_short_title($p->ID)) . '</span>' . wk_icon('arrow-right', 17, 'wk-btn__icon') . '</a>';
            echo '</div></article>';
        }
        echo '</div>';
        return ob_get_clean();
    }

    $limit   = (int) $a['limit'];
    $feature = $a['feature'] !== '' && $a['feature'] !== '0';
    if ($a['filter'] !== '' && $a['filter'] !== '0') {
        echo '<div class="wk-filter" role="group" aria-label="Filter projects" data-widget="taxonomy-filter">';
        echo '<button type="button" class="wk-filter__btn is-active" data-filter="all" aria-pressed="true">All</button>';
        echo '<button type="button" class="wk-filter__btn" data-filter="commercial" aria-pressed="false">Commercial</button>';
        echo '<button type="button" class="wk-filter__btn" data-filter="residential" aria-pressed="false">Residential</button>';
        echo '</div>';
    }
    echo '<div class="wk-pgrid" data-widget="loop-grid"' . ($limit ? ' data-limit="' . $limit . '"' : '') . ($feature ? ' data-feature="1"' : '') . '>';
    $i = 0;
    foreach ($projects as $p) {
        $hidden = $limit && $i >= $limit;
        $wide   = $feature && $i === 0 && (min(count($projects), $limit ?: count($projects)) + 1) % 3 === 0;
        echo wk_render_project_card($p, $wide, $hidden); // phpcs:ignore
        $i++;
    }
    echo '</div>';
    return ob_get_clean();
}
add_shortcode('wk_projects', 'wk_projects_shortcode');

/** [wk_team layout="cards|bios"] */
function wk_team_shortcode($atts) {
    $a     = shortcode_atts(array('layout' => 'cards'), $atts, 'wk_team');
    $posts = get_posts(array(
        'post_type'      => 'team_member',
        'post_status'    => 'publish',
        'posts_per_page' => -1,
        'orderby'        => array('menu_order' => 'ASC', 'title' => 'ASC'),
        'no_found_rows'  => true,
    ));
    if (!$posts) {
        return '';
    }
    ob_start();
    if ($a['layout'] === 'bios') {
        echo '<div class="wk-bios">';
        foreach ($posts as $p) {
            $known = get_post_meta($p->ID, 'wk_known_as', true);
            $thumb = get_post_thumbnail_id($p->ID);
            echo '<article class="wk-bio" id="team-' . esc_attr($p->post_name) . '">';
            echo '<div class="wk-bio__media">' . ($thumb ? wp_get_attachment_image($thumb, 'large', false, array('loading' => 'lazy', 'alt' => 'Portrait of ' . $p->post_title)) : '') . '</div>';
            echo '<div class="wk-bio__body">';
            echo '<p class="wk-bio__role">' . esc_html(get_post_meta($p->ID, 'wk_role', true)) . '</p>';
            echo '<h3 class="wk-bio__name">' . esc_html($p->post_title) . ($known ? '<span class="wk-bio__known"> (' . esc_html($known) . ')</span>' : '') . '</h3>';
            echo wpautop(do_blocks($p->post_content)); // phpcs:ignore
            echo '</div></article>';
        }
        echo '</div>';
    } else {
        echo '<div class="wk-people" data-el="grid">';
        foreach ($posts as $p) {
            $thumb = get_post_thumbnail_id($p->ID);
            echo '<article class="wk-person">';
            echo $thumb ? wp_get_attachment_image($thumb, 'thumbnail', false, array('class' => 'wk-person__photo', 'loading' => 'lazy', 'alt' => 'Portrait of ' . $p->post_title, 'width' => 96, 'height' => 96)) : '';
            echo '<h3 class="wk-person__name">' . esc_html($p->post_title) . '</h3>';
            echo '<p class="wk-person__role">' . esc_html(get_post_meta($p->ID, 'wk_role', true)) . '</p>';
            echo '<p class="wk-person__text">' . esc_html(get_the_excerpt($p)) . '</p>';
            echo '</article>';
        }
        echo '</div>';
    }
    return ob_get_clean();
}
add_shortcode('wk_team', 'wk_team_shortcode');

/** Inline details, always in sync with Settings > Weckwert Site. */
add_shortcode('wk_phone', function ($atts) {
    $a = shortcode_atts(array('link' => '1'), $atts, 'wk_phone');
    $t = esc_html(wk_get('phone'));
    return $a['link'] === '0' ? $t : '<a href="' . esc_attr(wk_phone_href()) . '">' . $t . '</a>';
});
add_shortcode('wk_email', function ($atts) {
    $a = shortcode_atts(array('link' => '1'), $atts, 'wk_email');
    $e = wk_get('email');
    return $a['link'] === '0' ? esc_html($e) : '<a href="mailto:' . esc_attr($e) . '">' . esc_html($e) . '</a>';
});
add_shortcode('wk_address', function () {
    return esc_html(wk_get('address1')) . '<br>' . esc_html(wk_get('address2'));
});

/** Google map of the office. */
add_shortcode('wk_map', function () {
    $src = wk_get('maps_embed');
    if (!$src) {
        return '';
    }
    return '<div class="wk-visit__map"><iframe title="' . esc_attr('Map showing ' . wk_get('address1') . ', ' . wk_get('address2')) . '" src="' . esc_url($src) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>';
});
