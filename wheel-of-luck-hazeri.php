<?php
/*
Plugin Name: گردونه شانس (Wheel of Luck Hazeri)
Description: افزونه گردونه شانس مخصوص فروشگاه‌های حضوری با قابلیت ثبت‌نام، چرخش گردونه و ارسال پیامک.
Version: 1.0.0
Author: تیم توسعه
Text Domain: wheel-of-luck-hazeri
Domain Path: /languages
*/

if (!defined('ABSPATH')) exit;

define('WOL_HAZERI_VERSION', '1.0.0');
define('WOL_HAZERI_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('WOL_HAZERI_PLUGIN_URL', plugin_dir_url(__FILE__));

date_default_timezone_set('Asia/Tehran');

// Activation: Create DB table
register_activation_hook(__FILE__, 'wol_hazeri_activate');
function wol_hazeri_activate() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'wol_participants';
    $charset_collate = $wpdb->get_charset_collate();
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    $sql = "CREATE TABLE $table_name (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        mobile VARCHAR(11) NOT NULL,
        prize VARCHAR(255) DEFAULT NULL,
        ip_address VARCHAR(45) NOT NULL,
        date_time DATETIME NOT NULL,
        sent_sms ENUM('YES','NO') DEFAULT 'NO',
        PRIMARY KEY (id)
    ) $charset_collate;";
    dbDelta($sql);
}

// Deactivation: (optional cleanup)
register_deactivation_hook(__FILE__, 'wol_hazeri_deactivate');
function wol_hazeri_deactivate() {
    // No action for now
}

// Load text domain
add_action('plugins_loaded', function() {
    load_plugin_textdomain('wheel-of-luck-hazeri', false, dirname(plugin_basename(__FILE__)) . '/languages');
});

// Enqueue assets
add_action('wp_enqueue_scripts', function() {
    if (!is_admin()) {
        wp_register_style('wol_hazeri_style', WOL_HAZERI_PLUGIN_URL . 'assets/wol-style.css', [], WOL_HAZERI_VERSION);
        wp_register_script('winwheel', WOL_HAZERI_PLUGIN_URL . 'assets/Winwheel.min.js', [], WOL_HAZERI_VERSION, true);
        wp_register_script('tweenmax', WOL_HAZERI_PLUGIN_URL . 'assets/TweenMax.min.js', [], WOL_HAZERI_VERSION, true);
        wp_register_script('wol_hazeri_script', WOL_HAZERI_PLUGIN_URL . 'assets/wol-script.js', ['jquery', 'winwheel', 'tweenmax'], WOL_HAZERI_VERSION, true);
    }
});

// Shortcode
require_once WOL_HAZERI_PLUGIN_DIR . 'includes/shortcode.php';

// Admin panel
if (is_admin()) {
    require_once WOL_HAZERI_PLUGIN_DIR . 'includes/admin-panel.php';
}