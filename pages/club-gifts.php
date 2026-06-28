<?php
if (!defined('ABSPATH')) exit;

get_header();
scc_check_user_login();

$user          = wp_get_current_user();
$stagnantScore = floatval(get_user_meta($user->ID, 'stagnantScore', true));
$currentScore  = floatval(get_user_meta($user->ID, 'currentScore', true));
$customerNumber= get_user_meta($user->ID, 'customerNumber', true);
$userMeta      = get_user_meta($user->ID);
$nowDate       = date('Y-m-d');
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

        <div class="mt-8 flex flex-col gap-6">
            <?php
            if (!empty($userMeta['increaseScore'])) {
                foreach (array_reverse($userMeta['increaseScore']) as $score) {
                    scc_render_gift_item($score, 'increase', $customerNumber, $nowDate, $user);
                }
            }
            if (!empty($userMeta['decreaseScore'])) {
                foreach (array_reverse($userMeta['decreaseScore']) as $score) {
                    scc_render_gift_item($score, 'decrease', $customerNumber, $nowDate, $user);
                }
            }
            if (!empty($userMeta['registerScore'])) {
                foreach (array_reverse($userMeta['registerScore']) as $score) {
                    scc_render_gift_item($score, 'register', $customerNumber, $nowDate, $user);
                }
            }
            ?>
        </div>
    </div>
</div>

<script defer>
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('backButton')?.addEventListener('click', () => window.history.back());
});
</script>

<?php get_footer(); ?>

<?php
function scc_render_gift_item($score, $type, $customerNumber, $nowDate, $user)
{
    $parts = explode(',', $score);
    if (count($parts) === 2 && !empty($parts[1])) {
        $origin = date_create($parts[1]);
        $target = date_create($nowDate);
        $diff   = date_diff($origin, $target);
        if ($diff->days >= 365) {
            $newValue = floatval(get_user_meta($user->ID, 'stagnantScore', true)) - floatval($parts[0]);
            update_user_meta($user->ID, 'stagnantScore', $newValue);
            delete_user_meta($user->ID, 'increaseScore', $score);
            add_user_meta($user->ID, 'decreaseScore', $parts[0] . ',' . date('Y-m-d'));
        }
    }

    $typeLabel = match ($type) {
        'increase' => 'دریافت جایزه',
        'decrease' => 'کاهش امتیاز',
        'register' => 'دریافت جایزه ثبت‌نام',
        default    => 'تغییر امتیاز',
    };
    ?>
    <div class="rounded-md border max-sm:border-0 border-[#CDCDCD] p-6 max-sm:p-4">
        <div class="grid grid-cols-2 max-sm:grid-cols-1 gap-8 max-lg:gap-6 max-md:gap-4">
            <div class="col-span-1 pb-6 max-md:pb-4 flex items-start justify-between border-b border-[#E4E3E1]">
                <span class="text-base max-md:text-sm text-secondary-400 font-medium">عنوان:</span>
                <span class="text-base max-md:text-sm text-gray-700 font-bold"><?php echo esc_html($typeLabel) ?></span>
            </div>
            <div class="col-span-1 pb-6 max-md:pb-4 flex items-start justify-between border-b border-[#E4E3E1]">
                <span class="text-base max-md:text-sm text-secondary-400 font-medium">شماره مشتری:</span>
                <span class="text-base max-md:text-sm text-gray-700 font-bold"><?php echo esc_html($customerNumber) ?></span>
            </div>
            <?php if (!empty($parts[1])) : ?>
            <div class="col-span-1 pb-6 max-md:pb-4 flex items-start justify-between border-b border-[#E4E3E1]">
                <span class="text-base max-md:text-sm text-secondary-400 font-medium">تاریخ:</span>
                <span class="text-base max-md:text-sm text-gray-700 font-bold"><?php echo esc_html(scc_parsidate('Y M d', $parts[1], 'per')) ?></span>
            </div>
            <?php endif; ?>
            <div class="col-span-1 pb-6 max-md:pb-4 flex items-start justify-between border-b border-[#E4E3E1]">
                <span class="text-base max-md:text-sm text-secondary-400 font-medium">مهلت استفاده:</span>
                <span class="text-base max-md:text-sm text-gray-700 font-bold">1 سال</span>
            </div>
            <div class="col-span-1 pb-6 max-md:pb-4 flex items-start justify-between border-b border-[#E4E3E1]">
                <span class="text-base max-md:text-sm text-secondary-400 font-medium">امتیاز:</span>
                <span class="text-base max-md:text-sm text-gray-700 font-bold"><?php echo number_format(floatval($parts[0])) ?></span>
            </div>
        </div>
    </div>
    <?php
}
