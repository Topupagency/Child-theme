<?php
/**
 * Portfolio Shortcodes
 * Usage: [topup_portfolio] or [topup_portfolio count="5" category="seo"]
 */

function topup_portfolio_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'count'    => -1,
        'category' => '',
    ), $atts, 'topup_portfolio' );

    $args = array(
        'post_type'      => 'portfolio',
        'posts_per_page' => intval( $atts['count'] ),
        'post_status'    => 'publish',
    );

    if ( ! empty( $atts['category'] ) ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'portfolio_category',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $atts['category'] ),
            ),
        );
    }

    $query = new WP_Query( $args );

    if ( ! $query->have_posts() ) {
        return '<p class="topup-no-portfolio">No portfolio items found.</p>';
    }

    ob_start();

    // ── Inline CSS (loads once) ──────────────────────────────────────────────
    static $css_loaded = false;
    if ( ! $css_loaded ) {
        $css_loaded = true;
        ?>
        <style>
        /* ── Portfolio Wrapper ─────────────────────────────── */
        .topup-portfolio-list {
            display: flex;
            flex-direction: column;
            gap: 28px;
            padding: 20px 0;
        }

        /* ── Card ──────────────────────────────────────────── */
        .topup-portfolio-card {
            display: flex;
            align-items: center;
            gap: 32px;
            background: #ffffff;
            border: 1px solid #e8ecf0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.06);
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }
        .topup-portfolio-card:hover {
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            transform: translateY(-2px);
        }

        /* ── Left: Image ───────────────────────────────────── */
        .topup-portfolio-image {
            flex: 0 0 50%;
            max-width: 50%;
        }
        .topup-portfolio-image img {
            width: 100%;
            height: auto;
            border-radius: 10px;
            display: block;
            object-fit: cover;
        }
        .topup-portfolio-image-placeholder {
            width: 100%;
            height: 220px;
            background: linear-gradient(135deg, #e8f4fd 0%, #c3dff7 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2271b1;
            font-size: 48px;
        }

        /* ── Right: Content ────────────────────────────────── */
        .topup-portfolio-content {
            flex: 1;
            min-width: 0;
        }

        /* Category Badge */
        .topup-portfolio-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            border: 1.5px solid #2196f3;
            color: #2196f3;
            border-radius: 50px;
            padding: 5px 14px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 14px;
            background: transparent;
        }
        .topup-portfolio-badge svg {
            flex-shrink: 0;
        }

        /* Title */
        .topup-portfolio-title {
            font-size: 24px;
            font-weight: 700;
            color: #1a1a2e;
            margin: 0 0 10px 0;
            line-height: 1.3;
        }

        /* Description */
        .topup-portfolio-desc {
            font-size: 15px;
            color: #555f70;
            line-height: 1.65;
            margin: 0 0 20px 0;
        }

        /* Stats Row */
        .topup-portfolio-stats {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }
        .topup-stat-item {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f4f8fc;
            border-radius: 10px;
            padding: 10px 14px;
            flex: 1;
        }
        .topup-stat-icon {
            font-size: 22px;
            flex-shrink: 0;
        }
        .topup-stat-text {
            display: flex;
            flex-direction: column;
        }
        .topup-stat-value {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a2e;
            line-height: 1.2;
        }
        .topup-stat-label {
            font-size: 11px;
            color: #7a8599;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* Buttons */
        .topup-portfolio-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .topup-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #2196f3;
            color: #fff !important;
            text-decoration: none !important;
            border-radius: 8px;
            padding: 12px 24px;
            font-size: 15px;
            font-weight: 600;
            transition: background 0.25s ease, transform 0.2s ease;
        }
        .topup-btn-primary:hover {
            background: #1769cc;
            transform: translateX(2px);
        }
        .topup-btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            color: #2196f3 !important;
            text-decoration: none !important;
            border: 2px solid #2196f3;
            border-radius: 8px;
            padding: 12px 24px;
            font-size: 15px;
            font-weight: 600;
            transition: background 0.25s ease, color 0.25s ease;
        }
        .topup-btn-secondary:hover {
            background: #2196f3;
            color: #fff !important;
        }

        /* ── Responsive ────────────────────────────────────── */
        @media ( max-width: 768px ) {
            .topup-portfolio-card {
                flex-direction: column;
                gap: 20px;
                padding: 20px;
            }
            .topup-portfolio-image {
                flex: 0 0 auto;
                max-width: 100%;
                width: 100%;
            }
            .topup-portfolio-stats {
                flex-wrap: wrap;
            }
            .topup-stat-item {
                flex: 0 0 calc(50% - 6px);
            }
            .topup-portfolio-title {
                font-size: 20px;
            }
        }
        @media ( max-width: 480px ) {
            .topup-stat-item {
                flex: 0 0 100%;
            }
            .topup-portfolio-buttons {
                flex-direction: column;
            }
            .topup-btn-primary,
            .topup-btn-secondary {
                text-align: center;
                justify-content: center;
            }
        }
        </style>
        <?php
    }
    // ── End CSS ──────────────────────────────────────────────────────────────

    echo '<div class="topup-portfolio-list">';

    while ( $query->have_posts() ) :
        $query->the_post();

        $post_id        = get_the_ID();
        $category_label = get_post_meta( $post_id, '_portfolio_category_label',   true );
        $stat1_value    = get_post_meta( $post_id, '_portfolio_stat1_value',      true );
        $stat1_label    = get_post_meta( $post_id, '_portfolio_stat1_label',      true );
        $stat2_value    = get_post_meta( $post_id, '_portfolio_stat2_value',      true );
        $stat2_label    = get_post_meta( $post_id, '_portfolio_stat2_label',      true );
        $stat3_value    = get_post_meta( $post_id, '_portfolio_stat3_value',      true );
        $stat3_label    = get_post_meta( $post_id, '_portfolio_stat3_label',      true );
        $view_projects  = get_post_meta( $post_id, '_portfolio_view_projects_url', true );
        $view_projects  = $view_projects ? trim( $view_projects ) : get_permalink( $post_id );
        $live_preview   = get_post_meta( $post_id, '_portfolio_live_preview_url',  true );

        // Stat icons
        $stat_icons = array(
            '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17" stroke="#2196f3" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/><polyline points="16 7 22 7 22 13" stroke="#2196f3" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
            '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z" stroke="#4caf50" stroke-width="2" fill="none"/><path d="M12 6v6l4 2" stroke="#4caf50" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="12" r="3" fill="#4caf50"/></svg>',
            '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="#f44336" stroke-width="2"/><line x1="12" y1="8" x2="12" y2="12" stroke="#f44336" stroke-width="2.5" stroke-linecap="round"/><circle cx="12" cy="16" r="1.5" fill="#f44336"/></svg>',
        );

        ?>
        <div class="topup-portfolio-card">

            <!-- Left: Featured Image -->
            <div class="topup-portfolio-image">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'large', array( 'alt' => esc_attr( get_the_title() ) ) ); ?>
                <?php else : ?>
                    <div class="topup-portfolio-image-placeholder">
                        <svg width="60" height="60" fill="none" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <rect x="3" y="3" width="18" height="18" rx="3" stroke="#2196f3" stroke-width="1.5"/>
                            <circle cx="8.5" cy="8.5" r="1.5" fill="#2196f3"/>
                            <path d="M21 15l-5-5L5 21" stroke="#2196f3" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right: Content -->
            <div class="topup-portfolio-content">

                <!-- Category Badge -->
                <?php if ( ! empty( $category_label ) ) : ?>
                    <div class="topup-portfolio-badge">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="3" width="20" height="14" rx="2" stroke="#2196f3" stroke-width="2"/>
                            <path d="M8 21h8M12 17v4" stroke="#2196f3" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        <?php echo esc_html( $category_label ); ?>
                    </div>
                <?php endif; ?>

                <!-- Title -->
                <h3 class="topup-portfolio-title"><?php the_title(); ?></h3>

                <!-- Description (excerpt) -->
                <?php if ( has_excerpt() || get_the_content() ) : ?>
                    <p class="topup-portfolio-desc">
                        <?php echo wp_trim_words( get_the_excerpt() ?: get_the_content(), 25, '...' ); ?>
                    </p>
                <?php endif; ?>

                <!-- Stats -->
                <?php if ( $stat1_value || $stat2_value || $stat3_value ) : ?>
                    <div class="topup-portfolio-stats">

                        <?php if ( $stat1_value ) : ?>
                            <div class="topup-stat-item">
                                <span class="topup-stat-icon"><?php echo $stat_icons[0]; ?></span>
                                <div class="topup-stat-text">
                                    <span class="topup-stat-value"><?php echo esc_html( $stat1_value ); ?></span>
                                    <span class="topup-stat-label"><?php echo esc_html( $stat1_label ?: 'Traffic Increase' ); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ( $stat2_value ) : ?>
                            <div class="topup-stat-item">
                                <span class="topup-stat-icon"><?php echo $stat_icons[1]; ?></span>
                                <div class="topup-stat-text">
                                    <span class="topup-stat-value"><?php echo esc_html( $stat2_value ); ?></span>
                                    <span class="topup-stat-label"><?php echo esc_html( $stat2_label ?: 'Leads' ); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ( $stat3_value ) : ?>
                            <div class="topup-stat-item">
                                <span class="topup-stat-icon"><?php echo $stat_icons[2]; ?></span>
                                <div class="topup-stat-text">
                                    <span class="topup-stat-value"><?php echo esc_html( $stat3_value ); ?></span>
                                    <span class="topup-stat-label"><?php echo esc_html( $stat3_label ?: 'Conversion' ); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>
                <?php endif; ?>

                <!-- Buttons -->
                <div class="topup-portfolio-buttons">
                    <?php if ( ! empty( $view_projects ) ) : ?>
                        <a href="<?php echo esc_url( $view_projects ); ?>" class="topup-btn-primary" target="_blank" rel="nofollow noopener noreferrer">
                            <span>→</span> View Projects
                        </a>
                    <?php endif; ?>

                    <?php if ( ! empty( $live_preview ) ) : ?>
                        <a href="<?php echo esc_url( $live_preview ); ?>" class="topup-btn-secondary" target="_blank" rel="nofollow noopener noreferrer">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                                <circle cx="12" cy="12" r="3" fill="currentColor"/>
                                <line x1="12" y1="2" x2="12" y2="5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <line x1="12" y1="19" x2="12" y2="22" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <line x1="2" y1="12" x2="5" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                <line x1="19" y1="12" x2="22" y2="12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            Live Preview
                        </a>
                    <?php endif; ?>
                </div>

            </div><!-- .topup-portfolio-content -->
        </div><!-- .topup-portfolio-card -->
        <?php

    endwhile;
    wp_reset_postdata();

    echo '</div><!-- .topup-portfolio-list -->';

    return ob_get_clean();
}
add_shortcode( 'topup_portfolio', 'topup_portfolio_shortcode' );


/**
 * Portfolio Grid Shortcode
 * Usage: [topup_portfolio_grid]
 *        [topup_portfolio_grid count="3" columns="3" category="seo"]
 */
function topup_portfolio_grid_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'count'    => 3,
        'columns'  => 3,
        'category' => '',
    ), $atts, 'topup_portfolio_grid' );

    $args = array(
        'post_type'      => 'portfolio',
        'posts_per_page' => intval( $atts['count'] ),
        'post_status'    => 'publish',
        'orderby'        => 'date',
        'order'          => 'DESC',
    );

    if ( ! empty( $atts['category'] ) ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'portfolio_category',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $atts['category'] ),
            ),
        );
    }

    $query = new WP_Query( $args );

    if ( ! $query->have_posts() ) {
        return '<p class="topup-no-portfolio">No portfolio items found.</p>';
    }

    $cols = intval( $atts['columns'] );
    if ( $cols < 1 || $cols > 4 ) $cols = 3;

    ob_start();

    static $grid_css_loaded = false;
    if ( ! $grid_css_loaded ) {
        $grid_css_loaded = true;
        ?>
        <style>
        .topup-pg-grid {
            display: grid;
            grid-template-columns: repeat(<?php echo $cols; ?>, 1fr);
            gap: 24px;
            padding: 10px 0;
        }
        /* Card */
        .topup-pg-card {
            background: #fff;
            border: 1px solid #e8ecf0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            transition: box-shadow 0.3s, transform 0.3s;
            display: flex;
            flex-direction: column;
        }
        .topup-pg-card:hover {
            box-shadow: 0 8px 28px rgba(0,0,0,0.12);
            transform: translateY(-4px);
        }
        /* Image */
        .topup-pg-image {
            width: 100%;
            aspect-ratio: 16/10;
            overflow: hidden;
            position: relative;
        }
        .topup-pg-image img {
            width: 100%; height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }
        .topup-pg-card:hover .topup-pg-image img {
            transform: scale(1.05);
        }
        .topup-pg-img-placeholder {
            width: 100%; height: 100%;
            background: linear-gradient(135deg,#e8f4fd,#c3dff7);
            display: flex; align-items: center; justify-content: center;
        }
        /* Badge overlay */
        .topup-pg-badge {
            position: absolute;
            top: 12px; left: 12px;
            background: rgba(255,255,255,0.92);
            color: #2196f3;
            border: 1px solid #2196f3;
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 11px;
            font-weight: 500;
            backdrop-filter: blur(4px);
        }
        /* Content */
        .topup-pg-content {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .topup-pg-title {
            font-size: 16px;
            font-weight: 700;
            color: #1a1a2e;
            margin: 0 0 8px;
            line-height: 1.3;
        }
        .topup-pg-title a { color: inherit; text-decoration: none; }
        .topup-pg-title a:hover { color: #2196f3; }
        .topup-pg-desc {
            font-size: 13px;
            color: #7a8599;
            line-height: 1.5;
            margin: 0 0 14px;
            flex: 1;
        }
        /* Stats */
        .topup-pg-stats {
            display: flex;
            gap: 6px;
            margin-bottom: 14px;
        }
        .topup-pg-stat {
            display: flex;
            align-items: center;
            gap: 5px;
            background: #f4f8fc;
            border-radius: 6px;
            padding: 6px 8px;
            flex: 1;
        }
        .topup-pg-stat-icon {
            width: 24px; height: 24px; border-radius: 5px;
            display: flex; align-items: center; justify-content: center;
            color: #fff; flex-shrink: 0;
        }
        .topup-pg-stat-icon .dashicons { font-size: 14px; width: 14px; height: 14px; line-height: 1; }
        .topup-pg-stat-text { display: flex; flex-direction: column; }
        .topup-pg-stat-value { font-size: 12px; font-weight: 700; color: #1a1a2e; line-height: 1.1; }
        .topup-pg-stat-label { font-size: 9px; color: #7a8599; font-weight: 600; text-transform: uppercase; letter-spacing: 0.3px; }
        /* Buttons */
        .topup-pg-buttons { display: flex; gap: 8px; }
        .topup-pg-btn-primary {
            flex: 1; text-align: center;
            display: inline-flex; align-items: center; justify-content: center; gap: 5px;
            background: #2196f3; color: #fff !important;
            text-decoration: none !important;
            border-radius: 7px; padding: 9px 12px;
            font-size: 12px; font-weight: 600;
            transition: background 0.2s;
        }
        .topup-pg-btn-primary:hover { background: #1769cc; }
        .topup-pg-btn-secondary {
            display: inline-flex; align-items: center; justify-content: center;
            background: transparent; color: #2196f3 !important;
            text-decoration: none !important;
            border: 1.5px solid #2196f3;
            border-radius: 7px; padding: 9px 12px;
            font-size: 12px; font-weight: 600;
            transition: background 0.2s, color 0.2s;
        }
        .topup-pg-btn-secondary:hover { background: #2196f3; color: #fff !important; }
        /* Responsive */
        @media (max-width: 900px) {
            .topup-pg-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 540px) {
            .topup-pg-grid { grid-template-columns: 1fr; }
        }
        </style>
        <?php
    }

    echo '<div class="topup-pg-grid">';

    while ( $query->have_posts() ) :
        $query->the_post();
        $pid            = get_the_ID();
        $category_label = get_post_meta( $pid, '_portfolio_category_label',    true );
        $short_desc     = get_post_meta( $pid, '_portfolio_short_desc',        true );
        $stat1_value    = get_post_meta( $pid, '_portfolio_stat1_value',       true );
        $stat1_label    = get_post_meta( $pid, '_portfolio_stat1_label',       true );
        $stat1_icon     = get_post_meta( $pid, '_portfolio_stat1_icon',        true ) ?: 'dashicons-chart-line';
        $stat1_color    = get_post_meta( $pid, '_portfolio_stat1_color',       true ) ?: '#2196f3';
        $stat2_value    = get_post_meta( $pid, '_portfolio_stat2_value',       true );
        $stat2_label    = get_post_meta( $pid, '_portfolio_stat2_label',       true );
        $stat2_icon     = get_post_meta( $pid, '_portfolio_stat2_icon',        true ) ?: 'dashicons-groups';
        $stat2_color    = get_post_meta( $pid, '_portfolio_stat2_color',       true ) ?: '#4caf50';
        $stat3_value    = get_post_meta( $pid, '_portfolio_stat3_value',       true );
        $stat3_label    = get_post_meta( $pid, '_portfolio_stat3_label',       true );
        $stat3_icon     = get_post_meta( $pid, '_portfolio_stat3_icon',        true ) ?: 'dashicons-superhero';
        $stat3_color    = get_post_meta( $pid, '_portfolio_stat3_color',       true ) ?: '#f44336';
        $view_projects  = get_post_meta( $pid, '_portfolio_view_projects_url', true );
        $view_projects  = $view_projects ? trim( $view_projects ) : get_permalink( $pid );
        $live_preview   = get_post_meta( $pid, '_portfolio_live_preview_url',  true );
        $stats_data     = array(
            array( 'value' => $stat1_value, 'label' => $stat1_label ?: 'Traffic', 'icon' => $stat1_icon, 'color' => $stat1_color ),
            array( 'value' => $stat2_value, 'label' => $stat2_label ?: 'Leads',   'icon' => $stat2_icon, 'color' => $stat2_color ),
            array( 'value' => $stat3_value, 'label' => $stat3_label ?: 'Conv.',   'icon' => $stat3_icon, 'color' => $stat3_color ),
        );
        ?>
        <div class="topup-pg-card">

            <div class="topup-pg-image">
                <?php if ( has_post_thumbnail() ) : ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail( 'medium_large', array( 'alt' => esc_attr( get_the_title() ) ) ); ?>
                    </a>
                <?php else : ?>
                    <a href="<?php the_permalink(); ?>">
                        <div class="topup-pg-img-placeholder">
                            <span class="dashicons dashicons-format-image" style="font-size:40px;color:#2196f3;"></span>
                        </div>
                    </a>
                <?php endif; ?>
                <?php if ( $category_label ) : ?>
                    <div class="topup-pg-badge"><?php echo esc_html( $category_label ); ?></div>
                <?php endif; ?>
            </div>

            <div class="topup-pg-content">
                <h3 class="topup-pg-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>

                <?php if ( $short_desc ) : ?>
                    <p class="topup-pg-desc"><?php echo esc_html( wp_trim_words( $short_desc, 15, '...' ) ); ?></p>
                <?php endif; ?>

                <?php $has_stats = array_filter( $stats_data, fn($s) => ! empty( $s['value'] ) ); ?>
                <?php if ( $has_stats ) : ?>
                <div class="topup-pg-stats">
                    <?php foreach ( $stats_data as $st ) :
                        if ( ! $st['value'] ) continue; ?>
                    <div class="topup-pg-stat">
                        <div class="topup-pg-stat-icon" style="background:<?php echo esc_attr( $st['color'] ); ?>;">
                            <span class="dashicons <?php echo esc_attr( $st['icon'] ); ?>"></span>
                        </div>
                        <div class="topup-pg-stat-text">
                            <span class="topup-pg-stat-value"><?php echo esc_html( $st['value'] ); ?></span>
                            <span class="topup-pg-stat-label"><?php echo esc_html( $st['label'] ); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="topup-pg-buttons">
                    <?php if ( $view_projects ) : ?>
                    <a href="<?php echo esc_url( $view_projects ); ?>" class="topup-pg-btn-primary" target="_blank" rel="nofollow noopener noreferrer">
                        → View Projects
                    </a>
                    <?php endif; ?>
                    <?php if ( $live_preview ) : ?>
                    <a href="<?php echo esc_url( $live_preview ); ?>" class="topup-pg-btn-secondary" target="_blank" rel="nofollow noopener noreferrer">
                        <span class="dashicons dashicons-visibility" style="font-size:13px;width:13px;height:13px;line-height:1;"></span>
                    </a>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    <?php endwhile;
    wp_reset_postdata();

    echo '</div>';

    return ob_get_clean();
}
add_shortcode( 'topup_portfolio_grid', 'topup_portfolio_grid_shortcode' );