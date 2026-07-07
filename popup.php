<?php
/**
 * Popup Functions
 * Topup Agency
 *
 * On-demand loading: popup HTML/CSS/JS load only on first
 * click of any ".open-audit-popup" trigger, anywhere on the
 * site (header, footer, any page). Nothing extra is enqueued
 * or rendered on pages where the popup is never opened.
 */

if (!defined('ABSPATH')) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Popup HTML (returned as string, used by AJAX handler)
|--------------------------------------------------------------------------
*/

function topup_get_audit_popup_html()
{
    ob_start();
?>
<div id="ta-overlay" onclick="if(event.target===this)taClose()">

    <div id="ta-modal">

        <button id="ta-close" onclick="taClose()">✕</button>

        <div class="ta-logo">
            ✦ TOPUP AGENCY
        </div>

        <h2>Get Your Free Audit</h2>

        <p class="ta-sub">
            We'll analyze your website, SEO & ads and show you exactly what's stopping your growth.
        </p>

        <div id="ta-form-wrap">

            <form id="ta-form">

                <input type="hidden" name="access_key" value="2d56e580-ea44-4c93-a442-5d6cb3f2ac00">

                <input type="hidden" name="subject" value="New Free Audit Request">

                <input type="hidden" name="from_name" value="Topup Agency">

                <div class="ta-row">

                    <div class="ta-field">

                        <label>Full Name *</label>

                        <input
                            type="text"
                            name="name"
                            placeholder="Ahmed Khan"
                            required>

                    </div>

                    <div class="ta-field">

                        <label>Phone *</label>

                        <input
                            type="tel"
                            name="phone"
                            placeholder="+92 300 0000000"
                            required>

                    </div>

                </div>

                <div class="ta-field">

                    <label>Email *</label>

                    <input
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        required>

                </div>

                <div class="ta-field">

                    <label>Website *</label>

                    <input
                        type="url"
                        name="website"
                        placeholder="https://example.com"
                        required>

                </div>

                <div class="ta-field">

                    <label>Message</label>

                    <textarea
                        name="message"
                        placeholder="Tell us about your business..."></textarea>

                </div>

                <button
                    id="ta-btn"
                    type="button"
                    onclick="taSubmit()">

                    🚀 Request Free Audit

                </button>

                <p class="ta-note">
                    🔒 No spam. We reply within 24 hours.
                </p>

            </form>

        </div>

        <div id="ta-success">

            <div class="ta-check">✅</div>

            <h3>Request Received!</h3>

            <p>
                Thanks! We'll review your website and get back to you within
                <strong>24 hours.</strong>
            </p>

        </div>

    </div>

</div>
<?php
    return ob_get_clean();
}

/*
|--------------------------------------------------------------------------
| AJAX Handler — returns popup HTML on demand
|--------------------------------------------------------------------------
*/

function topup_ajax_get_audit_popup()
{
    wp_send_json_success([
        'html' => topup_get_audit_popup_html(),
    ]);
}

add_action('wp_ajax_topup_get_audit_popup', 'topup_ajax_get_audit_popup');
add_action('wp_ajax_nopriv_topup_get_audit_popup', 'topup_ajax_get_audit_popup');

/*
|--------------------------------------------------------------------------
| Lightweight Trigger Script (loaded on every page, ~0.6KB)
|--------------------------------------------------------------------------
| Listens for a click on any ".open-audit-popup" element. On the
| FIRST click ever (per page load), it fetches the popup HTML via
| AJAX and loads popup.css / popup.js dynamically. On every click
| after that, it just opens the already-loaded popup instantly.
*/

add_action('wp_footer', function () {

    $ajax_url  = esc_url(admin_url('admin-ajax.php'));
    $css_url   = esc_url(get_stylesheet_directory_uri() . '/assets/css/popup.css');
    $js_url    = esc_url(get_stylesheet_directory_uri() . '/assets/js/popup.js');
    $css_ver   = file_exists(get_stylesheet_directory() . '/assets/css/popup.css') ? filemtime(get_stylesheet_directory() . '/assets/css/popup.css') : topup_theme_version();
    $js_ver    = file_exists(get_stylesheet_directory() . '/assets/js/popup.js') ? filemtime(get_stylesheet_directory() . '/assets/js/popup.js') : topup_theme_version();
    ?>
    <script>
    (function () {
        var loaded = false, loading = false, pendingOpen = false;

        function openWhenReady() {
            if (window.taOpen) {
                window.taOpen();
            } else {
                pendingOpen = true;
            }
        }

        function loadPopup() {
            if (loaded || loading) return;
            loading = true;

            fetch('<?php echo $ajax_url; ?>?action=topup_get_audit_popup')
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    if (!res || !res.success) return;

                    var wrap = document.createElement('div');
                    wrap.innerHTML = res.data.html;
                    document.body.appendChild(wrap);

                    var link = document.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = '<?php echo $css_url; ?>?ver=<?php echo $css_ver; ?>';
                    document.head.appendChild(link);

                    var script = document.createElement('script');
                    script.src = '<?php echo $js_url; ?>?ver=<?php echo $js_ver; ?>';
                    script.onload = function () {
                        loaded = true;
                        loading = false;
                        if (pendingOpen) {
                            pendingOpen = false;
                            openWhenReady();
                        }
                    };
                    document.body.appendChild(script);
                })
                .catch(function () {
                    loading = false;
                });
        }

        document.addEventListener('click', function (e) {
            var trigger = e.target.closest('.open-audit-popup');
            if (!trigger) return;
            e.preventDefault();

            if (loaded) {
                openWhenReady();
            } else {
                pendingOpen = true;
                loadPopup();
            }
        });
    })();
    </script>
    <?php
});
