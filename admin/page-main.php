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

        <!-- Hero -->
        <div class="scc-hero">
            <div class="scc-hero-text">
                <h1 class="scc-hero-title">
                    <span class="dashicons dashicons-buddicons-buddypress-logo"></span>
                    باشگاه مشتریان سعادت
                </h1>
                <p class="scc-hero-sub">مدیریت اعضا، امتیازها و مزایای باشگاه مشتریان</p>
            </div>
            <div class="scc-hero-badge">📊 مجموع اعضا: <?php echo count($users) ?></div>
        </div>

        <!-- Stats -->
        <div class="scc-stats-grid">
            <div class="scc-stat-card scc-stat-total">
                <div class="scc-stat-icon-wrap">👥</div>
                <div>
                    <span class="scc-stat-number"><?php echo count($users) ?></span>
                    <span class="scc-stat-label">کل اعضا</span>
                </div>
            </div>
            <div class="scc-stat-card scc-stat-bronze">
                <div class="scc-stat-icon-wrap">🥉</div>
                <div>
                    <span class="scc-stat-number"><?php echo $counts['bronze'] ?></span>
                    <span class="scc-stat-label">سطح برنزی</span>
                </div>
            </div>
            <div class="scc-stat-card scc-stat-silver">
                <div class="scc-stat-icon-wrap">🥈</div>
                <div>
                    <span class="scc-stat-number"><?php echo $counts['silver'] ?></span>
                    <span class="scc-stat-label">سطح نقره‌ای</span>
                </div>
            </div>
            <div class="scc-stat-card scc-stat-gold">
                <div class="scc-stat-icon-wrap">🥇</div>
                <div>
                    <span class="scc-stat-number"><?php echo $counts['gold'] ?></span>
                    <span class="scc-stat-label">سطح طلایی</span>
                </div>
            </div>
            <div class="scc-stat-card scc-stat-platinum">
                <div class="scc-stat-icon-wrap">💎</div>
                <div>
                    <span class="scc-stat-number"><?php echo $counts['platinum'] ?></span>
                    <span class="scc-stat-label">پلاتینیوم</span>
                </div>
            </div>
        </div>

        <!-- Members table -->
        <div class="scc-card">
            <div class="scc-card-header">
                <h2><span class="dashicons dashicons-list-view"></span> لیست اعضای باشگاه</h2>
                <div class="scc-search-wrap">
                    <span class="dashicons dashicons-search"></span>
                    <input type="text" id="scc-search" placeholder="جستجو در اعضا..." class="scc-search-input">
                </div>
            </div>
            <div class="scc-table-wrapper">
                <table class="scc-table" id="scc-members-table">
                    <thead>
                        <tr>
                            <th style="width:48px;text-align:center">#</th>
                            <th>نام عضو</th>
                            <th>شماره مشتری</th>
                            <th>شماره تلفن</th>
                            <th>امتیاز راکد</th>
                            <th>امتیاز جاری</th>
                            <th>سطح</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $i => $user) :
                        $meta           = get_user_meta($user->ID);
                        $customerNumber = $meta['customerNumber'][0] ?? ('—');
                        $stagnantScore  = floatval($meta['stagnantScore'][0] ?? 0);
                        $currentScore   = floatval($meta['currentScore'][0] ?? 0);
                        $phone          = $meta['phone'][0] ?? ($user->user_login ?? '—');
                        $levelInfo      = scc_get_user_level($stagnantScore);
                    ?>
                        <tr>
                            <td style="text-align:center;color:#94A3B8;font-size:12px"><?php echo $i + 1 ?></td>
                            <td>
                                <strong><?php echo esc_html($user->display_name) ?></strong>
                                <div style="font-size:12px;color:#94A3B8;margin-top:2px"><?php echo esc_html($user->user_email) ?></div>
                            </td>
                            <td><code><?php echo esc_html($customerNumber) ?></code></td>
                            <td><?php echo esc_html($phone) ?></td>
                            <td><strong><?php echo number_format($stagnantScore) ?></strong></td>
                            <td><?php echo number_format($currentScore) ?></td>
                            <td>
                                <span class="scc-level-badge scc-level-<?php echo $levelInfo['class'] ?>">
                                    <?php echo $levelInfo['name'] ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=scc-set-score&user_id=' . $user->ID) ?>"
                                   class="scc-action-link">
                                    <span class="dashicons dashicons-edit" style="font-size:14px;width:14px;height:14px"></span>
                                    ویرایش امتیاز
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('scc-search').addEventListener('input', function () {
        var q = this.value.toLowerCase();
        document.querySelectorAll('#scc-members-table tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
        });
    });
    </script>
    <?php
}
