<?php
/*
 * community 테마 footer — 사이트 설명 + 빠른 링크 + 카피라이트.
 */
if (!defined('_GNUBOARD_')) return;

global $config;

$_ft_company = trim((string)($config['cf_company_name'] ?? ''));
$_ft_addr    = trim((string)($config['cf_company_addr'] ?? ''));
$_ft_owner   = trim((string)($config['cf_company_owner'] ?? ''));
?>
<footer class="m-footer">
    <div class="m-footer-inner">
        <div class="m-footer-about">
            <h3 class="m-footer-brand"><?php echo htmlspecialchars(get_text((string)($config['cf_title'] ?? 'g5se')), ENT_QUOTES, 'UTF-8'); ?></h3>
            <?php if ($_ft_company !== '') { ?>
                <p class="m-footer-line"><?php echo htmlspecialchars($_ft_company, ENT_QUOTES, 'UTF-8'); ?><?php if ($_ft_owner !== '') echo ' / 대표 '.htmlspecialchars($_ft_owner, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php } ?>
            <?php if ($_ft_addr !== '') { ?>
                <p class="m-footer-line"><?php echo htmlspecialchars($_ft_addr, ENT_QUOTES, 'UTF-8'); ?></p>
            <?php } ?>
        </div>
        <nav class="m-footer-links" aria-label="빠른 링크">
            <a href="<?php echo G5_BBS_URL; ?>/current_connect.php">접속자</a>
            <a href="<?php echo G5_BBS_URL; ?>/faq.php">FAQ</a>
            <a href="<?php echo G5_BBS_URL; ?>/content.php?co_id=company">회사정보</a>
            <a href="<?php echo G5_BBS_URL; ?>/content.php?co_id=provision">이용약관</a>
            <a href="<?php echo G5_BBS_URL; ?>/content.php?co_id=privacy">개인정보처리방침</a>
        </nav>
    </div>
    <div class="m-footer-copy">
        <span>Powered by <a href="https://sir.kr/" rel="noopener">gnuboard5se</a></span>
        <span>© <?php echo date('Y'); ?> <?php echo htmlspecialchars(get_text((string)($config['cf_title'] ?? '')), ENT_QUOTES, 'UTF-8'); ?>.</span>
    </div>
</footer>
<style>
.m-footer {
    background: var(--m-surface-2);
    border-top: 1px solid var(--m-border);
    padding: 32px 0 18px;
    margin-top: 48px;
    color: var(--m-text-soft);
    font-size: var(--m-text-sm);
}
.m-footer-inner {
    max-width: var(--m-max-7xl);
    margin: 0 auto;
    padding: 0 20px;
    display: grid; grid-template-columns: 1fr auto; gap: 24px;
    align-items: start;
}
.m-footer-brand { font-size: var(--m-text-lg); font-weight: 700; color: var(--m-accent); margin: 0 0 6px; }
.m-footer-line { margin: 0 0 4px; }
.m-footer-links { display: flex; flex-wrap: wrap; gap: 14px; }
.m-footer-links a { color: var(--m-text); text-decoration: none; }
.m-footer-links a:hover { color: var(--m-primary); text-decoration: underline; }
.m-footer-copy {
    max-width: var(--m-max-7xl); margin: 24px auto 0; padding: 16px 20px 0;
    border-top: 1px solid var(--m-border);
    color: var(--m-text-muted);
    font-size: var(--m-text-xs);
    display: flex; flex-wrap: wrap; gap: 10px; justify-content: space-between;
}
@media (max-width: 768px) {
    .m-footer-inner { grid-template-columns: 1fr; }
    .m-footer-copy { flex-direction: column; gap: 4px; }
}
</style>
