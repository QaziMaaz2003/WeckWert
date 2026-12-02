# Rebuilding the WordPress site and the .wpress

Needs a local WordPress (PHP 8.x, MySQL/MariaDB, WP-CLI) with the free All-in-One WP Migration plugin.

1. Fresh WordPress install; copy `wordpress/theme/weckwert` and `wordpress/plugin/weckwert-core` into `wp-content/themes` and `wp-content/plugins`; activate both.
2. `wp eval-file wordpress/build/seed.php` (creates pages, 15 projects, team, menu, settings; images come from `public/`). `WK_ROOT` = project folder.
3. `wp rewrite structure '/%postname%/' --hard` (run in a fresh process), then delete transients.
4. If the theme patterns change: `wp eval-file wordpress/build/gen-patterns.php`; icons: `node wordpress/build/gen-icons.mjs`.
5. Export through the plugin UI: All-in-One WP Migration > Export > File (tick "do not replace email domain", no spam comments, no revisions). WP-CLI export is a paid feature.
6. Verify by importing into a clean WordPress (Import > File). The free version has no Backups > Restore.

Set the admin user/password before exporting: a restore replaces the target's users.
