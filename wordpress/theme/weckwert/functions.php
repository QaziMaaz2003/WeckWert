<?php
/**
 * Weckwert theme: setup, assets, menus and small helpers.
 */
if (!defined('ABSPATH')) {
    exit;
}

define('WK_THEME_VERSION', '1.0.0');

/* The theme needs the "Weckwert Site Core" plugin for projects, settings and the contact form.
   If the plugin is switched off the public site keeps working with safe fallbacks instead of crashing.
   The fallbacks are only declared when a visitor page is about to be drawn (never while a plugin is being
   activated), so they can never clash with the plugin's own functions. */
function wk_theme_define_fallbacks() {
    if (function_exists('wk_get')) {
        return;
    }
    function wk_get($key) {
        $d = array('brand_name' => 'Weckwert Commercial', 'legal_name' => 'Weckwert Commercial, Inc.', 'phone' => '', 'email' => '', 'address1' => '', 'address2' => '', 'footer_blurb' => '', 'footer_tagline' => '', 'topbar_note' => '', 'city' => '', 'header_cta_label' => 'Contact', 'header_cta_url' => '/contact/', 'maps_url' => '#');
        return isset($d[$key]) ? $d[$key] : '';
    }
    function wk_icon($name, $size = 20, $class = '') { return ''; }
    function wk_phone_href() { return '#'; }
    function wk_url($u) { return $u; }
    function wk_get_projects($args = array()) { return array(); }
    function wk_short_title($id) { return get_the_title($id); }
    function wk_short_place($l) { return $l; }
    function wk_project_type($id) { return ''; }
    function wk_type_page_url($t) { return home_url('/' . $t . '/'); }
    function wk_lines($k) { return array(); }
    function wk_render_project_card($post, $wide = false, $hidden = false) { return ''; }
}
add_action('wp', 'wk_theme_define_fallbacks', 1);
add_action('admin_notices', function () {
    if (!function_exists('wk_get_projects') || !defined('WK_CORE_VERSION')) {
        echo '<div class="notice notice-error"><p><strong>Weckwert theme:</strong> please activate the “Weckwert Site Core” plugin (Plugins page).</p></div>';
    }
});

require_once get_template_directory() . '/inc/template-functions.php';
require_once get_template_directory() . '/inc/nav.php';

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_editor_style(array('assets/css/fonts.css', 'assets/css/icons.css', 'assets/css/site.css', 'assets/css/blocks.css', 'assets/css/editor.css'));
    register_nav_menus(array('primary' => 'Primary menu (header)'));
});

/* ---- Images: keep uploads light (no giant 2048px/scaled copies). ---- */
add_filter('big_image_size_threshold', '__return_false');
add_filter('intermediate_image_sizes_advanced', function ($sizes) {
    unset($sizes['1536x1536'], $sizes['2048x2048']);
    return $sizes;
});
add_filter('max_srcset_image_width', function () { return 2200; });
// "large" is the size used by project cards and galleries (set without writing to the database)
add_filter('pre_option_large_size_w', function () { return 1200; });
add_filter('pre_option_large_size_h', function () { return 1200; });

/* ---- Assets ---- */
add_action('wp_enqueue_scripts', function () {
    $uri = get_template_directory_uri() . '/assets';
    $v   = WK_THEME_VERSION;
    wp_enqueue_style('wk-fonts', $uri . '/css/fonts.css', array(), $v);
    wp_enqueue_style('wk-icons', $uri . '/css/icons.css', array(), $v);
    wp_enqueue_style('wk-site', $uri . '/css/site.css', array('wk-fonts'), $v);
    wp_enqueue_style('wk-blocks', $uri . '/css/blocks.css', array('wk-site'), $v);
    wp_enqueue_script('wk-site', $uri . '/js/site.js', array(), $v, true);
    wp_localize_script('wk-site', 'WK', array('ajax' => admin_url('admin-ajax.php')));
});

add_action('wp_head', function () {
    echo "<script>document.documentElement.className+=' js';</script>\n";
    if (is_singular()) {
        $desc = '';
        $post = get_queried_object();
        if ($post && !empty($post->post_excerpt)) {
            $desc = wp_strip_all_tags($post->post_excerpt);
        }
        if ($desc) {
            echo '<meta name="description" content="' . esc_attr(wp_trim_words($desc, 40, '…')) . "\">\n";
        }
    }
    if (is_front_page()) {
        echo '<meta name="description" content="' . esc_attr(get_bloginfo('description')) . "\">\n";
    }
    echo '<meta name="theme-color" content="#003f20">' . "\n";
}, 1);

/* ---- Body classes ---- */
add_filter('body_class', function ($c) {
    $c[] = 'wk-body';
    return $c;
});

/* ---- Tidy: no emoji script, no comments on pages ---- */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
add_filter('comments_open', '__return_false', 20);
add_filter('pings_open', '__return_false', 20);

/* ---- Block patterns category ---- */
add_action('init', function () {
    register_block_pattern_category('weckwert', array('label' => 'Weckwert sections'));
});
