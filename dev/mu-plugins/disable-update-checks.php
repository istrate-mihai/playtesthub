<?php
// dev/mu-plugins/disable-update-checks.php
// Local development only: the container has no access to wordpress.org,
// so update checks fail and their warnings break admin redirects.

declare(strict_types=1);

add_action('init', static function (): void {
    remove_action('admin_init', '_maybe_update_core');
    remove_action('admin_init', '_maybe_update_plugins');
    remove_action('admin_init', '_maybe_update_themes');
    remove_action('wp_version_check', 'wp_version_check');
    remove_action('wp_update_plugins', 'wp_update_plugins');
    remove_action('wp_update_themes', 'wp_update_themes');

    foreach (['load-plugins.php', 'load-update.php', 'load-update-core.php'] as $hook) {
        remove_action($hook, 'wp_update_plugins');
    }
    foreach (['load-themes.php', 'load-update.php', 'load-update-core.php'] as $hook) {
        remove_action($hook, 'wp_update_themes');
    }
});
