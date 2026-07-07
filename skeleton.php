<?php
/**
 * Page Skeleton Loader
 * Topup Agency
 *
 * CSS for this already existed in style.css but the markup/JS
 * that actually renders and removes it was missing — this file
 * restores it, with the fixed removal timing (DOMContentLoaded
 * instead of window 'load', so the skeleton doesn't wait for
 * ads/Three.js/every image before disappearing).
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_body_open', function () {
    ?>
    <div id="topup-skeleton" aria-hidden="true">
        <div class="sk-inner">

            <?php if (is_single()) : ?>
                <div class="sk-title"></div>
                <div class="sk-breadcrumb"></div>
                <div class="sk-img"></div>
                <div class="sk-line w80"></div>
                <div class="sk-line w100"></div>
                <div class="sk-line w90"></div>
                <div class="sk-line w70"></div>
                <div class="sk-line w100"></div>
                <div class="sk-line w85"></div>

            <?php elseif (is_page()) : ?>
                <div class="sk-title"></div>
                <div class="sk-breadcrumb"></div>
                <div class="sk-line w60"></div>
                <div class="sk-line w100"></div>
                <div class="sk-line w90"></div>
                <div class="sk-line w75"></div>
                <div class="sk-img"></div>
                <div class="sk-line w80"></div>
                <div class="sk-line w100"></div>

            <?php elseif (is_archive() || is_home()) : ?>
                <div class="sk-grid">
                    <?php for ($i = 0; $i < 6; $i++) : ?>
                    <div class="sk-card">
                        <div class="sk-card-img"></div>
                        <div class="sk-card-title"></div>
                        <div class="sk-card-line"></div>
                        <div class="sk-card-line w70"></div>
                    </div>
                    <?php endfor; ?>
                </div>

            <?php else : ?>
                <div class="sk-title"></div>
                <div class="sk-breadcrumb"></div>
                <div class="sk-line w100"></div>
                <div class="sk-line w90"></div>
                <div class="sk-line w80"></div>
            <?php endif; ?>

        </div>
    </div>

    <script>
    (function () {
        function removeSkeleton() {
            var sk = document.getElementById('topup-skeleton');
            if (sk) {
                sk.classList.add('sk-hidden');
                setTimeout(function () {
                    if (sk && sk.parentNode) sk.parentNode.removeChild(sk);
                }, 400);
            }
        }

        var removed = false;
        function removeOnce() {
            if (removed) return;
            removed = true;
            removeSkeleton();
        }

        // Best signal: wait for the actual hero/LCP image (marked
        // fetchpriority="high" by the LCP auto-fix) to finish loading
        // — this is the real "above-the-fold is ready" moment, more
        // accurate than DOMContentLoaded (which fires before images
        // load) or window 'load' (which waits for everything,
        // including ads and below-the-fold content).
        var heroImg = document.querySelector('img[fetchpriority="high"]');

        if (heroImg) {
            if (heroImg.complete && heroImg.naturalWidth > 0) {
                removeOnce();
            } else {
                heroImg.addEventListener('load', removeOnce);
                heroImg.addEventListener('error', removeOnce);
            }
        } else if (document.readyState === 'interactive' || document.readyState === 'complete') {
            removeOnce();
        } else {
            document.addEventListener('DOMContentLoaded', removeOnce);
        }

        // Safety fallback so the skeleton never gets stuck
        setTimeout(removeOnce, 1500);
    })();
    </script>
    <?php
});
