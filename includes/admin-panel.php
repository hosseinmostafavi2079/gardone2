<?php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', 'wol_hazeri_admin_menu');
function wol_hazeri_admin_menu() {
    add_menu_page(
        'گردونه شانس',
        'گردونه شانس',
        'manage_options',
        'wol-hazeri-dashboard',
        'wol_hazeri_dashboard_page',
        'dashicons-awards',
        26
    );
    add_submenu_page('wol-hazeri-dashboard', 'داشبورد', 'داشبورد', 'manage_options', 'wol-hazeri-dashboard', 'wol_hazeri_dashboard_page');
    add_submenu_page('wol-hazeri-dashboard', 'مدیریت جوایز', 'مدیریت جوایز', 'manage_options', 'wol-hazeri-prizes', 'wol_hazeri_prizes_page');
    add_submenu_page('wol-hazeri-dashboard', 'شرکت‌کننده‌ها', 'شرکت‌کننده‌ها', 'manage_options', 'wol-hazeri-participants', 'wol_hazeri_participants_page');
    add_submenu_page('wol-hazeri-dashboard', 'تنظیمات', 'تنظیمات', 'manage_options', 'wol-hazeri-settings', 'wol_hazeri_settings_page');
}

function wol_hazeri_dashboard_page() {
    echo '<h1>داشبورد گردونه شانس</h1>';
}
function wol_hazeri_prizes_page() {
    echo '<h1>مدیریت جوایز</h1>';
}
function wol_hazeri_participants_page() {
    echo '<h1>شرکت‌کننده‌ها</h1>';
}
function wol_hazeri_settings_page() {
    echo '<h1>تنظیمات افزونه</h1>';
}