<?php
/**
 * Single Portfolio Template
 */
get_header(); ?>

<?php while ( have_posts() ) : the_post();
    $pid            = get_the_ID();
    $category_label = get_post_meta( $pid, '_portfolio_category_label',    true );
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
    $desc           = get_post_meta( $pid, '_portfolio_short_desc', true );
?>

<style>
.topup-single-wrap {
    max-width: 1100px;
    margin: 48px auto;
    padding: 0 20px 60px;
}
/* Card */
.topup-pf-card {
    display: flex;
    align-items: center;
    gap: 40px;
    background: #fff;
    border: 1px solid #e8ecf0;
    border-radius: 20px;
    padding: 36px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.07);
}
/* Image */
.topup-pf-image {
    flex: 0 0 50%;
    max-width: 50%;
}
.topup-pf-image img {
    width: 100%;
    height: auto;
    border-radius: 14px;
    display: block;
    object-fit: cover;
}
.topup-pf-img-placeholder {
    width: 100%; height: 260px;
    background: linear-gradient(135deg,#e8f4fd,#c3dff7);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center;
}
/* Content */
.topup-pf-content { flex: 1; min-width: 0; }
/* Badge */
.topup-pf-badge {
    display: inline-flex; align-items: center; gap: 7px;
    border: 1.5px solid #2196f3; color: #2196f3;
    border-radius: 50px; padding: 6px 16px;
    font-size: 13px; font-weight: 500; margin-bottom: 16px;
    background: transparent; line-height: 1;
}
/* Title */
.topup-pf-title {
    font-size: 26px; font-weight: 700; color: #1a1a2e;
    margin: 0 0 12px; line-height: 1.3;
}
/* Desc */
.topup-pf-desc {
    font-size: 15px; color: #555f70;
    line-height: 1.7; margin: 0 0 24px;
}
/* Stats */
.topup-pf-stats { display: flex; gap: 12px; margin-bottom: 28px; }
.topup-pf-stat {
    display: flex; align-items: center; gap: 10px;
    background: #f4f8fc; border-radius: 10px;
    padding: 12px 14px; flex: 1;
}
.topup-pf-stat-icon {
    width: 38px; height: 38px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    color: #fff; flex-shrink: 0;
}
.topup-pf-stat-icon .dashicons {
    font-size: 20px; width: 20px; height: 20px; line-height: 1;
}
.topup-pf-stat-text { display: flex; flex-direction: column; }
.topup-pf-stat-value { font-size: 17px; font-weight: 700; color: #1a1a2e; line-height: 1.2; }
.topup-pf-stat-label { font-size: 11px; color: #7a8599; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px; margin-top: 2px; }
/* Buttons */
.topup-pf-buttons { display: flex; gap: 14px; flex-wrap: wrap; }
.topup-pf-btn-primary {
    display: inline-flex; align-items: center; gap: 8px;
    background: #2196f3; color: #fff !important;
    text-decoration: none !important;
    border-radius: 8px; padding: 13px 28px;
    font-size: 15px; font-weight: 600;
    transition: background 0.25s;
}
.topup-pf-btn-primary:hover { background: #1769cc; }
.topup-pf-btn-secondary {
    display: inline-flex; align-items: center; gap: 8px;
    background: transparent; color: #2196f3 !important;
    text-decoration: none !important;
    border: 2px solid #2196f3; border-radius: 8px;
    padding: 13px 28px; font-size: 15px; font-weight: 600;
    transition: background 0.25s, color 0.25s;
}
.topup-pf-btn-secondary:hover { background: #2196f3; color: #fff !important; }
/* Responsive */
@media (max-width: 860px) {
    .topup-pf-card { flex-direction: column; gap: 24px; padding: 24px; }
    .topup-pf-image { flex: 0 0 auto; max-width: 100%; width: 100%; }
    .topup-pf-title { font-size: 22px; }
}
/* Elementor extra content */
.topup-pf-extra-content {
    margin-top: 40px;
}
@media (max-width: 540px) {
    .topup-pf-stats { flex-wrap: wrap; }
    .topup-pf-stat  { flex: 0 0 calc(50% - 6px); }
    .topup-pf-buttons { flex-direction: column; }
    .topup-pf-btn-primary, .topup-pf-btn-secondary { justify-content: center; }
}
</style>

<div class="topup-single-wrap">
    <div class="topup-pf-card">

        <!-- Image -->
        <div class="topup-pf-image">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large', array( 'alt' => esc_attr( get_the_title() ) ) ); ?>
            <?php else : ?>
                <div class="topup-pf-img-placeholder">
                    <span class="dashicons dashicons-format-image" style="font-size:60px;color:#2196f3;"></span>
                </div>
            <?php endif; ?>
        </div>

        <!-- Content -->
        <div class="topup-pf-content">

            <?php if ( $category_label ) : ?>
            <div class="topup-pf-badge">
                <span class="dashicons dashicons-desktop" style="font-size:14px;width:14px;height:14px;line-height:1;"></span>
                <?php echo esc_html( $category_label ); ?>
            </div>
            <?php endif; ?>

            <h1 class="topup-pf-title"><?php the_title(); ?></h1>

            <?php if ( $desc ) : ?>
            <p class="topup-pf-desc"><?php echo wp_kses_post( $desc ); ?></p>
            <?php endif; ?>

            <?php if ( $stat1_value || $stat2_value || $stat3_value ) : ?>
            <div class="topup-pf-stats">
                <?php
                $stats_data = array(
                    array( 'value' => $stat1_value, 'label' => $stat1_label ?: 'Traffic Increase', 'icon' => $stat1_icon, 'color' => $stat1_color ),
                    array( 'value' => $stat2_value, 'label' => $stat2_label ?: 'Leads',            'icon' => $stat2_icon, 'color' => $stat2_color ),
                    array( 'value' => $stat3_value, 'label' => $stat3_label ?: 'Conversion',       'icon' => $stat3_icon, 'color' => $stat3_color ),
                );
                foreach ( $stats_data as $st ) :
                    if ( ! $st['value'] ) continue; ?>
                <div class="topup-pf-stat">
                    <div class="topup-pf-stat-icon" style="background:<?php echo esc_attr( $st['color'] ); ?>;">
                        <span class="dashicons <?php echo esc_attr( $st['icon'] ); ?>"></span>
                    </div>
                    <div class="topup-pf-stat-text">
                        <span class="topup-pf-stat-value"><?php echo esc_html( $st['value'] ); ?></span>
                        <span class="topup-pf-stat-label"><?php echo esc_html( $st['label'] ); ?></span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <div class="topup-pf-buttons">
                <?php if ( $view_projects ) : ?>
                <a href="<?php echo esc_url( $view_projects ); ?>" class="topup-pf-btn-primary" target="_blank" rel="nofollow noopener noreferrer">
                    → View Projects
                </a>
                <?php endif; ?>
                <?php if ( $live_preview ) : ?>
                <a href="<?php echo esc_url( $live_preview ); ?>" class="topup-pf-btn-secondary" target="_blank" rel="nofollow noopener noreferrer">
                    <span class="dashicons dashicons-visibility" style="font-size:16px;width:16px;height:16px;line-height:1;"></span>
                    Live Preview
                </a>
                <?php endif; ?>
            </div>

        </div>
    </div>

    <?php
    // Elementor / Editor content - card ke neeche
    $content = get_the_content();
    if ( ! empty( trim( $content ) ) ) : ?>
        <div class="topup-pf-extra-content">
            <?php echo apply_filters( 'the_content', $content ); ?>
        </div>
    <?php endif; ?>

</div><!-- .topup-single-wrap -->

<?php endwhile; ?>
<?php get_footer(); ?>