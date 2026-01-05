<?php
/**
 * Plugin Name: ویجت الفبایی پست‌ها — AlphaList
 * Description: ویجت المنتور برای نمایش پست‌ها به‌صورت گروه‌بندی شده بر اساس حروف فارسی 
 * Version:     1.0.0
 * Author:      حسین محمدی
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'plugins_loaded', function() {
    if ( defined( 'ELEMENTOR_PATH' ) ) {
        require_once __DIR__ . '/includes/class-alphalist-elementor-widget.php';
    } else {
        add_action( 'admin_notices', function() {
            echo '<div class="notice notice-error"><p>افزونه <strong>AlphaList</strong> نیاز به نصب و فعال بودن <strong>Elementor</strong> دارد.</p></div>';
        } );
    }
} );
