<?php
if (!defined('ABSPATH')) exit;

function scc_page_set_score()
{
    $preselectedId = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
    $users = get_users(['number' => -1, 'fields' => ['ID', 'display_name', 'user_login']]);
    ?>
    <div class="wrap scc-admin-wrap">
        <h1 class="scc-page-title">
            <span class="dashicons dashicons-editor-spellcheck"></span>
            تغییر امتیاز کاربر
        </h1>

        <div class="scc-two-col">

            <!-- Increase Score -->
            <div class="scc-card">
                <div class="scc-card-header scc-card-header-green">
                    <h2>➕ افزایش امتیاز</h2>
                </div>
                <div class="scc-form">
                    <div class="scc-form-group">
                        <label class="scc-label">انتخاب کاربر</label>
                        <select id="inc-user-id" class="scc-select">
                            <option value="">— انتخاب کنید —</option>
                            <?php foreach ($users as $u) : ?>
                                <option value="<?php echo $u->ID ?>" <?php selected($preselectedId, $u->ID) ?>>
                                    <?php echo esc_html($u->display_name . ' (' . $u->user_login . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if ($preselectedId) : ?>
                    <div class="scc-form-group scc-user-info-box" id="inc-user-info">
                        <?php
                        $s = floatval(get_user_meta($preselectedId, 'stagnantScore', true));
                        $c = floatval(get_user_meta($preselectedId, 'currentScore', true));
                        $l = scc_get_user_level($s);
                        ?>
                        <p>امتیاز راکد: <strong><?php echo number_format($s) ?></strong></p>
                        <p>امتیاز جاری: <strong><?php echo number_format($c) ?></strong></p>
                        <p>سطح: <span class="scc-level-badge scc-level-<?php echo $l['class'] ?>"><?php echo $l['name'] ?></span></p>
                    </div>
                    <?php endif; ?>
                    <div class="scc-form-group">
                        <label class="scc-label">مقدار افزایش امتیاز</label>
                        <input type="number" id="increase-score" class="scc-input" placeholder="مثال: 100" min="1">
                    </div>
                    <button onclick="sccIncreaseScore()" class="button button-primary scc-btn-action">
                        <span class="dashicons dashicons-plus-alt"></span> افزایش امتیاز
                    </button>
                    <p id="inc-msg" class="scc-action-msg"></p>
                </div>
            </div>

            <!-- Decrease Score -->
            <div class="scc-card">
                <div class="scc-card-header scc-card-header-red">
                    <h2>➖ کاهش امتیاز</h2>
                </div>
                <div class="scc-form">
                    <div class="scc-form-group">
                        <label class="scc-label">انتخاب کاربر</label>
                        <select id="dec-user-id" class="scc-select">
                            <option value="">— انتخاب کنید —</option>
                            <?php foreach ($users as $u) : ?>
                                <option value="<?php echo $u->ID ?>" <?php selected($preselectedId, $u->ID) ?>>
                                    <?php echo esc_html($u->display_name . ' (' . $u->user_login . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="scc-form-group">
                        <label class="scc-label">مقدار کاهش امتیاز</label>
                        <input type="number" id="decrease-score" class="scc-input" placeholder="مثال: 50" min="1">
                    </div>
                    <button onclick="sccDecreaseScore()" class="button button-primary scc-btn-action scc-btn-danger">
                        <span class="dashicons dashicons-minus"></span> کاهش امتیاز
                    </button>
                    <p id="dec-msg" class="scc-action-msg"></p>
                </div>
            </div>

        </div>
    </div>

    <script>
    function sccIncreaseScore() {
        var userId = document.getElementById('inc-user-id').value;
        var score  = document.getElementById('increase-score').value;
        var msg    = document.getElementById('inc-msg');
        if (!userId || !score) { msg.textContent = '⚠️ لطفاً کاربر و مقدار امتیاز را وارد کنید'; msg.className='scc-action-msg scc-msg-warn'; return; }
        jQuery.ajax({
            url: ajaxurl, type: 'POST',
            data: { action: 'increase_user_score_action', userId: userId, increaseScore: score },
            success: function() {
                msg.textContent = '✅ امتیاز با موفقیت افزایش یافت';
                msg.className = 'scc-action-msg scc-msg-success';
                document.getElementById('increase-score').value = '';
            }
        });
    }

    function sccDecreaseScore() {
        var userId = document.getElementById('dec-user-id').value;
        var score  = document.getElementById('decrease-score').value;
        var msg    = document.getElementById('dec-msg');
        if (!userId || !score) { msg.textContent = '⚠️ لطفاً کاربر و مقدار امتیاز را وارد کنید'; msg.className='scc-action-msg scc-msg-warn'; return; }
        jQuery.ajax({
            url: ajaxurl, type: 'POST',
            data: { action: 'decrease_user_score_action', userId: userId, decreaseScore: score },
            success: function() {
                msg.textContent = '✅ امتیاز با موفقیت کاهش یافت';
                msg.className = 'scc-action-msg scc-msg-success';
                document.getElementById('decrease-score').value = '';
            }
        });
    }
    </script>
    <?php
}
