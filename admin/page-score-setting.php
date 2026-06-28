<?php
if (!defined('ABSPATH')) exit;

function scc_page_score_setting()
{
    $stagnantScore = get_option('stagnantScore', 250);
    $buyScore      = get_option('buyScore', 10);
    ?>
    <div class="wrap scc-admin-wrap">
        <h1 class="scc-page-title">
            <span class="dashicons dashicons-chart-bar"></span>
            تنظیمات امتیازدهی
        </h1>

        <div class="scc-card scc-settings-card">
            <div class="scc-card-header">
                <h2>پیکربندی سیستم امتیازدهی</h2>
                <p class="scc-card-desc">این تنظیمات بر نحوه تخصیص امتیاز به اعضای باشگاه تأثیر می‌گذارد.</p>
            </div>

            <div class="scc-settings-grid">
                <div class="scc-setting-item">
                    <div class="scc-setting-icon">🎯</div>
                    <div class="scc-setting-body">
                        <label for="stagnant-score" class="scc-label">امتیاز اولیه (راکد)</label>
                        <p class="scc-setting-desc">امتیازی که هنگام ثبت‌نام به کاربر جدید تعلق می‌گیرد</p>
                        <input type="number" id="stagnant-score" class="scc-input" value="<?php echo esc_attr($stagnantScore) ?>" min="0">
                    </div>
                </div>

                <div class="scc-setting-item">
                    <div class="scc-setting-icon">🛒</div>
                    <div class="scc-setting-body">
                        <label for="buy-score" class="scc-label">امتیاز به ازای هر ۱ میلیون تومان خرید</label>
                        <p class="scc-setting-desc">به ازای هر یک میلیون تومان خرید این مقدار امتیاز داده می‌شود</p>
                        <input type="number" id="buy-score" class="scc-input" value="<?php echo esc_attr($buyScore) ?>" min="0">
                    </div>
                </div>
            </div>

            <div class="scc-levels-info">
                <h3>سطوح باشگاه</h3>
                <div class="scc-levels-grid">
                    <div class="scc-level-info-card scc-level-bronze">
                        <span class="scc-level-emoji">🥉</span>
                        <strong>برنزی</strong>
                        <span>250 – 499 امتیاز</span>
                        <span class="scc-discount">تخفیف ۱.۵٪</span>
                    </div>
                    <div class="scc-level-info-card scc-level-silver">
                        <span class="scc-level-emoji">🥈</span>
                        <strong>نقره‌ای</strong>
                        <span>500 – 3999 امتیاز</span>
                        <span class="scc-discount">تخفیف ۲٪</span>
                    </div>
                    <div class="scc-level-info-card scc-level-gold">
                        <span class="scc-level-emoji">🥇</span>
                        <strong>طلایی</strong>
                        <span>4000 – 9999 امتیاز</span>
                        <span class="scc-discount">تخفیف ۳٪</span>
                    </div>
                    <div class="scc-level-info-card scc-level-platinum">
                        <span class="scc-level-emoji">💎</span>
                        <strong>پلاتینیوم</strong>
                        <span>۱۰۰۰۰+ امتیاز</span>
                        <span class="scc-discount">تخفیف ۴٪</span>
                    </div>
                </div>
            </div>

            <div class="scc-form-actions">
                <button onclick="sccSaveSettings()" class="button button-primary scc-btn-save" id="scc-save-btn">
                    <span class="dashicons dashicons-yes"></span>
                    ذخیره تنظیمات
                </button>
                <span id="scc-save-msg" class="scc-save-msg"></span>
            </div>
        </div>
    </div>

    <script>
    function sccSaveSettings() {
        var btn = document.getElementById('scc-save-btn');
        var msg = document.getElementById('scc-save-msg');
        btn.disabled = true;
        btn.innerHTML = '<span class="dashicons dashicons-update scc-spin"></span> در حال ذخیره...';

        jQuery.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'set_score_setting_action',
                stagnant_score: document.getElementById('stagnant-score').value,
                buy_score: document.getElementById('buy-score').value
            },
            success: function() {
                btn.disabled = false;
                btn.innerHTML = '<span class="dashicons dashicons-yes"></span> ذخیره تنظیمات';
                msg.textContent = '✅ تنظیمات با موفقیت ذخیره شد';
                msg.className = 'scc-save-msg scc-msg-success';
                setTimeout(() => { msg.textContent = ''; msg.className = 'scc-save-msg'; }, 3000);
            }
        });
    }
    </script>
    <?php
}
