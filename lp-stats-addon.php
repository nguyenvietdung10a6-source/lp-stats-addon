<?php
/**
 * Plugin Name: LearnPress Stats Dashboard
 * Plugin URI: https://github.com/
 * Description: Plugin hiển thị thống kê LearnPress ngoài Dashboard và qua Shortcode.
 * Version: 1.0.0
 * Author: Nguyễn Viết Dũng
 * Text Domain: lp-stats-addon
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function get_lp_total_stats() {
    global $wpdb;

    $total_courses = wp_count_posts( 'lp_course' )->publish;

    $enrolled_query = "
        SELECT COUNT(DISTINCT user_id) 
        FROM {$wpdb->prefix}learnpress_user_items 
        WHERE item_type = 'lp_course'
    ";
    $total_enrolled = $wpdb->get_var( $enrolled_query );

    $completed_query = "
        SELECT COUNT(user_item_id) 
        FROM {$wpdb->prefix}learnpress_user_items 
        WHERE item_type = 'lp_course' AND status = 'completed'
    ";
    $total_completed = $wpdb->get_var( $completed_query );

    return array(
        'courses'   => $total_courses ? $total_courses : 0,
        'enrolled'  => $total_enrolled ? $total_enrolled : 0,
        'completed' => $total_completed ? $total_completed : 0,
    );
}

function lp_stats_add_dashboard_widget() {
    wp_add_dashboard_widget(
        'lp_stats_dashboard_widget', 
        '📊 Thống kê LearnPress (By Dũng)', 
        'lp_stats_dashboard_widget_render'
    );
}
add_action( 'wp_dashboard_setup', 'lp_stats_add_dashboard_widget' );

function lp_stats_dashboard_widget_render() {
    $stats = get_lp_total_stats();
    echo '<ul style="font-size: 15px; line-height: 2;">';
    echo '<li><strong>Tổng số khóa học:</strong> <span style="color: blue;">' . esc_html( $stats['courses'] ) . '</span></li>';
    echo '<li><strong>Học viên đã đăng ký:</strong> <span style="color: green;">' . esc_html( $stats['enrolled'] ) . '</span></li>';
    echo '<li><strong>Khóa học hoàn thành:</strong> <span style="color: red;">' . esc_html( $stats['completed'] ) . '</span></li>';
    echo '</ul>';
}

function lp_stats_shortcode_render() {
    $stats = get_lp_total_stats();
    
    ob_start(); 
    ?>
    <div style="border: 2px solid #0073aa; padding: 20px; border-radius: 8px; max-width: 350px; background: #f9f9f9;">
        <h3 style="margin-top: 0; color: #0073aa;">Thống kê Hệ thống</h3>
        <ul style="list-style: none; padding-left: 0; font-size: 16px;">
            <li style="margin-bottom: 10px;">📚 <strong>Khóa học:</strong> <?php echo esc_html( $stats['courses'] ); ?></li>
            <li style="margin-bottom: 10px;">👨‍🎓 <strong>Học viên:</strong> <?php echo esc_html( $stats['enrolled'] ); ?></li>
            <li>✅ <strong>Hoàn thành:</strong> <?php echo esc_html( $stats['completed'] ); ?></li>
        </ul>
    </div>
    <?php
    return ob_get_clean(); 
}
add_shortcode( 'lp_total_stats', 'lp_stats_shortcode_render' );