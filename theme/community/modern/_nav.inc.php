<?php
/*
 * community 테마 nav 헤더 — 햄버거(좌) + 브랜드 + 가로 아이콘 메뉴(PC) + 검색 + 로그인.
 * 인스피레이션: 272.kr (커뮤니티 친화 톤).
 *
 * 구성:
 *   - 상단: 프로모 배너 (cf_intro 기반, dismissable)
 *   - 메인: ☰ 햄버거 + 브랜드 + 가로 메뉴 + 검색 + 로그인/회원가입
 */
if (!defined('_GNUBOARD_')) return;

global $is_member, $member, $config;

require_once __DIR__.'/_helpers.inc.php';

$_nav_menu = function_exists('get_menu_db') ? get_menu_db(0, true) : [];
// 1차 가로 메뉴는 상위 4개만 (heuristic)
$_nav_top = array_slice($_nav_menu, 0, 4);
?>

<?php require __DIR__.'/_promo_banner.inc.php'; ?>

<header class="m-nav">
    <div class="m-nav-inner">
        <?php require __DIR__.'/_drawer.inc.php'; ?>

        <a href="<?php echo G5_URL; ?>" class="m-brand">
            <?php echo htmlspecialchars(get_text((string)($config['cf_title'] ?? 'g5se')), ENT_QUOTES, 'UTF-8'); ?>
        </a>

        <nav class="m-nav-top" aria-label="주요 메뉴">
            <ul>
            <?php foreach ($_nav_top as $menu) {
                $name = (string)($menu['me_name'] ?? '');
                $link = (string)($menu['me_link'] ?? '#');
            ?>
                <li>
                    <a href="<?php echo htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?>" class="m-nav-top-link">
                        <span aria-hidden="true"><?php echo community_menu_emoji($name); ?></span>
                        <span><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></span>
                    </a>
                </li>
            <?php } ?>
            </ul>
        </nav>

        <form class="m-nav-search" method="get" action="<?php echo G5_BBS_URL; ?>/search.php" role="search">
            <input type="hidden" name="sfl" value="wr_subject||wr_content">
            <input type="hidden" name="sop" value="and">
            <input type="search" name="stx" placeholder="검색…" aria-label="사이트 검색" class="m-nav-search-input">
            <button type="submit" class="m-nav-search-btn" aria-label="검색"><i class="fa fa-search" aria-hidden="true"></i></button>
        </form>

        <div class="m-nav-auth">
            <?php if ($is_member) { ?>
                <a href="<?php echo G5_BBS_URL; ?>/logout.php" class="m-btn m-btn-ghost">로그아웃</a>
            <?php } else { ?>
                <a href="<?php echo G5_BBS_URL; ?>/login.php" class="m-btn m-btn-ghost">로그인</a>
                <a href="<?php echo G5_BBS_URL; ?>/register.php" class="m-btn m-btn-primary-sm">회원가입</a>
            <?php } ?>
        </div>
    </div>
</header>

<style>
.m-nav {
    background: var(--m-surface);
    border-bottom: 1px solid var(--m-border);
    position: sticky; top: 0; z-index: 100;
}
.m-nav-inner {
    max-width: var(--m-max-7xl);
    margin: 0 auto;
    padding: 10px 20px;
    display: flex; align-items: center; gap: 14px;
}
.m-brand {
    font-size: var(--m-text-xl);
    font-weight: 800;
    color: var(--m-accent);
    text-decoration: none;
    white-space: nowrap;
}
.m-nav-top { flex: 1; min-width: 0; }
.m-nav-top ul { display: flex; gap: 6px; list-style: none; margin: 0; padding: 0; }
.m-nav-top-link {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 12px;
    border-radius: 8px;
    color: var(--m-text);
    text-decoration: none;
    font-size: var(--m-text-md);
    font-weight: 600;
}
.m-nav-top-link:hover { background: var(--m-primary-soft); color: var(--m-primary); }

.m-nav-search {
    display: flex; align-items: center;
    background: var(--m-surface-2);
    border-radius: 8px;
    padding: 4px 8px;
    flex-shrink: 0;
}
.m-nav-search-input {
    background: transparent; border: 0; outline: none;
    color: var(--m-text);
    padding: 6px 8px;
    width: 160px;
    font-size: var(--m-text-base);
}
.m-nav-search-btn {
    background: transparent; border: 0; cursor: pointer;
    color: var(--m-text-muted);
    padding: 6px;
}
.m-nav-search-btn:hover { color: var(--m-primary); }

.m-nav-auth { display: flex; gap: 6px; flex-shrink: 0; }
.m-btn {
    display: inline-flex; align-items: center;
    padding: 8px 14px;
    border-radius: 8px;
    font-size: var(--m-text-base);
    font-weight: 600;
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
}
.m-btn-ghost {
    color: var(--m-text);
    border-color: var(--m-border);
    background: var(--m-surface);
}
.m-btn-ghost:hover { background: var(--m-surface-2); border-color: var(--m-border-hover); }
.m-btn-primary-sm {
    background: var(--m-primary);
    color: #fff;
    border-color: var(--m-primary);
}
.m-btn-primary-sm:hover { background: var(--m-primary-hover); border-color: var(--m-primary-hover); }

/* 반응형: 1024 이하 검색 인풋 좁힘, 768 이하 가로 메뉴 숨김 (햄버거로) */
@media (max-width: 1024px) {
    .m-nav-search-input { width: 120px; }
}
@media (max-width: 768px) {
    .m-nav-top { display: none; }
    .m-nav-search-input { width: 100px; }
    .m-brand { font-size: var(--m-text-lg); }
}
@media (max-width: 480px) {
    .m-nav-inner { gap: 8px; padding: 8px 12px; }
    .m-nav-search { display: none; }  /* 480 이하 검색 아예 숨김 — 메인페이지에서 별도 진입 */
    .m-btn { padding: 6px 10px; font-size: var(--m-text-sm); }
}
</style>
