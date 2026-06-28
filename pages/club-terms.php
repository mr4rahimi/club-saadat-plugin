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
    <span class="text-gray-700 text-base font-semibold">توضیحات و قوانین</span>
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

        <div class="mt-8 text-secondary-400 text-base max-sm:text-sm !leading-[32px] flex flex-col gap-4">
            <p>
                باشگاه مشتریان ساداتهولدینگ یک برنامه وفاداری است که به مشتریان ما امکان می‌دهد با هر خرید امتیاز کسب کنند
                و از مزایای ویژه اعضاء بهره‌مند شوند.
            </p>
            <h3 class="text-gray-700 font-bold text-base">نحوه کسب امتیاز</h3>
            <ul class="list-disc list-inside flex flex-col gap-2 pr-4">
                <li>به ازای هر <?php echo number_format(intval(get_option('buyScore', 50000))) ?> تومان خرید، ۱ امتیاز دریافت می‌کنید.</li>
                <li>خرید آنلاین از سایت امتیاز به صورت خودکار محاسبه می‌شود.</li>
                <li>خرید حضوری با ثبت درخواست امتیاز توسط شما بررسی می‌شود.</li>
            </ul>
            <h3 class="text-gray-700 font-bold text-base">سطوح عضویت</h3>
            <ul class="list-disc list-inside flex flex-col gap-2 pr-4">
                <li><strong>برنز:</strong> 250 تا 499 امتیاز – 1.5٪ تخفیف</li>
                <li><strong>نقره:</strong> 500 تا 3999 امتیاز – 2٪ تخفیف</li>
                <li><strong>طلا:</strong> 4000 تا 9999 امتیاز – 3٪ تخفیف</li>
                <li><strong>پلاتینیوم:</strong> 10000 امتیاز به بالا – 4٪ تخفیف</li>
            </ul>
            <h3 class="text-gray-700 font-bold text-base">اعتبار امتیاز</h3>
            <ul class="list-disc list-inside flex flex-col gap-2 pr-4">
                <li>امتیازهای دریافتی تا یک سال اعتبار دارند.</li>
                <li>پس از یک سال، امتیازهای منقضی شده از حساب شما کسر می‌شوند.</li>
            </ul>
            <h3 class="text-gray-700 font-bold text-base">قوانین درخواست جایزه</h3>
            <ul class="list-disc list-inside flex flex-col gap-2 pr-4">
                <li>درخواست جایزه پس از تأیید توسط تیم پشتیبانی انجام می‌شود.</li>
                <li>اطلاعات دقیق هر سطح و جوایز مربوطه را در صفحه «سطوح» مشاهده کنید.</li>
                <li>ساداتهولدینگ حق تغییر شرایط و مزایای این برنامه را محفوظ می‌دارد.</li>
            </ul>
        </div>
    </div>
</div>

<script defer>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('backButton')?.addEventListener('click', () => window.history.back());
});
</script>

<?php get_footer(); ?>
