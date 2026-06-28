<?php
if (!defined('ABSPATH')) exit;

require_once SCC_PLUGIN_DIR . 'utils/jdf.php';

if (!function_exists('checkUserLogin')) {
    function checkUserLogin()
    {
        if (!is_user_logged_in()) {
            ?>
            <script>window.location.href = '/login'</script>
            <?php
        }
    }
}

if (!function_exists('convert2english')) {
    function convert2english($string, $rangeStart = 0, $rangeEnd = 10)
    {
        $newNumbers = range($rangeStart, $rangeEnd);
        $persianDecimal = ['&#1776;', '&#1777;', '&#1778;', '&#1779;', '&#1780;', '&#1781;', '&#1782;', '&#1783;', '&#1784;', '&#1785;'];
        $arabicDecimal  = ['&#1632;', '&#1633;', '&#1634;', '&#1635;', '&#1636;', '&#1637;', '&#1638;', '&#1639;', '&#1640;', '&#1641;'];
        $arabic  = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $string = str_replace($persianDecimal, $newNumbers, $string);
        $string = str_replace($arabicDecimal, $newNumbers, $string);
        $string = str_replace($arabic, $newNumbers, $string);
        return str_replace($persian, $newNumbers, $string);
    }
}

if (!function_exists('parsidate')) {
    function parsidate($format, $date, $lang = 'fa')
    {
        if (empty($date)) return '';
        $timestamp = is_numeric($date) ? (int)$date : strtotime($date);
        $tr = ($lang === 'per') ? 'fa' : 'en';
        return jdatejdf($format, $timestamp, '', 'Asia/Tehran', $tr);
    }
}

function scc_get_user_level($stagnantScore)
{
    if ($stagnantScore >= 10000) return ['level' => 4, 'name' => 'پلاتینیوم', 'class' => 'platinum'];
    if ($stagnantScore >= 4000) return ['level' => 3, 'name' => 'طلایی', 'class' => 'gold'];
    if ($stagnantScore >= 500)  return ['level' => 2, 'name' => 'نقره‌ای', 'class' => 'silver'];
    return ['level' => 1, 'name' => 'برنزی', 'class' => 'bronze'];
}

function scc_render_dashboard_sidebar($activePage = '')
{
    global $assets;
    $assets = SCC_PLUGIN_URL . 'assets';
    $user = wp_get_current_user();
    $name = $activePage;
    include SCC_PLUGIN_DIR . 'templates/dashboard-sidebar.php';
}

function scc_create_pages()
{
    $pages = [
        'customers-club'              => 'باشگاه مشتریان',
        'customers-club-gifts'        => 'جایزه‌های دریافتی',
        'customers-club-score-request'=> 'درخواست امتیاز',
        'customers-club-faq'          => 'پرسش‌های متداول',
        'customers-club-terms'        => 'توضیحات و قوانین',
        'customers-club-levels'       => 'سطوح باشگاه',
    ];

    foreach ($pages as $slug => $title) {
        if (!get_page_by_path($slug)) {
            wp_insert_post([
                'post_title'   => $title,
                'post_name'    => $slug,
                'post_status'  => 'publish',
                'post_type'    => 'page',
                'post_content' => '',
            ]);
        }
    }
}
