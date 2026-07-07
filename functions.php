<?php
/**
 * Topup Agency Child Theme
 * Bootstrap File
 */

if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Child Theme CSS
|--------------------------------------------------------------------------
*/

add_action('wp_enqueue_scripts', function () {

    wp_enqueue_style(
        'generatepress-child-style',
        get_stylesheet_uri(),
        ['generate-style'],
        wp_get_theme()->get('Version')
    );

}, 100);

/*
|--------------------------------------------------------------------------
| Core Files
|--------------------------------------------------------------------------
*/

require_once get_stylesheet_directory() . '/inc/performance.php';

require_once get_stylesheet_directory() . '/inc/seo.php';

require_once get_stylesheet_directory() . '/inc/portfolio.php';

require_once get_stylesheet_directory() . '/inc/popup.php';

require_once get_stylesheet_directory() . '/inc/skeleton.php';

require_once get_stylesheet_directory() . '/inc/helpers.php';