<?php if (!defined('ABSPATH')) exit;
$currentSlug = get_post_field('post_name', get_queried_object_id());
$tabs = [
    'customers-club'               => 'باشگاه مشتریان',
    'customers-club-gifts'         => 'جایزه‌های دریافتی',
    'customers-club-score-request' => 'درخواست امتیاز',
    'customers-club-faq'           => 'پرسش‌های متداول',
    'customers-club-terms'         => 'توضیحات و قوانین',
];
?>
<div class="customer-club_tabs-wrapper">
    <?php foreach ($tabs as $slug => $label) : ?>
        <a href="/<?php echo esc_attr($slug) ?>"
           class="customer-club_tab<?php echo ($currentSlug === $slug) ? ' active' : '' ?>">
            <?php echo esc_html($label) ?>
        </a>
    <?php endforeach; ?>
</div>
