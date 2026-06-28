<?php
if (!defined('ABSPATH')) exit;

get_header();
scc_check_user_login();

$user          = wp_get_current_user();
$stagnantScore = floatval(get_user_meta($user->ID, 'stagnantScore', true));
$currentScore  = floatval(get_user_meta($user->ID, 'currentScore', true));
$customerNumber= get_user_meta($user->ID, 'customerNumber', true);
$levelInfo     = scc_get_user_level($stagnantScore);
?>

<div class="lg:hidden centered relative bg-white h-[56px] w-full">
    <div id="backButton" class="page-back-arrow absolute start-5 top-1/2 -translate-y-1/2 cursor-pointer">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M14.43 5.92407L20.5 11.988L14.43 18.0518" stroke="#131B22" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/><path d="M3.17 11.9878H20" stroke="#131B22" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </div>
    <span class="text-gray-700 text-base font-semibold">باشگاه مشتریان</span>
</div>

<div class="flex wrapper mt-20 max-lg:mt-6 gap-6">
    <?php scc_render_dashboard_sidebar('customers-club'); ?>

    <div class="content-card md:grow max-md:w-full max-md:mb-6">
        <?php include SCC_PLUGIN_DIR . 'templates/club-tabs.php'; ?>

        <!-- Score Summary -->
        <div class="mt-4 flex max-md:flex-col items-center max-md:items-start gap-6 max-md:gap-4">
            <div class="flex items-center gap-2">
                <span class="text-base text-gray-700">امتیاز جاری شما:</span>
                <span class="text-base font-bold text-gray-700"><?php echo number_format($currentScore) ?></span>
            </div>
            <div class="flex items-center gap-2">
                <span class="text-base text-gray-700">امتیاز راکد شما:</span>
                <span class="text-base font-bold text-gray-700"><?php echo number_format($stagnantScore) ?></span>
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

        <!-- Level Cards -->
        <div class="grid grid-cols-2 max-md:grid-cols-1 mt-20 max-xl:mt-14 max-md:mt-6 w-full max-w-[700px] mx-auto gap-6">
            <div class="col-span-1">
                <a href="/customers-club-levels?level=2" class="customer-club_card silver">
                    <div class="right-section">
                        <div class="img"><img src="<?php echo SCC_PLUGIN_URL ?>assets/images/customers-club/customer-club-badge.png" alt=""></div>
                        <div class="score">500 امتیاز</div>
                        <span class="details">جزئیات بیشتر</span>
                    </div>
                    <div class="left-section">
                        <div class="circle"><img src="<?php echo SCC_PLUGIN_URL ?>assets/images/customers-club/silver-txt.png" alt="Silver"></div>
                    </div>
                </a>
            </div>
            <div class="col-span-1">
                <a href="/customers-club-levels?level=1" class="customer-club_card bronze">
                    <div class="right-section">
                        <div class="img"><img src="<?php echo SCC_PLUGIN_URL ?>assets/images/customers-club/customer-club-badge.png" alt=""></div>
                        <div class="score">250 امتیاز</div>
                        <span class="details">جزئیات بیشتر</span>
                    </div>
                    <div class="left-section">
                        <div class="circle"><img src="<?php echo SCC_PLUGIN_URL ?>assets/images/customers-club/bronze-txt.png" alt="Bronze"></div>
                    </div>
                </a>
            </div>
            <div class="col-span-1">
                <a href="/customers-club-levels?level=4" class="customer-club_card platinum">
                    <div class="right-section">
                        <div class="img"><img src="<?php echo SCC_PLUGIN_URL ?>assets/images/customers-club/customer-club-badge-white.png" alt=""></div>
                        <div class="score">10000 امتیاز</div>
                        <span class="details">جزئیات بیشتر</span>
                    </div>
                    <div class="left-section">
                        <div class="circle"><img src="<?php echo SCC_PLUGIN_URL ?>assets/images/customers-club/platinum-txt.png" alt="Platinum"></div>
                    </div>
                </a>
            </div>
            <div class="col-span-1">
                <a href="/customers-club-levels?level=3" class="customer-club_card gold">
                    <div class="right-section">
                        <div class="img"><img src="<?php echo SCC_PLUGIN_URL ?>assets/images/customers-club/customer-club-badge.png" alt=""></div>
                        <div class="score">4000 امتیاز</div>
                        <span class="details">جزئیات بیشتر</span>
                    </div>
                    <div class="left-section">
                        <div class="circle"><img src="<?php echo SCC_PLUGIN_URL ?>assets/images/customers-club/gold-txt.png" alt="Gold"></div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<script defer>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('backButton')?.addEventListener('click', () => window.history.back());
});
</script>

<?php get_footer(); ?>
