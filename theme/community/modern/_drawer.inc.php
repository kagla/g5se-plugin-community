<?php
/*
 * 햄버거 좌측 슬라이드 패널 — gnuboard 메뉴 DB 2depth 까지 펼침.
 * _nav.inc.php 가 require_once. 마크업 + CSS + JS 자체 포함.
 */
if (!defined('_GNUBOARD_')) return;

require_once __DIR__.'/_helpers.inc.php';

global $config, $member;

$drawer_menu = function_exists('get_menu_db') ? get_menu_db(0, true) : [];
?>
<button type="button" id="m-drawer-toggle" class="m-drawer-toggle" aria-label="메뉴 열기" aria-controls="m-drawer">
    <i class="fa fa-bars" aria-hidden="true"></i>
</button>
<div id="m-drawer-backdrop" class="m-drawer-backdrop" hidden></div>
<aside id="m-drawer" class="m-drawer" role="dialog" aria-modal="true" aria-label="전체 메뉴" hidden>
    <header class="m-drawer-head">
        <a href="<?php echo G5_URL; ?>" class="m-drawer-brand">
            <?php echo htmlspecialchars(get_text((string)($config['cf_title'] ?? 'g5se')), ENT_QUOTES, 'UTF-8'); ?>
        </a>
        <button type="button" class="m-drawer-close" aria-label="메뉴 닫기">✕</button>
    </header>
    <nav class="m-drawer-nav">
        <?php if (empty($drawer_menu)) { ?>
            <p class="m-drawer-empty">등록된 메뉴가 없습니다.</p>
        <?php } else { ?>
            <ul class="m-drawer-list">
            <?php foreach ($drawer_menu as $menu) {
                $name = (string)($menu['me_name'] ?? '');
                $link = (string)($menu['me_link'] ?? '#');
                $children = isset($menu['submenu']) && is_array($menu['submenu']) ? $menu['submenu'] : [];
            ?>
                <li class="m-drawer-item">
                    <a class="m-drawer-link" href="<?php echo htmlspecialchars($link, ENT_QUOTES, 'UTF-8'); ?>">
                        <span class="m-drawer-emoji" aria-hidden="true"><?php echo community_menu_emoji($name); ?></span>
                        <span class="m-drawer-name"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></span>
                    </a>
                    <?php if (!empty($children)) { ?>
                        <ul class="m-drawer-sublist">
                        <?php foreach ($children as $sub) { ?>
                            <li>
                                <a href="<?php echo htmlspecialchars((string)($sub['me_link'] ?? '#'), ENT_QUOTES, 'UTF-8'); ?>">
                                    <?php echo htmlspecialchars((string)($sub['me_name'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                                </a>
                            </li>
                        <?php } ?>
                        </ul>
                    <?php } ?>
                </li>
            <?php } ?>
            </ul>
        <?php } ?>
    </nav>
    <footer class="m-drawer-foot">
        <?php if (!empty($member['mb_id'])) { ?>
            <span class="m-drawer-foot-user"><?php echo htmlspecialchars(get_text((string)($member['mb_nick'] ?? '')), ENT_QUOTES, 'UTF-8'); ?> 님</span>
            <a href="<?php echo G5_BBS_URL; ?>/logout.php" class="m-drawer-foot-link">로그아웃</a>
        <?php } else { ?>
            <a href="<?php echo G5_BBS_URL; ?>/login.php" class="m-drawer-foot-link">로그인</a>
            <a href="<?php echo G5_BBS_URL; ?>/register.php" class="m-drawer-foot-link">회원가입</a>
        <?php } ?>
    </footer>
</aside>
<style>
/* hidden 속성 강제 — author CSS 의 display:flex 가 user-agent [hidden] 을 덮는 것 차단 */
.m-drawer[hidden],
.m-drawer-backdrop[hidden] { display: none !important; }

.m-drawer-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px; height: 40px;
    background: transparent;
    border: 0;
    border-radius: 8px;
    cursor: pointer;
    color: var(--m-text);
    font-size: 18px;
}
.m-drawer-toggle:hover { background: var(--m-surface-2); }
.m-drawer-backdrop {
    position: fixed; inset: 0;
    background: rgba(0,0,0,0.4);
    z-index: 9998;
    opacity: 0;
    transition: opacity .18s ease;
}
.m-drawer-backdrop.is-open { opacity: 1; }
.m-drawer {
    position: fixed; top: 0; bottom: 0; left: 0;
    width: 320px;
    background: var(--m-surface);
    z-index: 9999;
    transform: translateX(-100%);
    transition: transform .22s cubic-bezier(0.4,0,0.2,1);
    display: flex; flex-direction: column;
    box-shadow: 4px 0 24px -4px rgba(0,0,0,0.15);
}
.m-drawer.is-open { transform: translateX(0); }
.m-drawer-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 18px;
    border-bottom: 1px solid var(--m-border);
}
.m-drawer-brand {
    font-size: var(--m-text-lg);
    font-weight: 700;
    color: var(--m-accent);
    text-decoration: none;
}
.m-drawer-close {
    background: transparent; border: 0;
    font-size: 16px; cursor: pointer;
    color: var(--m-text-muted);
    padding: 6px 10px; border-radius: 6px;
}
.m-drawer-close:hover { background: var(--m-surface-2); color: var(--m-text); }
.m-drawer-nav { flex: 1; overflow-y: auto; padding: 8px 0; }
.m-drawer-empty { padding: 16px 18px; color: var(--m-text-muted); font-size: var(--m-text-sm); }
.m-drawer-list { list-style: none; margin: 0; padding: 0; }
.m-drawer-link {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 18px;
    color: var(--m-text);
    text-decoration: none;
    font-size: var(--m-text-md);
    font-weight: 600;
}
.m-drawer-link:hover { background: var(--m-primary-soft); color: var(--m-primary); }
.m-drawer-emoji { font-size: 18px; }
.m-drawer-sublist { list-style: none; margin: 0; padding: 0 0 8px 40px; }
.m-drawer-sublist li a {
    display: block;
    padding: 8px 12px;
    font-size: var(--m-text-base);
    color: var(--m-text-soft);
    text-decoration: none;
    border-radius: 6px;
}
.m-drawer-sublist li a:hover { background: var(--m-surface-2); color: var(--m-text); }
.m-drawer-foot {
    display: flex; gap: 12px; align-items: center;
    padding: 14px 18px;
    border-top: 1px solid var(--m-border);
    font-size: var(--m-text-base);
}
.m-drawer-foot-user { color: var(--m-text-muted); flex: 1; }
.m-drawer-foot-link {
    color: var(--m-primary);
    text-decoration: none;
    font-weight: 600;
}
@media (max-width: 640px) {
    .m-drawer { width: 85vw; max-width: 320px; }
}
</style>
<script>
(function () {
    var toggle = document.getElementById('m-drawer-toggle');
    var drawer = document.getElementById('m-drawer');
    var backdrop = document.getElementById('m-drawer-backdrop');
    var closeBtn = drawer ? drawer.querySelector('.m-drawer-close') : null;
    if (!toggle || !drawer || !backdrop) return;

    function open() {
        drawer.hidden = false;
        backdrop.hidden = false;
        // 다음 프레임에 transition 트리거
        requestAnimationFrame(function () {
            drawer.classList.add('is-open');
            backdrop.classList.add('is-open');
        });
        document.body.style.overflow = 'hidden';
    }
    function close() {
        drawer.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        document.body.style.overflow = '';
        // transition 끝나면 hidden 처리 (재진입 시 transform 점프 방지)
        setTimeout(function () {
            if (!drawer.classList.contains('is-open')) {
                drawer.hidden = true;
                backdrop.hidden = true;
            }
        }, 240);
    }
    toggle.addEventListener('click', function (e) {
        e.preventDefault();
        if (drawer.hidden) open(); else close();
    });
    backdrop.addEventListener('click', close);
    if (closeBtn) closeBtn.addEventListener('click', close);
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !drawer.hidden) close();
    });
})();
</script>
