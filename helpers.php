<?php
/**
 * Helper Functions
 * Topup Agency
 */

if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Get Theme Version
|--------------------------------------------------------------------------
*/

function topup_theme_version()
{
    return wp_get_theme()->get('Version');
}

/*
|--------------------------------------------------------------------------
| Check if Elementor is Active
|--------------------------------------------------------------------------
*/

function topup_is_elementor_active()
{
    return did_action('elementor/loaded');
}

/*
|--------------------------------------------------------------------------
| Get Featured Image URL
|--------------------------------------------------------------------------
*/

function topup_get_featured_image_url($post_id = null, $size = 'large')
{
    $post_id = $post_id ?: get_the_ID();

    if (has_post_thumbnail($post_id)) {
        return get_the_post_thumbnail_url($post_id, $size);
    }

    return '';
}

/*
|--------------------------------------------------------------------------
| Safe Meta Value
|--------------------------------------------------------------------------
*/

function topup_meta($key, $post_id = null, $default = '')
{
    $post_id = $post_id ?: get_the_ID();

    $value = get_post_meta($post_id, $key, true);

    return !empty($value) ? $value : $default;
}

/*
|--------------------------------------------------------------------------
| Safe Option Value
|--------------------------------------------------------------------------
*/

function topup_option($key, $default = '')
{
    return get_option($key, $default);
}

/*
|--------------------------------------------------------------------------
| Is Blog Page
|--------------------------------------------------------------------------
*/

function topup_is_blog()
{
    return is_home() || is_archive() || is_single();
}

/*
|--------------------------------------------------------------------------
| Current URL
|--------------------------------------------------------------------------
*/

function topup_current_url()
{
    return home_url(add_query_arg([], $GLOBALS['wp']->request));
}

/*
|--------------------------------------------------------------------------
| SVG Helper
|--------------------------------------------------------------------------
*/

function topup_svg($file)
{
    $path = get_stylesheet_directory() . '/assets/svg/' . $file . '.svg';

    if (file_exists($path)) {
        echo file_get_contents($path);
    }
}