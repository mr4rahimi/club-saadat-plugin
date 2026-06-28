<?php
if (!defined('ABSPATH')) exit;

// ─── Score Settings ───────────────────────────────────────────────────────────
add_action('wp_ajax_set_score_setting_action', 'scc_set_score_setting');
add_action('wp_ajax_nopriv_set_score_setting_action', 'scc_set_score_setting');
function scc_set_score_setting()
{
    if (!current_user_can('manage_options')) wp_die('Unauthorized');
    update_option('stagnantScore', sanitize_text_field($_POST['stagnant_score']));
    update_option('buyScore', sanitize_text_field($_POST['buy_score']));
    wp_send_json_success();
}

// ─── Increase User Score ──────────────────────────────────────────────────────
add_action('wp_ajax_increase_user_score_action', 'scc_increase_user_score');
add_action('wp_ajax_nopriv_increase_user_score_action', 'scc_increase_user_score');
function scc_increase_user_score()
{
    if (!current_user_can('manage_options')) wp_die('Unauthorized');
    $userId = intval(sanitize_text_field($_POST['userId']));
    $amount = floatval(sanitize_text_field($_POST['increaseScore']));

    $newStagnant = floatval(get_user_meta($userId, 'stagnantScore', true)) + $amount;
    $newCurrent  = floatval(get_user_meta($userId, 'currentScore', true)) + $amount;

    update_user_meta($userId, 'stagnantScore', $newStagnant);
    update_user_meta($userId, 'currentScore', $newCurrent);
    add_user_meta($userId, 'increaseScore', $amount . ',' . date('Y-m-d'));
    wp_send_json_success();
}

// ─── Decrease User Score ──────────────────────────────────────────────────────
add_action('wp_ajax_decrease_user_score_action', 'scc_decrease_user_score');
add_action('wp_ajax_nopriv_decrease_user_score_action', 'scc_decrease_user_score');
function scc_decrease_user_score()
{
    if (!current_user_can('manage_options')) wp_die('Unauthorized');
    $userId = intval(sanitize_text_field($_POST['userId']));
    $amount = floatval(sanitize_text_field($_POST['decreaseScore']));

    $newCurrent = floatval(get_user_meta($userId, 'currentScore', true)) - $amount;
    update_user_meta($userId, 'currentScore', $newCurrent);
    add_user_meta($userId, 'decreaseScore', $amount . ',' . date('Y-m-d'));
    wp_send_json_success();
}

// ─── Score Request ────────────────────────────────────────────────────────────
add_action('wp_ajax_register_score_request_action', 'scc_register_score_request');
add_action('wp_ajax_nopriv_register_score_request_action', 'scc_register_score_request');
function scc_register_score_request()
{
    $userId = get_current_user_id();

    $post_id = wp_insert_post([
        'post_title'   => 'درخواست امتیاز',
        'post_status'  => 'publish',
        'post_date'    => date('Y-m-d H:i:s'),
        'post_author'  => $userId,
        'post_type'    => 'scoreRequest',
        'post_category'=> [0],
    ]);

    if ($post_id) {
        add_post_meta($post_id, 'customer_number', sanitize_text_field($_POST['customer_number']));
        add_post_meta($post_id, 'first_name',      sanitize_text_field($_POST['firstname']));
        add_post_meta($post_id, 'last_name',       sanitize_text_field($_POST['lastname']));
        add_post_meta($post_id, 'phone',           sanitize_text_field($_POST['phone']));
        add_post_meta($post_id, 'invoice_date',    sanitize_text_field($_POST['invoice_date']));
        add_post_meta($post_id, 'invoice_number',  sanitize_text_field($_POST['invoice_number']));
        wp_send_json_success();
    }
    wp_send_json_error();
}

// ─── Benefit Request ──────────────────────────────────────────────────────────
add_action('wp_ajax_register_benefit_request_action', 'scc_register_benefit_request');
add_action('wp_ajax_nopriv_register_benefit_request_action', 'scc_register_benefit_request');
function scc_register_benefit_request()
{
    $userId = get_current_user_id();

    $post_id = wp_insert_post([
        'post_title'   => 'درخواست جوایز',
        'post_status'  => 'publish',
        'post_date'    => date('Y-m-d H:i:s'),
        'post_author'  => $userId,
        'post_type'    => 'benefitRequest',
        'post_category'=> [0],
    ]);

    if ($post_id) {
        add_post_meta($post_id, 'customer_number', sanitize_text_field($_POST['customer_number']));
        add_post_meta($post_id, 'first_name',      sanitize_text_field($_POST['firstname']));
        add_post_meta($post_id, 'last_name',       sanitize_text_field($_POST['lastname']));
        add_post_meta($post_id, 'phone',           sanitize_text_field($_POST['phone']));
        add_post_meta($post_id, 'benefits',        sanitize_text_field($_POST['benefits']));
        wp_send_json_success();
    }
    wp_send_json_error();
}

// ─── WooCommerce: Show CC info in order admin ─────────────────────────────────
add_action('woocommerce_admin_order_data_after_billing_address', 'scc_order_admin_meta', 10, 1);
function scc_order_admin_meta($order)
{
    $order_id = method_exists($order, 'get_id') ? $order->get_id() : $order->id;
    echo '<p><strong>استفاده از اعتبار باشگاه مشتریان:</strong> ' .
        (get_post_meta($order_id, 'useCustomerClubScore', true) == 'true' ? 'بله' : 'خیر') . '</p>';
    echo '<p><strong>کدملی:</strong> '             . esc_html(get_post_meta($order_id, 'nationalCode', true)) . '</p>';
    echo '<p><strong>شناسه ملی:</strong> '         . esc_html(get_post_meta($order_id, 'nationalId', true))   . '</p>';
    echo '<p><strong>کد ثبت شرکت:</strong> '       . esc_html(get_post_meta($order_id, 'ecoCode', true))      . '</p>';
    echo '<p><strong>شماره اقتصادی:</strong> '     . esc_html(get_post_meta($order_id, 'companyCode', true))  . '</p>';
}
