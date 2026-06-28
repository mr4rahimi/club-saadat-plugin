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

        <div class="mt-6">
            <span class="text-gray-700 text-base max-xs:text-sm font-bold">نحوه استفاده:</span>
            <p class="text-secondary-400 text-base max-sm:text-sm max-xs:text-xs !leading-[28px] mt-3">
                اگر شما به صورت حضوری از ما خرید کرده باشید می‌توانید تاریخ و شماره فاکتور خودتان را برای ما ارسال کنید.
                پس از بررسی پشتیبان در صورت تایید، امتیاز شما افزایش پیدا می‌کند.
            </p>
        </div>

        <div class="mt-6 grid grid-cols-2 max-xs:grid-cols-1 gap-6">
            <div class="main-form-control">
                <input id="customer_number" type="hidden" value="<?php echo esc_attr($customerNumber) ?>">
                <input id="firstname" type="hidden" value="<?php echo esc_attr($user->first_name) ?>">
                <input id="lastname"  type="hidden" value="<?php echo esc_attr($user->last_name) ?>">
                <input id="phone"     type="hidden" value="<?php echo esc_attr(get_user_meta($user->ID, 'phone', true)) ?>">
                <span class="title">تاریخ فاکتور</span>
                <div class="input">
                    <input id="invoice_date" type="text" placeholder="برای مثال: ۱۴۰۳/۲/۲۵" data-jdp>
                </div>
            </div>
            <div class="main-form-control">
                <span class="title">شماره فاکتور</span>
                <div class="input">
                    <input id="invoice_number" type="text" placeholder="برای مثال: ۳۰۷">
                </div>
            </div>
            <button onclick="registerScoreRequest()" class="btn btn-primary font-medium !text-gray-700 !h-12 !rounded-md !w-[204px] max-xs:!w-[150px]">
                ثبت و ارسال
            </button>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal" id="success_modal">
    <div class="modal-content w-full max-w-[888px] max-sm:!p-8">
        <div class="flex justify-end mb-4">
            <svg class="close-btn" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke="#131B22" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M9.16992 14.8319L14.8299 9.17188" stroke="#131B22" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M14.8299 14.8319L9.16992 9.17188" stroke="#131B22" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
        <div class="flex flex-col items-center pb-4 border-b border-[#E4E3E1]">
            <svg class="mb-8" width="137" height="138" viewBox="0 0 137 138" fill="none">
                <path d="M68.5 0.667969C30.8483 0.667969 0.166656 31.3496 0.166656 69.0013C0.166656 106.653 30.8483 137.335 68.5 137.335C106.152 137.335 136.833 106.653 136.833 69.0013C136.833 31.3496 106.152 0.667969 68.5 0.667969ZM101.163 53.2846L62.4183 92.0296C61.4617 92.9863 60.1633 93.533 58.7967 93.533C57.43 93.533 56.1317 92.9863 55.175 92.0296L35.8367 72.6913C33.855 70.7096 33.855 67.4296 35.8367 65.448C37.8183 63.4663 41.0983 63.4663 43.08 65.448L58.7967 81.1646L93.92 46.0413C95.9017 44.0596 99.1817 44.0596 101.163 46.0413C103.145 48.023 103.145 51.2346 101.163 53.2846Z" fill="#4FCE40"/>
            </svg>
            <span class="text-2xl max-sm:text-sm text-gray-700 font-bold mb-3 block text-center">درخواست شما با موفقیت ثبت شد</span>
            <span class="text-base max-sm:text-xs text-secondary-400 text-center">تیم پشتیبانی ما با شما تا ۷۲ ساعت آینده کاری تماس خواهد گرفت.</span>
        </div>
        <div class="mt-12 centered">
            <button type="button" class="btn btn-primary close-btn !h-12 !text-gray-700 !rounded-2md">متوجه شدم</button>
        </div>
    </div>
    <div class="modal-overlay"></div>
</div>
<button class="modal-btn hidden" id="success_modal_btn" data-modal-id="success_modal"></button>

<script defer>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('backButton')?.addEventListener('click', () => window.history.back());
    if (typeof jalaliDatepicker !== 'undefined') jalaliDatepicker.startWatch();
});
</script>

<?php get_footer(); ?>
