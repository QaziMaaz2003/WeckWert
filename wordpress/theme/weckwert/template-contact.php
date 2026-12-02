<?php
/**
 * Template Name: Contact page
 * Same as a normal page, plus quick Call / Email / Visit buttons in the header.
 */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
if (have_posts()) {
    the_post();
    $id = get_the_ID();
    wk_render_hero(array(
        'eyebrow'    => get_post_meta($id, 'wk_hero_eyebrow', true),
        'title'      => get_post_meta($id, 'wk_hero_title', true) ?: get_the_title(),
        'text'       => has_excerpt() ? get_the_excerpt() : '',
        'image_id'   => get_post_thumbnail_id($id),
        'plain'      => get_post_meta($id, 'wk_hero_plain', true) === '1',
        'crumbs'     => array(array('Home', home_url('/')), array(get_the_title(), '')),
        'after_html' => wk_contact_quick_links_html(),
    ));
    echo '<div class="wk-content">';
    the_content();
    echo '</div>';
}
get_footer();
