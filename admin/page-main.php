<?php
if (!defined('ABSPATH')) exit;

function scc_page_main()
{
    $users = get_users(['number' => -1]);

    $counts = ['bronze' => 0, 'silver' => 0, 'gold' => 0, 'platinum' => 0];
    foreach ($users as $u) {
        $s = floatval(get_user_meta($u->ID, 'stagnantScore', true));
        $l = scc_get_user_level($s);
        $counts[$l['class']]++;
    }
    ?>
    <div class="wrap scc-admin-wrap">
        <h1 class="scc-page-title">
            <span class="dashicons dashicons-buddicons-buddypress-logo"></span>
            باشگاه مشتریان
        </h1>

        <!-- Stats Cards -->
        <div class="scc-stats-grid">
            <div class="scc-stat-card scc-stat-total">
                <div class="scc-stat-icon">👥</div>
                <div class="scc-stat-info">
                    <span class="scc-stat-number"><?php echo count($users) ?></span>
                    <span class="scc-stat-label">کل اعضا</span>
                </div>
            </div>
            <div class="scc-stat-card scc-stat-bronze">
                <div class="scc-stat-icon">🥉</div>
                <div class="scc-stat-info">
                    <span class="scc-stat-number"><?php echo $counts['bronze'] ?></span>
                    <span class="scc-stat-label">برنزی</span>
                </div>
            </div>
            <div class="scc-stat-card scc-stat-silver">
                <div class="scc-stat-icon">🥈</div>
                <div class="scc-stat-info">
                    <span class="scc-stat-number"><?php echo $counts['silver'] ?></span>
                    <span class="scc-stat-label">نقره‌ای</span>
                </div>
            </div>
            <div class="scc-stat-card scc-stat-gold">
                <div class="scc-stat-icon">🥇</div>
                <div class="scc-stat-info">
                    <span class="scc-stat-number"><?php echo $counts['gold'] ?></span>
                    <span class="scc-stat-label">طلایی</span>
                </div>
            </div>
            <div class="scc-stat-card scc-stat-platinum">
                <div class="scc-stat-icon">💎</div>
                <div class="scc-stat-info">
                    <span class="scc-stat-number"><?php echo $counts['platinum'] ?></span>
                    <span class="scc-stat-label">پلاتینیوم</span>
                </div>
            </div>
        </div>

        <!-- Members Table -->
        <div class="scc-card">
            <div class="scc-card-header">
                <h2>لیست اعضای باشگاه</h2>
                <input type="text" id="scc-search" placeholder="جستجو نام یا شماره مشتری..." class="scc-search-input">
            </div>
            <div class="scc-table-wrapper">
                <table class="scc-table" id="scc-members-table">
                    <thead>
                        <tr>
                            <th>شماره مشتری</th>
                            <th>نام</th>
                            <th>شماره تلفن</th>
                            <th>امتیاز راکد</th>
                            <th>امتیاز جاری</th>
                            <th>سطح عضویت</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user) :
                        $meta = get_user_meta($user->ID);
                        $customerNumber = $meta['customerNumber'][0] ?? ('361360000000' . $user->ID);
                        $stagnantScore  = floatval($meta['stagnantScore'][0] ?? 0);
                        $currentScore   = floatval($meta['currentScore'][0] ?? 0);
                        $phone          = $meta['phone'][0] ?? ($user->user_login ?? '—');
                        $levelInfo      = scc_get_user_level($stagnantScore);
                    ?>
                        <tr>
                            <td><code><?php echo esc_html($customerNumber) ?></code></td>
                            <td><strong><?php echo esc_html($user->display_name) ?></strong></td>
                            <td><?php echo esc_html($phone) ?></td>
                            <td><?php echo number_format($stagnantScore) ?></td>
                            <td><?php echo number_format($currentScore) ?></td>
                            <td>
                                <span class="scc-level-badge scc-level-<?php echo $levelInfo['class'] ?>">
                                    <?php echo $levelInfo['name'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=scc-set-score&user_id=' . $user->ID) ?>"
                                   class="button button-small">ویرایش امتیاز</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('scc-search').addEventListener('input', function() {
        var q = this.value.toLowerCase();
        document.querySelectorAll('#scc-members-table tbody tr').forEach(function(row) {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
    </script>
    <?php
}
