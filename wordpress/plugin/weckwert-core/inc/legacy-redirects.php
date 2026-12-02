<?php
/**
 * Old links from the previous website looked like  /?page_id=1753 .
 * Pages and projects keep their old number in the hidden field "_wk_legacy_id";
 * visiting an old link sends the visitor (and Google) to the new address with a permanent redirect.
 */
if (!defined('ABSPATH')) {
    exit;
}

add_action('template_redirect', function () {
    if (is_admin() || is_user_logged_in() || isset($_GET['preview']) || !isset($_GET['page_id'])) { // phpcs:ignore WordPress.Security.NonceVerification
        return;
    }
    $old = (int) $_GET['page_id']; // phpcs:ignore
    if ($old < 1) {
        return;
    }
    $found = get_posts(array(
        'post_type'      => array('page', 'project'),
        'post_status'    => 'publish',
        'meta_key'       => '_wk_legacy_id',
        'meta_value'     => $old,
        'posts_per_page' => 1,
        'fields'         => 'ids',
        'no_found_rows'  => true,
    ));
    if ($found) {
        wp_safe_redirect(get_permalink($found[0]), 301);
        exit;
    }
}, 1);
