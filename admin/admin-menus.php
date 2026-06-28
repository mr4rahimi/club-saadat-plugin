<?php
if (!defined('ABSPATH')) exit;

require_once SCC_PLUGIN_DIR . 'admin/page-main.php';
require_once SCC_PLUGIN_DIR . 'admin/page-score-setting.php';
require_once SCC_PLUGIN_DIR . 'admin/page-set-score.php';
require_once SCC_PLUGIN_DIR . 'admin/page-score-requests.php';
require_once SCC_PLUGIN_DIR . 'admin/page-benefit-requests.php';

add_action('admin_menu', 'scc_register_admin_menus');
function scc_register_admin_menus()
{
    add_menu_page(
        'باشگاه مشتریان',
        'باشگاه مشتریان',
        'manage_options',
        'scc-customers-club',
        'scc_page_main',
        'dashicons-buddicons-buddypress-logo',
        41
    );

    add_submenu_page('scc-customers-club', 'لیست اعضا',        'لیست اعضا',        'manage_options', 'scc-customers-club',         'scc_page_main');
    add_submenu_page('scc-customers-club', 'تنظیمات امتیازدهی','تنظیمات امتیازدهی','manage_options', 'scc-score-setting',          'scc_page_score_setting');
    add_submenu_page('scc-customers-club', 'تغییر امتیاز کاربر','تغییر امتیاز کاربر','manage_options','scc-set-score',             'scc_page_set_score');
    add_submenu_page('scc-customers-club', 'درخواست‌های امتیاز', 'درخواست‌های امتیاز','manage_options','scc-score-requests',        'scc_page_score_requests');
    add_submenu_page('scc-customers-club', 'درخواست‌های جوایز',  'درخواست‌های جوایز', 'manage_options','scc-benefit-requests',      'scc_page_benefit_requests');
}

add_action('admin_enqueue_scripts', 'scc_enqueue_admin_assets');
function scc_enqueue_admin_assets($hook)
{
    if (
        $hook === 'toplevel_page_scc-customers-club' ||
        strpos($hook, 'scc-') !== false
    ) {
        wp_enqueue_style('scc-admin', SCC_PLUGIN_URL . 'assets/css/admin.css', [], SCC_VERSION);
        wp_enqueue_script('scc-admin-js', SCC_PLUGIN_URL . 'assets/js/admin.js', ['jquery'], SCC_VERSION, true);
    }
}
