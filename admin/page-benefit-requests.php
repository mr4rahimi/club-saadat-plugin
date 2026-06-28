<?php
if (!defined('ABSPATH')) exit;

function scc_page_benefit_requests()
{
    $posts = get_posts([
        'numberposts'      => 200,
        'post_type'        => 'benefitRequest',
        'orderby'          => 'date',
        'order'            => 'DESC',
        'suppress_filters' => true,
    ]);
    ?>
    <div class="wrap scc-admin-wrap">

        <div class="scc-hero">
            <div class="scc-hero-text">
                <h1 class="scc-hero-title">
                    <span class="dashicons dashicons-awards"></span>
                    درخواست‌های جوایز
                </h1>
                <p class="scc-hero-sub">لیست تمام درخواست‌های دریافت مزایا و جوایز از سوی اعضای باشگاه</p>
            </div>
            <div class="scc-hero-badge">
                <?php echo count($posts) ?> درخواست
            </div>
        </div>

        <div class="scc-card">
            <div class="scc-card-header">
                <h2><span class="dashicons dashicons-awards"></span> لیست درخواست‌ها</h2>
                <div class="scc-search-wrap">
                    <span class="dashicons dashicons-search"></span>
                    <input type="text" id="scc-search-ben" placeholder="جستجو..." class="scc-search-input">
                </div>
            </div>

            <?php if (empty($posts)) : ?>
                <div class="scc-empty-state">
                    <div class="scc-empty-icon"><span class="dashicons dashicons-awards"></span></div>
                    <h3>هنوز درخواستی ثبت نشده</h3>
                    <p>وقتی اعضا درخواست جوایز ارسال کنند، اینجا نمایش داده می‌شود.</p>
                </div>
            <?php else : ?>
            <div class="scc-table-wrapper">
                <table class="scc-table" id="scc-ben-table">
                    <thead>
                        <tr>
                            <th style="width:48px;text-align:center">#</th>
                            <th>شماره مشتری</th>
                            <th>نام</th>
                            <th>نام خانوادگی</th>
                            <th>تلفن</th>
                            <th>مزایای درخواستی</th>
                            <th>تاریخ ثبت</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($posts as $i => $post) :
                        $meta = get_post_meta($post->ID);
                    ?>
                        <tr>
                            <td style="text-align:center;color:#94A3B8;font-size:12px"><?php echo $i + 1 ?></td>
                            <td><code><?php echo esc_html($meta['customer_number'][0] ?? '—') ?></code></td>
                            <td><strong><?php echo esc_html($meta['first_name'][0] ?? '—') ?></strong></td>
                            <td><?php echo esc_html($meta['last_name'][0] ?? '—') ?></td>
                            <td><?php echo esc_html($meta['phone'][0] ?? '—') ?></td>
                            <td>
                                <span style="font-size:12.5px;color:#475569;line-height:1.6">
                                    <?php echo esc_html($meta['benefits'][0] ?? '—') ?>
                                </span>
                            </td>
                            <td style="color:#64748B;font-size:13px"><?php echo get_the_date('Y/m/d', $post->ID) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    var sb = document.getElementById('scc-search-ben');
    if (sb) sb.addEventListener('input', function () {
        var q = this.value.toLowerCase();
        document.querySelectorAll('#scc-ben-table tbody tr').forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
        });
    });
    </script>
    <?php
}
