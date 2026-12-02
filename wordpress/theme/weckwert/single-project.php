<?php
/**
 * A single project. The header, "More work" list and previous/next links are built automatically;
 * everything in between (facts, overview, photos, floor plans, maps…) is the project's page content,
 * edited with the normal WordPress block editor.
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
if (have_posts()) :
    the_post();
    $id        = get_the_ID();
    $type      = wk_project_type($id);
    $type_name = $type ? ucfirst($type) : 'Projects';
    $label     = get_post_meta($id, 'wk_status_label', true);
    $tone      = get_post_meta($id, 'wk_status_tone', true) ?: 'complete';
    $cat       = get_post_meta($id, 'wk_category', true);
    $place     = wk_short_place(get_post_meta($id, 'wk_location', true));
    $years     = get_post_meta($id, 'wk_years', true);

    $meta  = '<ul class="wk-pmeta">';
    $meta .= $cat ? '<li>' . wk_icon('layers', 16) . esc_html($cat) . '</li>' : '';
    $meta .= $place ? '<li>' . wk_icon('map-pin', 16) . esc_html($place) . '</li>' : '';
    $meta .= $years ? '<li>' . wk_icon('calendar', 16) . esc_html($years) . '</li>' : '';
    $meta .= $label ? '<li class="wk-badge wk-badge--' . esc_attr($tone) . ' wk-badge--inline">' . esc_html($label) . '</li>' : '';
    $meta .= '</ul>';

    wk_render_hero(array(
        'eyebrow'   => $type_name . ' project',
        'title'     => get_the_title(),
        'text'      => has_excerpt() ? get_the_excerpt() : '',
        'image_id'  => get_post_thumbnail_id($id),
        'plain'     => get_post_meta($id, 'wk_plain_hero', true) === '1',
        'meta_html' => $meta,
        'crumbs'    => array(array('Home', home_url('/')), array($type_name, $type ? wk_type_page_url($type) : ''), array(wk_short_title($id), '')),
    ));

    echo '<div class="wk-content wk-content--project">';
    the_content();
    echo '</div>';

    $n = wk_project_neighbours($id);
    if ($n['prev'] && $n['next']) :
        ?>
        <nav class="wk-pager" aria-label="More projects"><div class="wk-container wk-pager__inner">
            <a href="<?php echo esc_url(get_permalink($n['prev'])); ?>" class="wk-pager__link wk-pager__link--prev"><?php echo wk_icon('arrow-left', 18); // phpcs:ignore ?><span><small>Previous</small><?php echo esc_html(wk_short_title($n['prev']->ID)); ?></span></a>
            <a href="<?php echo esc_url(wk_type_page_url($n['type'])); ?>" class="wk-pager__all">All <?php echo esc_html($n['type']); ?> projects</a>
            <a href="<?php echo esc_url(get_permalink($n['next'])); ?>" class="wk-pager__link wk-pager__link--next"><span><small>Next</small><?php echo esc_html(wk_short_title($n['next']->ID)); ?></span><?php echo wk_icon('arrow-right', 18); // phpcs:ignore ?></a>
        </div></nav>
        <section class="wk-section wk-section--forest wk-pad--lg"><div class="wk-container">
            <header class="wk-head wk-head--wide">
                <p class="wk-eyebrow">More <?php echo esc_html($n['type']); ?> work</p>
                <h2 class="wk-head__title">Keep exploring.</h2>
            </header>
            <div class="wk-pgrid">
                <?php foreach ($n['related'] as $r) { echo wk_render_project_card($r); // phpcs:ignore
                } ?>
            </div>
        </div></section>
        <?php
    endif;
endif;
get_footer();
