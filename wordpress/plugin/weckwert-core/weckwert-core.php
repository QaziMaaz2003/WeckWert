<?php
/**
 * Plugin Name:       Weckwert Site Core
 * Description:       Projects and Team sections, the "Weckwert Site" settings page, the contact form (emails + saves every enquiry) and shortcodes used by the Weckwert theme. No license or paid add-on required.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            Weckwert Commercial
 * License:           GPL-2.0-or-later
 * Text Domain:       weckwert-core
 */

if (!defined('ABSPATH')) {
    exit;
}

define('WK_CORE_VERSION', '1.0.0');
define('WK_CORE_DIR', plugin_dir_path(__FILE__));
define('WK_CORE_URL', plugin_dir_url(__FILE__));

require_once WK_CORE_DIR . 'inc/icons-data.php';
require_once WK_CORE_DIR . 'inc/helpers.php';
require_once WK_CORE_DIR . 'inc/settings.php';
require_once WK_CORE_DIR . 'inc/post-types.php';
require_once WK_CORE_DIR . 'inc/meta-boxes.php';
require_once WK_CORE_DIR . 'inc/shortcodes.php';
require_once WK_CORE_DIR . 'inc/contact-form.php';
require_once WK_CORE_DIR . 'inc/legacy-redirects.php';

register_activation_hook(__FILE__, function () {
    wk_register_post_types();
    flush_rewrite_rules();
});
register_deactivation_hook(__FILE__, 'flush_rewrite_rules');
