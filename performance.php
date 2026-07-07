<?php
/**
 * Performance Optimizations
 * Topup Agency
 */

if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Preconnect
|--------------------------------------------------------------------------
*/

add_action('wp_head', function () {

    // Uncomment if Google Fonts are ever used.
    // echo '<link rel="preconnect" href="https://fonts.googleapis.com">';

    echo '<link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>';

}, 1);

/*
|--------------------------------------------------------------------------
| Preload Three.js (Homepage Only)
|--------------------------------------------------------------------------
*/

add_action('wp_head', function () {

    if (!is_front_page()) {
        return;
    }

    $three_path = get_stylesheet_directory() . '/js/three.module.js';
    $orbit_path = get_stylesheet_directory() . '/js/OrbitControls.js';

    // Guarded with file_exists so a missing file never wastes a
    // request if these vendor files aren't present in this build.
    if (file_exists($three_path)) {
        echo '<link rel="modulepreload" href="' . esc_url(get_stylesheet_directory_uri() . '/js/three.module.js') . '">';
    }

    if (file_exists($orbit_path)) {
        echo '<link rel="modulepreload" href="' . esc_url(get_stylesheet_directory_uri() . '/js/OrbitControls.js') . '">';
    }

}, 1);

/*
|--------------------------------------------------------------------------
| Remove WordPress Bloat
|--------------------------------------------------------------------------
*/

remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

/*
|--------------------------------------------------------------------------
| Disable Emoji
|--------------------------------------------------------------------------
*/

remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

/*
|--------------------------------------------------------------------------
| Disable Embeds (oEmbed discovery links, JS, REST route)
|--------------------------------------------------------------------------
*/

add_action('wp_footer', function () {
    wp_deregister_script('wp-embed');
});

remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'wp_oembed_add_host_js');
remove_action('rest_api_init', 'wp_oembed_register_route');

add_filter('rest_endpoints', function ($endpoints) {
    if (isset($endpoints['/oembed/1.0/embed'])) {
        unset($endpoints['/oembed/1.0/embed']);
    }
    return $endpoints;
});

/*
|--------------------------------------------------------------------------
| Remove Query Strings
|--------------------------------------------------------------------------
*/

function topup_remove_query_strings($src)
{
    if (strpos($src, '?ver=')) {
        $src = remove_query_arg('ver', $src);
    }

    return $src;
}

add_filter('style_loader_src', 'topup_remove_query_strings', 10, 2);
add_filter('script_loader_src', 'topup_remove_query_strings', 10, 2);

/*
|--------------------------------------------------------------------------
| Remove Duplicate Font Awesome
|--------------------------------------------------------------------------
| Generic — no handle name needed. Removes ElementsKit's own icon
| pack, plus any style whose src is the cdnjs Font Awesome CDN
| (the duplicate copy loading alongside it).
*/

add_action('wp_enqueue_scripts', function () {
    wp_dequeue_style('elementskit-icon-pack');
    wp_deregister_style('elementskit-icon-pack');
}, 99);

add_action('wp_print_styles', function () {
    global $wp_styles;

    if (empty($wp_styles->queue)) {
        return;
    }

    foreach ($wp_styles->queue as $handle) {
        if (!isset($wp_styles->registered[$handle])) {
            continue;
        }

        $src = $wp_styles->registered[$handle]->src;

        if ($src && strpos($src, 'cdnjs.cloudflare.com') !== false && strpos($src, 'font-awesome') !== false) {
            wp_dequeue_style($handle);
            wp_deregister_style($handle);
        }
    }
}, 1);

/*
|--------------------------------------------------------------------------
| LCP Image Auto-Fix + Preload — site-wide, no hardcoded IDs
|--------------------------------------------------------------------------
| Auto-detects the LARGEST lazy-loaded image (by width x height) on
| any given page and makes it eager + high priority, plus injects
| an explicit <link rel="preload"> for it right after <head>.
|
| IMPORTANT: this targets the LARGEST image, not the first one in
| HTML source order. A small header/nav logo image can appear
| before the actual hero image in the markup — picking "first"
| would wrongly prioritize the logo instead of the real LCP
| candidate. Size is a much more reliable signal.
|
| Also prefers data-src over src for the real URL, since LiteSpeed's
| LQIP feature puts a tiny base64 placeholder in src and the real
| URL only in data-src.
|
| Hooked into LiteSpeed's own 'litespeed_buffer_before_send' filter
| so it runs AFTER LiteSpeed's lazy-load processing and doesn't get
| overridden. A plain output-buffer fallback covers sites without
| LiteSpeed Cache active.
*/

function topup_fix_first_lcp_image($html)
{
    // Pass 1 — find every lazy-loaded image and figure out which
    // one has the largest area. That's our LCP candidate.
    preg_match_all('/<img\b[^>]*\bdata-lazyloaded="1"[^>]*>/i', $html, $all_matches);

    if (empty($all_matches[0])) {
        return $html;
    }

    $target_index = null;
    $max_area = 0;

    foreach ($all_matches[0] as $i => $tag) {
        $w = 0;
        $h = 0;

        if (preg_match('/\bwidth="(\d+)"/i', $tag, $wm)) {
            $w = (int) $wm[1];
        }
        if (preg_match('/\bheight="(\d+)"/i', $tag, $hm)) {
            $h = (int) $hm[1];
        }

        $area = $w * $h;

        if ($area > $max_area) {
            $max_area = $area;
            $target_index = $i;
        }
    }

    if ($target_index === null) {
        return $html;
    }

    // Pass 2 — modify only the image at $target_index.
    $count = 0;
    $preload_url = null;

    $html = preg_replace_callback(
        '/<img\b[^>]*\bdata-lazyloaded="1"[^>]*>/i',
        function ($m) use (&$count, &$preload_url, $target_index) {
            $current = $count;
            $count++;

            if ($current !== $target_index) {
                return $m[0];
            }

            $img = $m[0];

            // Prefer data-src (the real URL). LiteSpeed's LQIP puts a
            // base64 SVG placeholder in src, which is useless for preload.
            if (preg_match('/\bdata-src="([^"]+)"/i', $img, $sm)) {
                $preload_url = $sm[1];
            } elseif (preg_match('/\bsrc="([^"]+)"/i', $img, $sm) && strpos($sm[1], 'data:') !== 0) {
                $preload_url = $sm[1];
            }

            // If src is currently a base64 placeholder, swap it for the real URL
            if ($preload_url && preg_match('/\bsrc="data:[^"]*"/i', $img)) {
                $img = preg_replace('/\bsrc="data:[^"]*"/i', 'src="' . $preload_url . '"', $img, 1);
            }

            $img = preg_replace('/\s*data-lazyloaded="1"/i', '', $img);
            $img = preg_replace('/\s*data-src="[^"]*"/i', '', $img);
            $img = preg_replace('/\s*data-srcset="[^"]*"/i', '', $img);
            $img = preg_replace('/\s*data-sizes="[^"]*"/i', '', $img);
            $img = preg_replace('/\s*data-placeholder-resp="[^"]*"/i', '', $img);

            if (strpos($img, 'loading=') !== false) {
                $img = preg_replace('/loading="lazy"/i', 'loading="eager"', $img);
            } else {
                $img = str_replace('<img', '<img loading="eager"', $img);
            }

            if (strpos($img, 'fetchpriority') === false) {
                $img = str_replace('<img', '<img fetchpriority="high"', $img);
            }

            return $img;
        },
        $html
    );

    if ($preload_url && strpos($preload_url, 'data:') !== 0) {
        $preload_tag = '<link rel="preload" as="image" fetchpriority="high" href="' . esc_url($preload_url) . '">';
        $html = preg_replace('/<head(\s[^>]*)?>/i', '$0' . $preload_tag, $html, 1);
    }

    return $html;
}

add_filter('litespeed_buffer_before_send', 'topup_fix_first_lcp_image');

add_action('template_redirect', function () {
    if (is_admin()) {
        return;
    }
    ob_start('topup_fix_first_lcp_image');
}, 999);

/*
|--------------------------------------------------------------------------
| Font Display Swap — elementskit.woff
|--------------------------------------------------------------------------
| Text shows immediately using a fallback font instead of waiting
| for the icon font to download.
*/

add_action('wp_head', function () {
    ?>
    <style>
    @font-face {
        font-family: 'ElementsKit';
        font-display: swap !important;
    }
    </style>
    <?php
}, 999);