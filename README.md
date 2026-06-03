# g5se-plugin-community

[g5se](https://github.com/gnuboard/g5se) (그누보드5 SE) 용 **community** 테마. [272.kr](https://www.272.kr/) 의 디자인 시그니처를 인스피레이션 수준으로 차용한 모던 커뮤니티 테마.

## 미리보기 (디자인 시그니처)

- **색감**: 흰 배경 + 핑크 (`#EC4899`) accent + 아쿠아 (`#06B6D4`) primary
- **헤더**: ☰ 햄버거 + 브랜드 + 가로 아이콘 메뉴 (PC) + 검색 + 로그인/회원가입
- **드로어**: 햄버거 클릭 → 좌측 320px 슬라이드 패널, gnuboard 메뉴 DB 2depth 까지 펼침
- **프로모 배너**: `$config['cf_intro']` 첫 줄, sessionStorage dismissable
- **메인페이지**:
  - Hero — 사이트 타이틀 + 인삿말 + 로그인 상태별 액션
  - 빠른 메뉴 4-그리드 (글쓰기/새글/FAQ/접속자)
  - 게시판 카드 그리드 (이모지 + 이름 + 글 개수 pill + 최근 3글 + 더보기)
  - 갤러리 위젯 — 갤러리 게시판 자동 감지, 썸네일 그리드
- **푸터**: 사이트 설명 + 빠른 링크 + Powered by + 카피라이트
- **다크모드** — `[data-theme="dark"]` 토큰 자동
- **반응형** — 단일 마크업 + `@media`. 1280 → 1024 → 768 → 640 → 480 단계별 적응

## 요구사항

- **g5se 0.1.27 이상** — `app/common.php` 의 세션 기반 테마 미리보기 인프라 + modern UI (`.m-shell`, `--m-primary` 등 토큰) 활용

## 설치

```bash
# g5se 의 app/theme/ 디렉토리로 community 테마 복사
git clone https://github.com/kagla/g5se-plugin-community.git /tmp/community-plugin
cp -r /tmp/community-plugin/theme/community /path/to/g5se/app/theme/community
```

또는 g5se 의 `app/theme/` 안에서 직접 clone:

```bash
cd /path/to/g5se/app/theme
git clone https://github.com/kagla/g5se-plugin-community.git community-plugin
mv community-plugin/theme/community ./community
rm -rf community-plugin
```

## 적용

1. 슈퍼 admin 으로 로그인
2. `/admin/theme_preview` → community 카드의 **[미리보기 시작]**
3. 사이트 navigation 으로 디자인 확인
4. **[이 테마로 적용]** 으로 영구 적용 (또는 **[종료]** 로 복귀)

## 구조

```
theme/community/
├── readme.txt              # 그누보드 표준 테마 메타 (Theme Name 등)
├── index.php               # 메인페이지 (Hero + 빠른메뉴 + 카드 그리드 + 갤러리)
├── modern/
│   ├── _head.inc.php       # :root 토큰 (라이트/다크) + --m-accent
│   ├── _nav.inc.php        # 헤더 (햄버거 + 가로 메뉴 + 검색 + 로그인)
│   ├── _drawer.inc.php     # 좌측 슬라이드 패널 + 백드롭 + JS
│   ├── _promo_banner.inc.php # 상단 프로모 배너 + dismiss JS
│   ├── _footer.inc.php     # 푸터 (사이트 설명 + 빠른 링크 + 카피라이트)
│   └── _helpers.inc.php    # community_menu_emoji() 이모지 매핑
└── (basic 테마의 나머지 디렉토리는 복사본 그대로 — shop/skin/mobile 등 호환 유지)
```

## License

GNU Lesser General Public License v2.1 — basic 테마 복사 베이스라 동일 라이센스.

## 크레딧

- 디자인 인스피레이션: [272.kr](https://www.272.kr/)
- 베이스: [g5se](https://github.com/gnuboard/g5se) basic 테마
- modern UI 인프라 (`.m-shell`, `--m-primary` 토큰 시스템, Pretendard, 다크모드 토글): g5se modern UI
