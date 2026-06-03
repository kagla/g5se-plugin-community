<?php
if (!defined('_INDEX_')) define('_INDEX_', true);
if (!defined('_GNUBOARD_')) exit;

if (G5_IS_MOBILE) {
    include_once(G5_THEME_MOBILE_PATH.'/index.php');
    return;
}

if(G5_COMMUNITY_USE === false) {
    include_once(G5_THEME_SHOP_PATH.'/index.php');
    return;
}

// 공통 모던 디자인 head 주입
require_once(G5_THEME_PATH.'/modern/_head.inc.php');

// gnuboard 의 head/tail 은 sub 버전으로 — 게시판(bbs/board.php)도 head.sub.php 사용하므로
// 동일하게 맞춰 default.css 의 chrome cascade 영향을 제거 (자간 등 미세한 차이 발생 원인 차단).
include_once(G5_PATH.'/head.sub.php');
?>

<div class="m-shell">

    <?php require G5_THEME_PATH.'/modern/_nav.inc.php'; ?>

    <?php
    // 팝업레이어 — admin/newwinform 에서 등록한 newwin 을 메인에서 노출 (legacy head.php 에서
    // _INDEX_ 가드로 include 하던 것을 modern shell 에 직접 이식).
    include G5_BBS_PATH.'/newwin.inc.php';
    ?>

    <main class="m-container" style="padding: 32px 20px 48px;">
        <?php
        // 빠른 [글쓰기] 의 target board: 인증 전용 제외 + 정렬순 첫 번째.
        // (gnuboard5 의 bo_use_homepage 컬럼은 g5se schema 에 없어 사용 불가)
        $_community_write_bo_table = '';
        $_community_write_row = sql_pdo_query(
            "SELECT bo_table FROM `".G5_TABLE_PREFIX."board` ".
            "WHERE bo_use_cert <> 'cert' ORDER BY bo_order ASC, bo_table ASC LIMIT 1"
        )->fetch(PDO::FETCH_ASSOC);
        if (!empty($_community_write_row['bo_table'])) {
            $_community_write_bo_table = (string)$_community_write_row['bo_table'];
        }
        ?>

        <section class="m-hero" aria-label="인사말">
            <div class="m-hero-text">
                <h1 class="m-hero-title">
                    <?php echo htmlspecialchars(get_text((string)($config['cf_title'] ?? 'g5se')), ENT_QUOTES, 'UTF-8'); ?>
                </h1>
                <p class="m-hero-sub">
                    <?php
                        $_hero_intro = trim((string)($config['cf_intro'] ?? ''));
                        if ($_hero_intro === '') $_hero_intro = '읽기 편한 커뮤니티';
                        echo nl2br(htmlspecialchars($_hero_intro, ENT_QUOTES, 'UTF-8'));
                    ?>
                </p>
            </div>
            <div class="m-hero-actions">
                <?php if (!empty($member['mb_id'])) { ?>
                    <?php if ($_community_write_bo_table !== '') { ?>
                        <a href="<?php echo G5_BBS_URL; ?>/write.php?bo_table=<?php echo urlencode($_community_write_bo_table); ?>" class="m-btn m-btn-primary-sm">📝 글쓰기</a>
                    <?php } ?>
                    <a href="<?php echo G5_BBS_URL; ?>/profile.php?mb_id=<?php echo urlencode($member['mb_id']); ?>" class="m-btn m-btn-ghost">내 정보</a>
                <?php } else { ?>
                    <a href="<?php echo G5_BBS_URL; ?>/login.php" class="m-btn m-btn-ghost">로그인</a>
                    <a href="<?php echo G5_BBS_URL; ?>/register.php" class="m-btn m-btn-primary-sm">회원가입</a>
                <?php } ?>
            </div>
        </section>

        <section class="m-quicks" aria-label="빠른 메뉴">
            <?php if ($_community_write_bo_table !== '') { ?>
            <a class="m-quick" href="<?php echo G5_BBS_URL; ?>/write.php?bo_table=<?php echo urlencode($_community_write_bo_table); ?>">
                <span class="m-quick-emoji" aria-hidden="true">📝</span><span class="m-quick-label">글쓰기</span>
            </a>
            <?php } ?>
            <a class="m-quick" href="<?php echo G5_BBS_URL; ?>/new.php">
                <span class="m-quick-emoji" aria-hidden="true">🔥</span><span class="m-quick-label">새글</span>
            </a>
            <a class="m-quick" href="<?php echo G5_BBS_URL; ?>/faq.php">
                <span class="m-quick-emoji" aria-hidden="true">❓</span><span class="m-quick-label">FAQ</span>
            </a>
            <a class="m-quick" href="<?php echo G5_BBS_URL; ?>/current_connect.php">
                <span class="m-quick-emoji" aria-hidden="true">👥</span><span class="m-quick-label">접속자</span>
            </a>
        </section>

        <?php
        // 게시판 카드 그리드 데이터: 인증 전용 제외 + 정렬순 6개.
        // (gnuboard5 의 bo_use_homepage 컬럼은 g5se schema 에 없어 사용 불가)
        $_community_boards = sql_pdo_query(
            "SELECT bo_table, bo_subject, bo_count_write FROM `".G5_TABLE_PREFIX."board` ".
            "WHERE bo_use_cert <> 'cert' ORDER BY bo_order ASC, bo_table ASC LIMIT 6"
        )->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <?php if (!empty($_community_boards)) { ?>
        <section class="m-board-grid" aria-label="게시판">
            <h2 class="m-section-title">📋 게시판</h2>
            <div class="m-board-cards">
            <?php foreach ($_community_boards as $b) {
                $bo_table = (string)$b['bo_table'];
                $bo_subject = (string)$b['bo_subject'];
                $bo_count = (int)$b['bo_count_write'];
                $emoji = community_menu_emoji($bo_subject);

                // 최근 글 3개
                $write_table = G5_TABLE_PREFIX.'write_'.$bo_table;
                $latest = [];
                try {
                    $latest = sql_pdo_query(
                        "SELECT wr_id, wr_subject, wr_datetime FROM `".$write_table."` ".
                        "WHERE wr_is_comment = 0 ORDER BY wr_num ASC, wr_reply ASC LIMIT 3"
                    )->fetchAll(PDO::FETCH_ASSOC);
                } catch (Exception $e) {
                    $latest = [];  // 게시판 테이블 부재 시 빈 카드
                }
            ?>
                <article class="m-board-card">
                    <header class="m-board-card-head">
                        <span class="m-board-card-emoji" aria-hidden="true"><?php echo $emoji; ?></span>
                        <a href="<?php echo G5_BBS_URL; ?>/board.php?bo_table=<?php echo urlencode($bo_table); ?>" class="m-board-card-name">
                            <?php echo htmlspecialchars($bo_subject, ENT_QUOTES, 'UTF-8'); ?>
                        </a>
                        <span class="m-board-card-count"><?php echo number_format($bo_count); ?></span>
                    </header>
                    <ul class="m-board-card-list">
                    <?php if (empty($latest)) { ?>
                        <li class="m-board-card-empty">게시글 없음</li>
                    <?php } else {
                        foreach ($latest as $w) {
                            $wr_id = (int)$w['wr_id'];
                            $wr_subject = (string)$w['wr_subject'];
                            $wr_dt = (string)$w['wr_datetime'];
                            $wr_date = substr($wr_dt, 5, 5);  // MM-DD
                    ?>
                        <li>
                            <a href="<?php echo G5_BBS_URL; ?>/board.php?bo_table=<?php echo urlencode($bo_table); ?>&amp;wr_id=<?php echo $wr_id; ?>" class="m-board-card-item">
                                <span class="m-board-card-subject"><?php echo htmlspecialchars($wr_subject, ENT_QUOTES, 'UTF-8'); ?></span>
                                <span class="m-board-card-date"><?php echo htmlspecialchars($wr_date, ENT_QUOTES, 'UTF-8'); ?></span>
                            </a>
                        </li>
                    <?php } } ?>
                    </ul>
                    <footer class="m-board-card-foot">
                        <a href="<?php echo G5_BBS_URL; ?>/board.php?bo_table=<?php echo urlencode($bo_table); ?>" class="m-board-card-more">더보기 →</a>
                    </footer>
                </article>
            <?php } ?>
            </div>
        </section>
        <?php } ?>

        <?php
        // 갤러리 위젯 auto-detect: bo_skin='gallery' 또는 bo_table LIKE '%gallery%' 인 첫 번째 게시판
        $_community_gallery = sql_pdo_query(
            "SELECT bo_table, bo_subject FROM `".G5_TABLE_PREFIX."board` ".
            "WHERE (bo_skin = 'gallery' OR bo_table LIKE '%gallery%') ".
            "AND bo_use_cert <> 'cert' ".
            "ORDER BY bo_order ASC, bo_table ASC LIMIT 1"
        )->fetch(PDO::FETCH_ASSOC);

        $_community_gallery_items = [];
        $_g_bo_table = '';
        if (!empty($_community_gallery['bo_table'])) {
            $_g_bo_table = (string)$_community_gallery['bo_table'];
            $_g_write_table = G5_TABLE_PREFIX.'write_'.$_g_bo_table;
            try {
                $_community_gallery_items = sql_pdo_query(
                    "SELECT wr_id, wr_subject FROM `".$_g_write_table."` ".
                    "WHERE wr_is_comment = 0 AND wr_file > 0 ORDER BY wr_num ASC, wr_reply ASC LIMIT 4"
                )->fetchAll(PDO::FETCH_ASSOC);
            } catch (Exception $e) {
                $_community_gallery_items = [];
            }
        }
        ?>

        <?php if (!empty($_community_gallery_items)) { ?>
        <section class="m-gallery-widget" aria-label="갤러리">
            <h2 class="m-section-title">🖼️ <?php echo htmlspecialchars((string)$_community_gallery['bo_subject'], ENT_QUOTES, 'UTF-8'); ?></h2>
            <div class="m-gallery-grid">
            <?php foreach ($_community_gallery_items as $g) {
                $wr_id = (int)$g['wr_id'];
                $wr_subject = (string)$g['wr_subject'];
                // 첫 번째 첨부 이미지 URL
                $files = function_exists('get_file') ? get_file($_g_bo_table, $wr_id) : [];
                $thumb_url = '';
                if (is_array($files) && !empty($files[0]['path']) && !empty($files[0]['file'])) {
                    $thumb_url = (string)$files[0]['path'].'/'.(string)$files[0]['file'];
                }
            ?>
                <a class="m-gallery-item" href="<?php echo G5_BBS_URL; ?>/board.php?bo_table=<?php echo urlencode($_g_bo_table); ?>&amp;wr_id=<?php echo $wr_id; ?>">
                    <?php if ($thumb_url !== '') { ?>
                        <img src="<?php echo htmlspecialchars($thumb_url, ENT_QUOTES, 'UTF-8'); ?>" alt="" loading="lazy">
                    <?php } else { ?>
                        <span class="m-gallery-no-image">📷</span>
                    <?php } ?>
                    <span class="m-gallery-caption"><?php echo htmlspecialchars($wr_subject, ENT_QUOTES, 'UTF-8'); ?></span>
                </a>
            <?php } ?>
            </div>
        </section>
        <?php } ?>

    </main>

    <style>
    /* Hero */
    .m-hero {
        display: grid; grid-template-columns: 1fr auto;
        gap: 24px; align-items: center;
        padding: 32px 0 24px;
        border-bottom: 1px solid var(--m-border);
        margin-bottom: 28px;
    }
    .m-hero-title { font-size: var(--m-text-display); margin: 0 0 8px; letter-spacing: -0.02em; color: var(--m-text); }
    .m-hero-sub { color: var(--m-text-soft); font-size: var(--m-text-lg); line-height: var(--m-leading-relaxed); margin: 0; }
    .m-hero-actions { display: flex; gap: 8px; flex-shrink: 0; }
    @media (max-width: 768px) {
        .m-hero { grid-template-columns: 1fr; gap: 16px; padding: 24px 0 18px; }
        .m-hero-title { font-size: var(--m-text-3xl); }
        .m-hero-sub { font-size: var(--m-text-md); }
    }

    /* 빠른 메뉴 */
    .m-quicks {
        display: grid; grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 32px;
    }
    .m-quick {
        display: flex; flex-direction: column; align-items: center; gap: 8px;
        padding: 18px 12px;
        background: var(--m-surface);
        border: 1px solid var(--m-border);
        border-radius: 12px;
        text-decoration: none;
        color: var(--m-text);
        transition: border-color .15s, transform .15s, background .15s;
    }
    .m-quick:hover {
        border-color: var(--m-accent);
        background: var(--m-accent-soft);
        transform: translateY(-1px);
    }
    .m-quick-emoji { font-size: 26px; }
    .m-quick-label { font-size: var(--m-text-md); font-weight: 600; }
    @media (max-width: 640px) {
        .m-quicks { grid-template-columns: repeat(2, 1fr); }
    }

    /* 섹션 타이틀 공통 */
    .m-section-title {
        font-size: var(--m-text-xl);
        font-weight: 700;
        margin: 0 0 14px;
        color: var(--m-text);
        display: flex; align-items: center; gap: 8px;
    }

    /* 게시판 카드 그리드 */
    .m-board-grid { margin-bottom: 32px; }
    .m-board-cards {
        display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;
    }
    .m-board-card {
        background: var(--m-surface);
        border: 1px solid var(--m-border);
        border-radius: 12px;
        padding: 16px 18px;
        display: flex; flex-direction: column; gap: 12px;
        box-shadow: var(--m-shadow);
        transition: border-color .15s, box-shadow .15s, transform .15s;
    }
    .m-board-card:hover {
        border-color: var(--m-accent);
        box-shadow: var(--m-shadow-md);
        transform: translateY(-2px);
    }
    .m-board-card-head { display: flex; align-items: center; gap: 8px; }
    .m-board-card-emoji { font-size: 20px; }
    .m-board-card-name {
        flex: 1; min-width: 0;
        color: var(--m-text);
        font-weight: 700; font-size: var(--m-text-md);
        text-decoration: none;
        overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
    }
    .m-board-card-name:hover { color: var(--m-primary); }
    .m-board-card-count {
        background: var(--m-accent-soft);
        color: var(--m-accent);
        padding: 2px 8px; border-radius: 10px;
        font-size: var(--m-text-xs); font-weight: 700;
    }
    .m-board-card-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 6px; }
    .m-board-card-empty { color: var(--m-text-faint); font-size: var(--m-text-sm); padding: 4px 0; }
    .m-board-card-item {
        display: flex; gap: 8px; align-items: center;
        color: var(--m-text-soft);
        text-decoration: none;
        font-size: var(--m-text-base);
        padding: 4px 0;
    }
    .m-board-card-item:hover .m-board-card-subject { color: var(--m-primary); }
    .m-board-card-subject { flex: 1; min-width: 0; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .m-board-card-date { color: var(--m-text-faint); font-size: var(--m-text-xs); flex-shrink: 0; }
    .m-board-card-foot { display: flex; justify-content: flex-end; }
    .m-board-card-more { color: var(--m-primary); font-size: var(--m-text-sm); font-weight: 600; text-decoration: none; }
    .m-board-card-more:hover { color: var(--m-primary-hover); }

    @media (max-width: 1024px) {
        .m-board-cards { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .m-board-cards { grid-template-columns: 1fr; }
    }

    /* 갤러리 위젯 */
    .m-gallery-widget { margin-bottom: 32px; }
    .m-gallery-grid {
        display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;
    }
    .m-gallery-item {
        position: relative;
        aspect-ratio: 1 / 1;
        background: var(--m-surface-2);
        border-radius: 12px;
        overflow: hidden;
        text-decoration: none;
        display: block;
    }
    .m-gallery-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .m-gallery-no-image {
        position: absolute; inset: 0;
        display: flex; align-items: center; justify-content: center;
        font-size: 32px; color: var(--m-text-faint);
    }
    .m-gallery-caption {
        position: absolute; left: 0; right: 0; bottom: 0;
        padding: 8px 10px;
        background: linear-gradient(transparent, rgba(0,0,0,0.65));
        color: #fff;
        font-size: var(--m-text-sm);
        overflow: hidden; white-space: nowrap; text-overflow: ellipsis;
    }
    @media (max-width: 1024px) {
        .m-gallery-grid { grid-template-columns: repeat(3, 1fr); }
    }
    @media (max-width: 640px) {
        .m-gallery-grid { grid-template-columns: repeat(2, 1fr); }
    }
    </style>

    <?php require G5_THEME_PATH.'/modern/_footer.inc.php'; ?>

</div>

<?php
// 게시판(bbs/board.php)과 동일하게 tail.sub.php 사용
include_once(G5_PATH.'/tail.sub.php');
