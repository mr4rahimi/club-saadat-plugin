<?php
if (!defined('ABSPATH')) exit;

$scc_page_map = [
    'customers-club'               => 'club-main.php',
    'customers-club-gifts'         => 'club-gifts.php',
    'customers-club-score-request' => 'club-score-request.php',
    'customers-club-faq'           => 'club-faq.php',
    'customers-club-terms'         => 'club-terms.php',
    'customers-club-levels'        => 'club-levels.php',
];

add_filter('template_include', 'scc_template_include');
function scc_template_include($template)
{
    global $scc_page_map;

    if (!is_page()) return $template;

    $slug = get_post_field('post_name', get_queried_object_id());

    if (isset($scc_page_map[$slug])) {
        $plugin_tpl = SCC_PLUGIN_DIR . 'pages/' . $scc_page_map[$slug];
        if (file_exists($plugin_tpl)) {
            return $plugin_tpl;
        }
    }

    return $template;
}

add_action('wp_enqueue_scripts', 'scc_enqueue_assets');
function scc_enqueue_assets()
{
    global $scc_page_map;

    if (!is_page()) return;
    $slug = get_post_field('post_name', get_queried_object_id());
    if (!isset($scc_page_map[$slug])) return;

    wp_enqueue_style('scc-main', SCC_PLUGIN_URL . 'assets/css/main.css', [], SCC_VERSION);
    wp_enqueue_style('scc-jalali-datepicker', SCC_PLUGIN_URL . 'assets/css/jalalidatepicker.min.css', [], SCC_VERSION);

    wp_enqueue_script('jquery');
    wp_enqueue_script('scc-modal',    SCC_PLUGIN_URL . 'assets/js/modal.js',    ['jquery'], SCC_VERSION, true);
    wp_enqueue_script('scc-accordion',SCC_PLUGIN_URL . 'assets/js/accordion.js',['jquery'], SCC_VERSION, true);
    wp_enqueue_script('scc-jalali',   SCC_PLUGIN_URL . 'assets/js/jalalidatepicker.min.js', [], SCC_VERSION, true);

    if ($slug === 'customers-club-score-request') {
        wp_enqueue_script('scc-score-request', SCC_PLUGIN_URL . 'assets/js/score-request.js', ['jquery'], SCC_VERSION, true);
    }
    if ($slug === 'customers-club-levels') {
        wp_enqueue_script('scc-benefit-request', SCC_PLUGIN_URL . 'assets/js/benefit-request.js', ['jquery'], SCC_VERSION, true);
    }
}
