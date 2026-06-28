<?php
/**
 * Plugin Name: Saadat Customers Club
 * Plugin URI:  https://saadatholding.com
 * Description: پلاگین باشگاه مشتریان سعادت هلدینگ
 * Version:     1.0.0
 * Author:      Saadat Holding
 * Text Domain: scc
 */

if (!defined('ABSPATH')) exit;

define('SCC_VERSION', '1.0.0');
define('SCC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('SCC_PLUGIN_URL', plugin_dir_url(__FILE__));
define('SCC_PLUGIN_SLUG', 'saadat-customers-club');

require_once SCC_PLUGIN_DIR . 'includes/helpers.php';
require_once SCC_PLUGIN_DIR . 'includes/post-types.php';
require_once SCC_PLUGIN_DIR . 'includes/ajax-handlers.php';
require_once SCC_PLUGIN_DIR . 'includes/frontend.php';
require_once SCC_PLUGIN_DIR . 'admin/admin-menus.php';

register_activation_hook(__FILE__, 'scc_activate');
function scc_activate()
{
    scc_register_post_types();
    scc_register_taxonomies();
    scc_create_pages();
    flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, 'scc_deactivate');
function scc_deactivate()
{
    flush_rewrite_rules();
}
