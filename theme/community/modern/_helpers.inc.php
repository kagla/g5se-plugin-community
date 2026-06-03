<?php
/*
 * community 테마 헬퍼 함수들.
 * modern/_head.inc.php / _nav.inc.php 가 require_once.
 */
if (!defined('_GNUBOARD_')) return;

/**
 * 메뉴 이름에서 키워드를 찾아 적절한 이모지를 반환.
 * 매칭 실패 시 기본 📌 반환. 외부 입력 직접 출력 안 함 (heuristic 매핑만).
 */
function community_menu_emoji($name) {
    $name = (string)$name;
    $map = [
        '공지' => '📢', '자유' => '💬', '갤러리' => '🖼️',
        '쇼핑' => '🛍️', '질문' => '❓', '뉴스' => '📰',
        '후기' => '⭐', '이벤트' => '🎉', '문의' => '📮',
        'faq' => '❓', 'FAQ' => '❓', '커뮤니티' => '💬',
    ];
    foreach ($map as $kw => $emoji) {
        if ($kw !== '' && mb_strpos($name, $kw) !== false) {
            return $emoji;
        }
    }
    return '📌';
}
