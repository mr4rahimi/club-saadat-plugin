<?php
if (!defined('ABSPATH')) exit;

add_action('init', 'scc_register_post_types');
function scc_register_post_types()
{
    register_post_type('scoreRequest', [
        'public'   => false,
        'show_ui'  => false,
        'label'    => 'درخواست امتیاز',
        'supports' => ['title'],
    ]);

    register_post_type('benefitRequest', [
        'public'   => false,
        'show_ui'  => false,
        'label'    => 'درخواست جوایز',
        'supports' => ['title'],
    ]);
}

add_action('init', 'scc_register_taxonomies');
function scc_register_taxonomies()
{
    register_taxonomy('customers_faq', null, [
        'label'        => 'سوالات متداول باشگاه',
        'public'       => false,
        'show_ui'      => true,
        'show_in_menu' => false,
        'hierarchical' => false,
        'meta_box_cb'  => false,
    ]);

    for ($i = 1; $i <= 4; $i++) {
        register_taxonomy('benefit_level_' . $i, null, [
            'label'        => 'مزایای سطح ' . $i,
            'public'       => false,
            'show_ui'      => true,
            'show_in_menu' => false,
            'hierarchical' => false,
            'meta_box_cb'  => false,
        ]);
    }
}
