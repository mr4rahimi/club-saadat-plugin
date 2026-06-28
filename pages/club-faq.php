<?php
if (!defined('ABSPATH')) exit;

get_header();
scc_check_user_login();

$user          = wp_get_current_user();
$stagnantScore = floatval(get_user_meta($user->ID, 'stagnantScore', true));
$currentScore  = floatval(get_user_meta($user->ID, 'currentScore', true));
$customerNumber= get_user_meta($user->ID, 'customerNumber', true);
$levelInfo     = scc_get_user_level($stagnantScore);

$faqs = get_terms([
    'taxonomy'   => 'customers_faq',
    'hide_empty' => false,
]);
?>

<div class="lg:hidden centered relative bg-white h-[56px] w-full">
    <div id="backButton" class="page-back-arrow absolute start-5 top-1/2 -translate-y-1/2 cursor-pointer">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M14.43 5.92407L20.5 11.988L14.43 18.0518" stroke="#131B22" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.17 11.9878H20" stroke="#131B22" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </div>
    <span class="text-gray-700 text-base font-semibold">پرسش‌های متداول</span>
</div>

<div class="flex wrapper mt-20 max-lg:mt-6 gap-6">
    <?php scc_render_dashboard_sidebar('customers-club'); ?>

    <div class="content-card md:grow max-md:w-full max-md:mb-6">
        <?php include SCC_PLUGIN_DIR . 'templates/club-tabs.php'; ?>

        <div class="mt-4 flex max-md:flex-col items-center max-md:items-start gap-6 max-md:gap-4">
            <div class="flex items-center gap-2">
                <span class="text-base text-gray-700">امتیاز جاری شما:</span>
                <span class="text-base font-bold text-gray-700"><?php echo number_format($currentScore) ?></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-base text-gray-700">سطح شما:</span>
                <span class="text-base font-bold text-gray-700"><?php echo $levelInfo['name'] ?></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-base text-gray-700">شماره مشتری:</span>
                <span class="text-base font-bold text-gray-700"><?php echo esc_html($customerNumber) ?></span>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-4">
            <?php if (!empty($faqs) && !is_wp_error($faqs)) : ?>
                <?php foreach ($faqs as $faq) : ?>
                <div class="accordion-item border border-[#E4E3E1] rounded-md overflow-hidden">
                    <button class="accordion-btn w-full flex items-center justify-between p-4 text-right bg-white hover:bg-gray-50 transition-colors"
                            type="button">
                        <span class="text-base font-semibold text-gray-700"><?php echo esc_html($faq->name) ?></span>
                        <svg class="accordion-icon transition-transform duration-200 flex-shrink-0 ms-2" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="#6B7280" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <div class="accordion-content hidden px-4 pb-4">
                        <p class="text-secondary-400 text-sm leading-7"><?php echo wp_kses_post($faq->description) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-secondary-400 text-center py-8">در حال حاضر سوالی ثبت نشده است.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script defer>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('backButton')?.addEventListener('click', () => window.history.back());

    document.querySelectorAll('.accordion-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const content = btn.nextElementSibling;
            const icon    = btn.querySelector('.accordion-icon');
            const isOpen  = !content.classList.contains('hidden');

            document.querySelectorAll('.accordion-content').forEach(c => c.classList.add('hidden'));
            document.querySelectorAll('.accordion-icon').forEach(i => i.style.transform = '');

            if (!isOpen) {
                content.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            }
        });
    });
});
</script>

<?php get_footer(); ?>
