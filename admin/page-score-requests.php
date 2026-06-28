<?php
if (!defined('ABSPATH')) exit;

function scc_page_score_requests()
{
    $posts = get_posts([
        'numberposts'      => 200,
        'post_type'        => 'scoreRequest',
        'orderby'          => 'date',
        'order'            => 'DESC',
        'suppress_filters' => true,
    ]);
    ?>
    <div class="wrap scc-admin-wrap">
        <h1 class="scc-page-title">
            <span class="dashicons dashicons-list-view"></span>
            درخواست‌های امتیاز
            <span class="scc-count-badge"><?php echo count($posts) ?></span>
        </h1>

        <div class="scc-card">
            <div class="scc-card-header">
                <h2>لیست درخواست‌های دریافتی</h2>
                <input type="text" id="scc-search-req" placeholder="جستجو..." class="scc-search-input">
            </div>
            <?php if (empty($posts)) : ?>
                <div class="scc-empty-state">
                    <span class="dashicons dashicons-clipboard"></span>
                    <p>هنوز هیچ درخواست امتیازی ثبت نشده است.</p>
                </div>
            <?php else : ?>
            <div class="scc-table-wrapper">
                <table class="scc-table" id="scc-req-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>شماره مشتری</th>
                            <th>نام</th>
                            <th>نام خانوادگی</th>
                            <th>تلفن</th>
                            <th>تاریخ فاکتور</th>
                            <th>شماره فاکتور</th>
                            <th>تاریخ ثبت</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($posts as $i => $post) :
                        $meta = get_post_meta($post->ID);
                    ?>
                        <tr>
                            <td><?php echo $i + 1 ?></td>
                            <td><code><?php echo esc_html($meta['customer_number'][0] ?? '—') ?></code></td>
                            <td><?php echo esc_html($meta['first_name'][0] ?? '—') ?></td>
                            <td><?php echo esc_html($meta['last_name'][0] ?? '—') ?></td>
                            <td><?php echo esc_html($meta['phone'][0] ?? '—') ?></td>
                            <td><?php echo esc_html($meta['invoice_date'][0] ?? '—') ?></td>
                            <td><?php echo esc_html($meta['invoice_number'][0] ?? '—') ?></td>
                            <td><?php echo get_the_date('Y/m/d', $post->ID) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <script>
    document.getElementById('scc-search-req') && document.getElementById('scc-search-req').addEventListener('input', function() {
        var q = this.value.toLowerCase();
        document.querySelectorAll('#scc-req-table tbody tr').forEach(function(row) {
            row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
    </script>
    <?php
}
