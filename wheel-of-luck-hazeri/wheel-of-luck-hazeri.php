<?php
/*
Plugin Name: گردونه شانس حضوری
Description: افزونه گردونه شانس برای فروشگاه‌های حضوری با امکان ثبت‌نام، چرخش گردونه و ارسال پیامک.
Version: 1.0.0
Author: Your Name
Text Domain: wheel-of-luck-hazeri
Domain Path: /languages
*/

// ... ادامه کد افزونه در این فایل اضافه خواهد شد ...

register_activation_hook(__FILE__, 'wol_hazeri_create_table');
function wol_hazeri_create_table() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'wol_participants';
    $charset_collate = $wpdb->get_charset_collate();
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    $sql = "CREATE TABLE $table_name (
        id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        mobile VARCHAR(11) NOT NULL,
        prize VARCHAR(255) DEFAULT NULL,
        ip_address VARCHAR(45) NOT NULL,
        date_time DATETIME NOT NULL,
        sent_sms ENUM('YES','NO') DEFAULT 'NO',
        PRIMARY KEY  (id)
    ) $charset_collate;";
    dbDelta($sql);
}

add_action('wp_enqueue_scripts', 'wol_hazeri_enqueue_assets');
function wol_hazeri_enqueue_assets() {
    if (!is_singular()) return;
    global $post;
    if (has_shortcode($post->post_content, 'wheel_of_luck')) {
        wp_enqueue_style('wol-style', plugin_dir_url(__FILE__) . 'assets/wol-style.css', [], '1.0.0');
        wp_enqueue_script('winwheel', plugin_dir_url(__FILE__) . 'assets/winwheel.min.js', [], '2.8.0', true);
        wp_enqueue_script('tweenmax', plugin_dir_url(__FILE__) . 'assets/tweenmax.min.js', [], '2.1.2', true);
        wp_enqueue_script('wol-script', plugin_dir_url(__FILE__) . 'assets/wol-script.js', ['jquery'], '1.0.0', true);
        wp_localize_script('wol-script', 'wol_ajax', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wol_nonce')
        ]);
    }
}

add_shortcode('wheel_of_luck', 'wol_hazeri_shortcode');
function wol_hazeri_shortcode() {
    ob_start();
    ?>
    <div id="wol-register-form"></div>
    <div id="wol-wheel-container"></div>
    <div id="wol-result-message"></div>
    <?php
    return ob_get_clean();
}

add_action('wp_ajax_nopriv_wol_register_participant', 'wol_hazeri_register_participant');
add_action('wp_ajax_wol_register_participant', 'wol_hazeri_register_participant');
function wol_hazeri_register_participant() {
    check_ajax_referer('wol_nonce', 'nonce');
    $name = sanitize_text_field($_POST['name']);
    $mobile = sanitize_text_field($_POST['mobile']);
    $ip = $_SERVER['REMOTE_ADDR'];
    if (!preg_match('/^09\\d{9}$/', $mobile)) {
        wp_send_json_error(['message' => 'شماره موبایل معتبر نیست.']);
    }
    global $wpdb;
    $table = $wpdb->prefix . 'wol_participants';
    $today = date('Y-m-d');
    $exists = $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM $table WHERE mobile = %s AND DATE(date_time) = %s", $mobile, $today));
    if ($exists) {
        wp_send_json_error(['message' => 'شما امروز قبلاً ثبت‌نام کرده‌اید.']);
    }
    $result = $wpdb->insert($table, [
        'name' => $name,
        'mobile' => $mobile,
        'ip_address' => $ip,
        'date_time' => current_time('mysql'),
        'sent_sms' => 'NO'
    ]);
    if ($result) {
        wp_send_json_success(['message' => 'ثبت‌نام با موفقیت انجام شد. اکنون می‌توانید گردونه را بچرخانید!']);
    } else {
        wp_send_json_error(['message' => 'خطا در ثبت اطلاعات.']);
    }
    wp_die();
}