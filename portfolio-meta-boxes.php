<?php
/**
 * Portfolio Meta Boxes
 * Custom fields for Portfolio CPT
 */

function topup_portfolio_meta_boxes() {
    add_meta_box(
        'topup_portfolio_details',
        'Portfolio Details',
        'topup_portfolio_meta_box_callback',
        'portfolio',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'topup_portfolio_meta_boxes' );


function topup_portfolio_meta_box_callback( $post ) {
    wp_nonce_field( 'topup_portfolio_save', 'topup_portfolio_nonce' );

    $category_label  = get_post_meta( $post->ID, '_portfolio_category_label',    true );
    $short_desc      = get_post_meta( $post->ID, '_portfolio_short_desc',        true );
    $stat1_value     = get_post_meta( $post->ID, '_portfolio_stat1_value',       true );
    $stat1_label     = get_post_meta( $post->ID, '_portfolio_stat1_label',       true );
    $stat1_icon      = get_post_meta( $post->ID, '_portfolio_stat1_icon',        true ) ?: 'dashicons-chart-line';
    $stat1_color     = get_post_meta( $post->ID, '_portfolio_stat1_color',       true ) ?: '#2196f3';
    $stat2_value     = get_post_meta( $post->ID, '_portfolio_stat2_value',       true );
    $stat2_label     = get_post_meta( $post->ID, '_portfolio_stat2_label',       true );
    $stat2_icon      = get_post_meta( $post->ID, '_portfolio_stat2_icon',        true ) ?: 'dashicons-groups';
    $stat2_color     = get_post_meta( $post->ID, '_portfolio_stat2_color',       true ) ?: '#4caf50';
    $stat3_value     = get_post_meta( $post->ID, '_portfolio_stat3_value',       true );
    $stat3_label     = get_post_meta( $post->ID, '_portfolio_stat3_label',       true );
    $stat3_icon      = get_post_meta( $post->ID, '_portfolio_stat3_icon',        true ) ?: 'dashicons-superhero';
    $stat3_color     = get_post_meta( $post->ID, '_portfolio_stat3_color',       true ) ?: '#f44336';
    $view_projects   = get_post_meta( $post->ID, '_portfolio_view_projects_url', true );
    $live_preview    = get_post_meta( $post->ID, '_portfolio_live_preview_url',  true );

    $dashicons = array(
        'dashicons-chart-line'     => 'Chart Line',
        'dashicons-chart-bar'      => 'Chart Bar',
        'dashicons-chart-pie'      => 'Chart Pie',
        'dashicons-chart-area'     => 'Chart Area',
        'dashicons-analytics'      => 'Analytics',
        'dashicons-groups'         => 'Groups',
        'dashicons-businessperson' => 'Businessperson',
        'dashicons-businessman'    => 'Businessman',
        'dashicons-admin-users'    => 'Users',
        'dashicons-share'          => 'Share',
        'dashicons-networking'     => 'Networking',
        'dashicons-superhero'      => 'Superhero',
        'dashicons-awards'         => 'Awards',
        'dashicons-star-filled'    => 'Star',
        'dashicons-yes-alt'        => 'Success Check',
        'dashicons-thumbs-up'      => 'Thumbs Up',
        'dashicons-flag'           => 'Flag',
        'dashicons-money-alt'      => 'Money',
        'dashicons-cart'           => 'Cart',
        'dashicons-products'       => 'Products',
        'dashicons-store'          => 'Store',
        'dashicons-admin-site'     => 'Website',
        'dashicons-desktop'        => 'Desktop',
        'dashicons-smartphone'     => 'Mobile',
        'dashicons-performance'    => 'Performance',
        'dashicons-megaphone'      => 'Megaphone',
        'dashicons-email'          => 'Email',
        'dashicons-search'         => 'Search/SEO',
        'dashicons-visibility'     => 'Visibility',
        'dashicons-camera'         => 'Camera',
    );

    $color_presets = array(
        '#2196f3' => 'Blue',
        '#4caf50' => 'Green',
        '#f44336' => 'Red',
        '#ff9800' => 'Orange',
        '#9c27b0' => 'Purple',
        '#00bcd4' => 'Cyan',
        '#e91e63' => 'Pink',
        '#607d8b' => 'Grey',
    );
    ?>
    <style>
        .topup-meta-wrap { padding: 10px 0; }
        .topup-section-title {
            font-size: 12px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.6px; color: #2271b1;
            border-bottom: 2px solid #2271b1;
            padding-bottom: 5px; margin: 20px 0 14px;
        }
        .topup-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px; }
        .topup-field { display: flex; flex-direction: column; gap: 5px; }
        .topup-field label { font-size: 12px; font-weight: 600; color: #50575e; }
        .topup-field input[type="text"],
        .topup-field input[type="url"],
        .topup-field select { padding: 7px 10px; border: 1px solid #8c8f94; border-radius: 4px; font-size: 13px; width: 100%; }
        .topup-stat-box { background: #f6f7f7; border: 1px solid #dcdcde; border-radius: 8px; padding: 14px; margin-bottom: 14px; }
        .topup-stat-box-title { font-size: 12px; font-weight: 700; text-transform: uppercase; color: #1d2327; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }
        .topup-icon-preview { width: 36px; height: 36px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: #fff; }
        .topup-icon-preview .dashicons { font-size: 20px; width: 20px; height: 20px; line-height: 1; }
        .topup-color-swatches { display: flex; gap: 7px; flex-wrap: wrap; align-items: center; margin-top: 4px; }
        .topup-color-swatch { width: 24px; height: 24px; border-radius: 50%; cursor: pointer; border: 2px solid transparent; transition: transform 0.15s, border-color 0.15s; flex-shrink: 0; }
        .topup-color-swatch:hover { transform: scale(1.2); }
        .topup-color-swatch.active { border-color: #1d2327; transform: scale(1.1); }
        .topup-color-input { width: 40px !important; height: 28px; padding: 2px 3px !important; border-radius: 4px; cursor: pointer; }
    </style>

    <div class="topup-meta-wrap">
        <p class="topup-section-title">Category Badge</p>
        <div class="topup-field" style="margin-bottom:14px;">
            <label>Badge Text</label>
            <input type="text" name="portfolio_category_label"
                   value="<?php echo esc_attr( $category_label ); ?>"
                   placeholder="e.g. Website Design & Development" />
        </div>

        <div class="topup-field" style="margin-bottom:14px;">
            <label>Short Description (card ke andar show hogi)</label>
            <textarea name="portfolio_short_desc" rows="3"
                      style="width:100%;padding:7px 10px;border:1px solid #8c8f94;border-radius:4px;font-size:13px;resize:vertical;"
                      placeholder="e.g. We analyze your website, SEO, and ads..."><?php echo esc_textarea( $short_desc ); ?></textarea>
        </div>

        <p class="topup-section-title">Statistics</p>

        <?php
        $stats = array(
            1 => array( 'value' => $stat1_value, 'label' => $stat1_label, 'icon' => $stat1_icon, 'color' => $stat1_color, 'default_label' => 'Traffic Increase' ),
            2 => array( 'value' => $stat2_value, 'label' => $stat2_label, 'icon' => $stat2_icon, 'color' => $stat2_color, 'default_label' => 'Leads' ),
            3 => array( 'value' => $stat3_value, 'label' => $stat3_label, 'icon' => $stat3_icon, 'color' => $stat3_color, 'default_label' => 'Conversion' ),
        );
        foreach ( $stats as $n => $s ) : ?>
        <div class="topup-stat-box">
            <div class="topup-stat-box-title">
                <span class="topup-icon-preview" id="icon-preview-<?php echo $n; ?>" style="background:<?php echo esc_attr( $s['color'] ); ?>;">
                    <span class="dashicons <?php echo esc_attr( $s['icon'] ); ?>"></span>
                </span>
                Stat <?php echo $n; ?>
            </div>
            <div class="topup-field-row">
                <div class="topup-field">
                    <label>Value</label>
                    <input type="text" name="portfolio_stat<?php echo $n; ?>_value"
                           value="<?php echo esc_attr( $s['value'] ); ?>" placeholder="e.g. + 180 %" />
                </div>
                <div class="topup-field">
                    <label>Label</label>
                    <input type="text" name="portfolio_stat<?php echo $n; ?>_label"
                           value="<?php echo esc_attr( $s['label'] ); ?>" placeholder="<?php echo esc_attr( $s['default_label'] ); ?>" />
                </div>
            </div>
            <div class="topup-field-row">
                <div class="topup-field">
                    <label>Icon</label>
                    <select name="portfolio_stat<?php echo $n; ?>_icon"
                            id="icon-select-<?php echo $n; ?>"
                            onchange="topupUpdateIcon(<?php echo $n; ?>)">
                        <?php foreach ( $dashicons as $icon_class => $icon_name ) : ?>
                            <option value="<?php echo esc_attr( $icon_class ); ?>" <?php selected( $s['icon'], $icon_class ); ?>>
                                <?php echo esc_html( $icon_name ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="topup-field">
                    <label>Icon Color</label>
                    <div class="topup-color-swatches" id="swatches-<?php echo $n; ?>">
                        <?php foreach ( $color_presets as $hex => $name ) : ?>
                            <div class="topup-color-swatch <?php echo ( $s['color'] === $hex ) ? 'active' : ''; ?>"
                                 style="background:<?php echo esc_attr( $hex ); ?>;" title="<?php echo esc_attr( $name ); ?>"
                                 onclick="topupSetColor(<?php echo $n; ?>, '<?php echo esc_js( $hex ); ?>', this)"></div>
                        <?php endforeach; ?>
                        <input type="color" class="topup-color-input"
                               value="<?php echo esc_attr( $s['color'] ); ?>"
                               onchange="topupSetColor(<?php echo $n; ?>, this.value, null)" title="Custom color" />
                    </div>
                    <input type="hidden" name="portfolio_stat<?php echo $n; ?>_color"
                           id="color-input-<?php echo $n; ?>" value="<?php echo esc_attr( $s['color'] ); ?>" />
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <p class="topup-section-title">Button URLs</p>
        <div class="topup-field-row">
            <div class="topup-field">
                <label>→ View Projects URL</label>
                <input type="url" name="portfolio_view_projects_url"
                       value="<?php echo esc_url( $view_projects ); ?>" placeholder="https://example.com" />
            </div>
            <div class="topup-field">
                <label>👁 Live Preview URL</label>
                <input type="url" name="portfolio_live_preview_url"
                       value="<?php echo esc_url( $live_preview ); ?>" placeholder="https://client-site.com" />
            </div>
        </div>
    </div>

    <script>
    function topupUpdateIcon(n) {
        var sel  = document.getElementById('icon-select-' + n);
        var prev = document.getElementById('icon-preview-' + n);
        prev.innerHTML = '<span class="dashicons ' + sel.value + '"></span>';
    }
    function topupSetColor(n, hex, el) {
        document.getElementById('color-input-' + n).value = hex;
        document.getElementById('icon-preview-' + n).style.background = hex;
        var swatches = document.querySelectorAll('#swatches-' + n + ' .topup-color-swatch');
        swatches.forEach(function(s){ s.classList.remove('active'); });
        if (el) el.classList.add('active');
    }
    </script>
    <?php
}


function topup_portfolio_save_meta( $post_id ) {
    if ( ! isset( $_POST['topup_portfolio_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['topup_portfolio_nonce'], 'topup_portfolio_save' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;
    if ( ! current_user_can( 'edit_post', $post_id ) ) return;

    $text_fields = array(
        'portfolio_category_label' => '_portfolio_category_label',
        'portfolio_short_desc'     => '_portfolio_short_desc',
        'portfolio_stat1_value'    => '_portfolio_stat1_value',
        'portfolio_stat1_label'    => '_portfolio_stat1_label',
        'portfolio_stat1_icon'     => '_portfolio_stat1_icon',
        'portfolio_stat1_color'    => '_portfolio_stat1_color',
        'portfolio_stat2_value'    => '_portfolio_stat2_value',
        'portfolio_stat2_label'    => '_portfolio_stat2_label',
        'portfolio_stat2_icon'     => '_portfolio_stat2_icon',
        'portfolio_stat2_color'    => '_portfolio_stat2_color',
        'portfolio_stat3_value'    => '_portfolio_stat3_value',
        'portfolio_stat3_label'    => '_portfolio_stat3_label',
        'portfolio_stat3_icon'     => '_portfolio_stat3_icon',
        'portfolio_stat3_color'    => '_portfolio_stat3_color',
    );
    foreach ( $text_fields as $post_key => $meta_key ) {
        if ( isset( $_POST[ $post_key ] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_text_field( $_POST[ $post_key ] ) );
        }
    }
    $url_fields = array(
        'portfolio_view_projects_url' => '_portfolio_view_projects_url',
        'portfolio_live_preview_url'  => '_portfolio_live_preview_url',
    );
    foreach ( $url_fields as $post_key => $meta_key ) {
        if ( isset( $_POST[ $post_key ] ) ) {
            $clean_url = trim( wp_unslash( $_POST[ $post_key ] ) );
            if ( '' === $clean_url ) {
                delete_post_meta( $post_id, $meta_key );
            } else {
                update_post_meta( $post_id, $meta_key, esc_url_raw( $clean_url ) );
            }
        }
    }
}
add_action( 'save_post_portfolio', 'topup_portfolio_save_meta' );