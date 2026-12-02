<?php
/** Home page: header (editable in the page's "Page header options") + the page content. */
if (!defined('ABSPATH')) {
    exit;
}
get_header();
if (have_posts()) {
    the_post();
    wk_render_page_hero(get_post());
    echo '<div class="wk-content">';
    the_content();
    echo '</div>';
}
get_footer();
