<?php
/**
 * Archive Portfolio Template
 */
get_header(); ?>

<style>
.topup-archive-wrap {
    max-width: 1100px;
    margin: 48px auto;
    padding: 0 20px 60px;
}
.topup-archive-heading { text-align: center; margin-bottom: 40px; }
.topup-archive-heading h1 { font-size: 32px; font-weight: 700; color: #1a1a2e; margin: 0 0 10px; }
.topup-archive-heading p  { font-size: 16px; color: #7a8599; margin: 0; }
/* List */
.topup-archive-list { display: flex; flex-direction: column; gap: 28px; }
/* Card */
.topup-arc-card {
    display: flex; align-items: center; gap: 36px;
    background: #fff; border: 1px solid #e8ecf0;
    border-radius: 18px; padding: 30px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.06);
    transition: box-shadow 0.3s, transform 0.3s;
}
.topup-arc-card:hover { box-shadow: 0 8px 32px rgba(0,0,0,0.11); transform: translateY(-3px); }
/* Image */
.topup-arc-image { flex: 0 0 50%; max-width: 50%; }
.topup-arc-image img { width: 100%; height: 230px; object-fit: cover; border-radius: 12px; display: block; }
.topup-arc-img-placeholder {
    width: 100%; height: 230px;
    background: linear-gradient(135deg,#e8f4fd,#c3dff7);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
}
/* Content */
.topup-arc-content { flex: 1; min-width: 0; }
/* Badge */
.topup-arc-badge {
    display: inline-flex; align-items: center; gap: 6px;
    border: 1.5px solid #2196f3; color: #2196f3;
    border-radius: 50px; padding: 5px 14px;
    font-size: 12px; font-weight: 500; margin-bottom: 14px;
    background: transparent; line-height: 1;
}
.topup-arc-badge .dashicons { font-size: 13px; width: 13px; height: 13px; line-height: 1; }
/* Title */
.topup-arc-title { font-size: 22px; font-weight: 700; color: #1a1a2e; margin: 0 0 10px; line-height: 1.3; }
.topup-arc-title a { color: inherit; text-decoration: none; }
/* Desc */
.topup-arc-desc { font-size: 14px; color: #555f70; line-height: 1.65; margin: 0 0 20px; }
/* Stats */
.topup-arc-stats { display: flex; gap: 10px; margin-bottom: 22px; }
.topup-arc-stat {
    display: flex; align-items: center; gap: 8px;
    background: #f4f8fc; border-radius: 8px;
    padding: 10px 12px; flex: 1;
}
.topup-arc-stat-icon {
    width: 34px; height: 34px; border-radius: 7px;
    display: flex; align-items: center; justify-content: center;
    color: #fff; flex-shrink: 0;
}
.topup-arc-stat-icon .dashicons { font-size: 18px; width: 18px; height: 18px; line-height: 1; }
.topup-arc-stat-text { display: flex; flex-direction: column; }
.topup-arc-stat-value { font-size: 15px; font-weight: 700; color: #1a1a2e; line-height: 1.2; }
.topup-arc-stat-label { font-size: 10px; color: #7a8599; font-weight: 600; text-transform: uppercase; letter-spacing: 0.3px; }
/* Buttons */
.topup-arc-buttons { display: flex; gap: 12px; flex-wrap: wrap; }
.topup-arc-btn-primary {
    display: inline-flex; align-items: center; gap: 7px;
    background: #2196f3; color: #fff !important;
    text-decoration: none !important;
    border-radius: 8px; padding: 11px 22px;
    font-size: 14px; font-weight: 600; transition: background 0.25s;
}
.topup-arc-btn-primary:hover { background: #1769cc; }
.topup-arc-btn-secondary {
    display: inline-flex; align-items: center; gap: 7px;
    background: transparent; color: #2196f3 !important;
    text-decoration: none !important;
    border: 2px solid #2196f3; border-radius: 8px;
    padding: 11px 22px; font-size: 14px; font-weight: 600;
    transition: background 0.25s, color 0.25s;
}
.topup-arc-btn-secondary:hover { background: #2196f3; color: #fff !important; }
.topup-arc-empty { text-align: center; padding: 60px 20px; color: #7a8599; font-size: 16px; }
/* Responsive */
@media (max-width: 860px) {
    .topup-arc-card { flex-direction: column; gap: 20px; padding: 22px; }
    .topup-arc-image { flex: 0 0 auto; max-width: 100%; width: 100%; }
    .topup-arc-image img, .topup-arc-img-placeholder { height: 200px; }
    .topup-arc-title { font-size: 20px; }
}
@media (max-width: 520px) {
    .topup-arc-stats { flex-wrap: wrap; }
    .topup-arc-stat  { flex: 0 0 calc(50% - 5px); }
    .topup-arc-buttons { flex-direction: column; }
    .topup-arc-btn-primary, .topup-arc-btn-secondary { justify-content: center; }
}
</style>

<div class="topup-archive-wrap">

    <div class="topup-archive-heading">
        <h1>Our Portfolio</h1>
        <p>Real results we've delivered for our clients</p>
    </div>

    <?php if ( have_posts() ) : ?>
    <div class="topup-archive-list">
    <?php while ( have_posts() ) : the_post();
        $pid           = get_the_ID();
        $category_label = get_post_meta( $pid, '_portfolio_category_label',    true );
        $stat1_value   = get_post_meta( $pid, '_portfolio_stat1_value',       true );
        $stat1_label   = get_post_meta( $pid, '_portfolio_stat1_label',       true );
        $stat1_icon    = get_post_meta( $pid, '_portfolio_stat1_icon',        true ) ?: 'dashicons-chart-line';
        $stat1_color   = get_post_meta( $pid, '_portfolio_stat1_color',       true ) ?: '#2196f3';
        $stat2_value   = get_post_meta( $pid, '_portfolio_stat2_value',       true );
        $stat2_label   = get_post_meta( $pid, '_portfolio_stat2_label',       true );
        $stat2_icon    = get_post_meta( $pid, '_portfolio_stat2_icon',        true ) ?: 'dashicons-groups';
        $stat2_color   = get_post_meta( $pid, '_portfolio_stat2_color',       true ) ?: '#4caf50';
        $stat3_value   = get_post_meta( $pid, '_portfolio_stat3_value',       true );
        $stat3_label   = get_post_meta( $pid, '_portfolio_stat3_label',       true );
        $stat3_icon    = get_post_meta( $pid, '_portfolio_stat3_icon',        true ) ?: 'dashicons-superhero';
        $stat3_color   = get_post_meta( $pid, '_portfolio_stat3_color',       true ) ?: '#f44336';
        $view_projects = get_post_meta( $pid, '_portfolio_view_projects_url', true );
        $live_preview  = get_post_meta( $pid, '_portfolio_live_preview_url',  true );
        $desc          = get_post_meta( $pid, '_portfolio_short_desc', true );
        $stats_data    = array(
            array( 'value' => $stat1_value, 'label' => $stat1_label ?: 'Traffic Increase', 'icon' => $stat1_icon, 'color' => $stat1_color ),
            array( 'value' => $stat2_value, 'label' => $stat2_label ?: 'Leads',            'icon' => $stat2_icon, 'color' => $stat2_color ),
            array( 'value' => $stat3_value, 'label' => $stat3_label ?: 'Conversion',       'icon' => $stat3_icon, 'color' => $stat3_color ),
        );
    ?>
        <div class="topup-arc-card">

            <!-- Image -->
            <div class="topup-arc-image">
                <?php if ( has_post_thumbnail() ) : ?>
                    <a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'large', array( 'alt' => esc_attr( get_the_title() ) ) ); ?></a>
                <?php else : ?>
                    <a href="<?php the_permalink(); ?>">
                        <div class="topup-arc-img-placeholder">
                            <span class="dashicons dashicons-format-image" style="font-size:56px;color:#2196f3;"></span>
                        </div>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Content -->
            <div class="topup-arc-content">

                <?php if ( $category_label ) : ?>
                <div class="topup-arc-badge">
                    <span class="dashicons dashicons-desktop"></span>
                    <?php echo esc_html( $category_label ); ?>
                </div>
                <?php endif; ?>

                <h2 class="topup-arc-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>

                <?php if ( $desc ) : ?>
                <p class="topup-arc-desc"><?php echo wp_kses_post( $desc ); ?></p>
                <?php endif; ?>

                <?php $has_stats = array_filter( $stats_data, fn($s) => ! empty( $s['value'] ) ); ?>
                <?php if ( $has_stats ) : ?>
                <div class="topup-arc-stats">
                    <?php foreach ( $stats_data as $st ) :
                        if ( ! $st['value'] ) continue; ?>
                    <div class="topup-arc-stat">
                        <div class="topup-arc-stat-icon" style="background:<?php echo esc_attr( $st['color'] ); ?>;">
                            <span class="dashicons <?php echo esc_attr( $st['icon'] ); ?>"></span>
                        </div>
                        <div class="topup-arc-stat-text">
                            <span class="topup-arc-stat-value"><?php echo esc_html( $st['value'] ); ?></span>
                            <span class="topup-arc-stat-label"><?php echo esc_html( $st['label'] ); ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <div class="topup-arc-buttons">
                    <?php if ( $view_projects ) : ?>
                    <a href="<?php echo esc_url( $view_projects ); ?>" class="topup-arc-btn-primary" target="_blank" rel="noopener">
                        → View Projects
                    </a>
                    <?php endif; ?>
                    <?php if ( $live_preview ) : ?>
                    <a href="<?php echo esc_url( $live_preview ); ?>" class="topup-arc-btn-secondary" target="_blank" rel="noopener">
                        <span class="dashicons dashicons-visibility" style="font-size:15px;width:15px;height:15px;line-height:1;"></span>
                        Live Preview
                    </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    <?php endwhile; ?>
    </div>

    <div style="margin-top:40px;text-align:center;">
        <?php the_posts_pagination( array( 'prev_text' => '← Previous', 'next_text' => 'Next →' ) ); ?>
    </div>

    <?php else : ?>
    <div class="topup-arc-empty"><p>No portfolio items found.</p></div>
    <?php endif; ?>

</div>

<?php get_footer(); ?>