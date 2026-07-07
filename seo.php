<?php
/**
 * SEO & Content Functions
 * Topup Agency
 */

if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Google Site Verification
|--------------------------------------------------------------------------
*/

add_action('wp_head', function () {
    ?>
    <meta name="google-site-verification" content="WJVGrqo1LrF2EH_pD8D8sfOP2P_tahs_OFPr37e_yPI" />
    <?php
});

/*
|--------------------------------------------------------------------------
| Google AdSense — delayed via requestIdleCallback
|--------------------------------------------------------------------------
| The script itself is unchanged (still async), but it now only
| gets INSERTED into the page once the browser's main thread is
| idle (or, as a fallback, after window 'load'). This keeps the
| AdSense script out of the way while critical content is still
| rendering/hydrating, which helps INP/TBT.
*/

add_action('wp_head', function () {

    $no_ads_pages = array(
        'no-ads-page-1',
        'no-ads-page-2'
    );

    if (!is_page($no_ads_pages)) {
        ?>
        <script>
        (function () {
            function loadAdsense() {
                var s = document.createElement('script');
                s.async = true;
                s.src = 'https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-6803002736225990';
                s.crossOrigin = 'anonymous';
                document.head.appendChild(s);
            }

            if ('requestIdleCallback' in window) {
                requestIdleCallback(loadAdsense, { timeout: 3000 });
            } else {
                window.addEventListener('load', loadAdsense);
            }
        })();
        </script>
        <?php
    }

});

/*

|--------------------------------------------------------------------------
| Custom Breadcrumb
|--------------------------------------------------------------------------
*/

function topup_custom_breadcrumb()
{

    if (is_front_page() || is_home()) {
        return;
    }

    $separator = '<span class="bc-sep">&#8250;</span>';

    echo '<nav class="topup-breadcrumb" aria-label="Breadcrumb">';

    echo '<a href="' . esc_url(home_url('/')) . '">Home</a>';

    if (is_single()) {

        $categories = get_the_category();

        if (!empty($categories)) {

            echo $separator;

            echo '<a href="' .
                esc_url(get_category_link($categories[0]->term_id)) .
                '">' .
                esc_html($categories[0]->name) .
                '</a>';

        }

        echo $separator;

        echo '<span class="bc-current">' .
            esc_html(get_the_title()) .
            '</span>';

    }

    elseif (is_page()) {

        global $post;

        if ($post->post_parent) {

            $ancestors = array_reverse(get_post_ancestors($post->ID));

            foreach ($ancestors as $ancestor) {

                echo $separator;

                echo '<a href="' .
                    esc_url(get_permalink($ancestor)) .
                    '">' .
                    esc_html(get_the_title($ancestor)) .
                    '</a>';

            }

        }

        echo $separator;

        echo '<span class="bc-current">' .
            esc_html(get_the_title()) .
            '</span>';

    }

    elseif (is_category()) {

        $cat = get_queried_object();

        if ($cat->parent) {

            echo $separator;

            echo '<a href="' .
                esc_url(get_category_link($cat->parent)) .
                '">' .
                esc_html(get_cat_name($cat->parent)) .
                '</a>';

        }

        echo $separator;

        echo '<span class="bc-current">' .
            esc_html(single_cat_title('', false)) .
            '</span>';

    }

    elseif (is_tag()) {

        echo $separator;

        echo '<span class="bc-current">Tag: ' .
            esc_html(single_tag_title('', false)) .
            '</span>';

    }

    elseif (is_author()) {

        echo $separator;

        echo '<span class="bc-current">Author: ' .
            esc_html(get_the_author()) .
            '</span>';

    }

    elseif (is_year()) {

        echo $separator;

        echo '<span class="bc-current">' .
            get_the_date('Y') .
            '</span>';

    }

    elseif (is_month()) {

        echo $separator;

        echo '<a href="' .
            esc_url(get_year_link(get_the_date('Y'))) .
            '">' .
            get_the_date('Y') .
            '</a>';

        echo $separator;

        echo '<span class="bc-current">' .
            get_the_date('F') .
            '</span>';

    }

    elseif (is_search()) {

        echo $separator;

        echo '<span class="bc-current">Search: &ldquo;' .
            esc_html(get_search_query()) .
            '&rdquo;</span>';

    }

    elseif (is_404()) {

        echo $separator;

        echo '<span class="bc-current">404 — Page Not Found</span>';

    }

    elseif (is_post_type_archive()) {

        echo $separator;

        echo '<span class="bc-current">' .
            esc_html(post_type_archive_title('', false)) .
            '</span>';

    }

    elseif (is_tax()) {

        $term = get_queried_object();

        echo $separator;

        echo '<span class="bc-current">' .
            esc_html($term->name) .
            '</span>';

    }

    echo '</nav>';

}

/*
|--------------------------------------------------------------------------
| Page Header
|--------------------------------------------------------------------------
*/

function topup_render_page_header()
{

    if (is_front_page() || is_home()) {
        return;
    }

    $title = '';

    if (is_singular()) {

        $title = get_the_title();

    } elseif (is_category()) {

        $title = single_cat_title('', false);

    } elseif (is_tag()) {

        $title = 'Tag: ' . single_tag_title('', false);

    } elseif (is_author()) {

        $title = 'Author: ' . get_the_author();

    } elseif (is_search()) {

        $title = 'Search Results for: "' . esc_html(get_search_query()) . '"';

    } elseif (is_404()) {

        $title = 'Page Not Found';

    } elseif (is_post_type_archive()) {

        $title = post_type_archive_title('', false);

    } elseif (is_year()) {

        $title = 'Archive: ' . get_the_date('Y');

    } elseif (is_month()) {

        $title = 'Archive: ' . get_the_date('F Y');

    }

    if ($title) {

        echo '<div class="topup-page-header">';

        echo '<h1 class="topup-page-title">' .
            esc_html($title) .
            '</h1>';

        topup_custom_breadcrumb();

        echo '</div>';

    }

}

/*
|--------------------------------------------------------------------------
| GeneratePress Hooks
|--------------------------------------------------------------------------
*/

add_action('generate_before_content', function () {
    topup_render_page_header();
}, 5);

add_action('elementor/page_templates/canvas/before_content', function () {
    topup_render_page_header();
});

add_action('elementor/page_templates/header-footer/before_content', function () {
    topup_render_page_header();
});

/*
|--------------------------------------------------------------------------
| Hide GeneratePress Default Title
|--------------------------------------------------------------------------
*/

add_filter('generate_show_title', function ($show) {

    if (is_front_page() || is_home()) {
        return $show;
    }

    return false;

});