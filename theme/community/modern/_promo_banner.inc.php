<?php
/*
 * 상단 프로모 배너 — $config['cf_intro'] 의 첫 줄 사용 (1차 구현).
 * dismiss 는 sessionStorage flag (서버 상태 변경 없음).
 */
if (!defined('_GNUBOARD_')) return;

global $config;

$intro = trim((string)($config['cf_intro'] ?? ''));
if ($intro === '') return;

// 첫 줄만 (멀티라인이면 첫 줄)
$first_line = strtok($intro, "\r\n");
if ($first_line === false || $first_line === '') return;
?>
<div id="m-promo-banner" class="m-promo-banner" data-dismiss-key="m-promo-banner-dismissed">
    <div class="m-promo-banner-inner">
        <span class="m-promo-banner-emoji" aria-hidden="true">🎉</span>
        <span class="m-promo-banner-text"><?php echo htmlspecialchars($first_line, ENT_QUOTES, 'UTF-8'); ?></span>
        <button type="button" class="m-promo-banner-close" aria-label="배너 닫기">✕</button>
    </div>
</div>
<style>
.m-promo-banner {
    background: linear-gradient(90deg, var(--m-accent) 0%, var(--m-primary) 100%);
    color: #fff;
    font-size: var(--m-text-sm);
    padding: 8px 0;
}
.m-promo-banner-inner {
    max-width: var(--m-max-7xl);
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.m-promo-banner-text { flex: 1; }
.m-promo-banner-close {
    background: transparent;
    border: 0;
    color: #fff;
    font-size: 14px;
    cursor: pointer;
    padding: 4px 8px;
    border-radius: 4px;
    opacity: 0.85;
}
.m-promo-banner-close:hover { background: rgba(255,255,255,0.15); opacity: 1; }
.m-promo-banner.is-dismissed { display: none; }
@media (max-width: 640px) {
    .m-promo-banner-inner { padding: 0 12px; gap: 6px; }
    .m-promo-banner-text { font-size: 12px; }
}
</style>
<script>
(function () {
    var bar = document.getElementById('m-promo-banner');
    if (!bar) return;
    var key = bar.dataset.dismissKey || 'm-promo-banner-dismissed';
    try {
        if (sessionStorage.getItem(key) === '1') {
            bar.classList.add('is-dismissed');
            return;
        }
    } catch (e) {}
    var btn = bar.querySelector('.m-promo-banner-close');
    if (!btn) return;
    btn.addEventListener('click', function () {
        bar.classList.add('is-dismissed');
        try { sessionStorage.setItem(key, '1'); } catch (e) {}
    });
})();
</script>
