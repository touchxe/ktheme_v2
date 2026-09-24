# 패턴 삽입기 운영·내부 자료 분리 명세

작성일: 2026-09-23  
대상 환경: `http://dev.local/`  
코드 기준: `codex/story-editable-blocks`의 `wp-content/themes/modu-theme/patterns/`  
상태: 코드 반영 및 `dev.local`의 Chrome 편집기 검증 완료. 구현 파일은 `codex/story-editable-blocks` 작업공간에 남아 있으며, 정적 검사 통과. Local 앱에 포함된 PHP 실행 파일과 WordPress CLI로 서버 등록 상태를 읽기 전용으로 추가 확인했다.

## 문제

디자인 감사에서 패턴 파일 196개를 확인했다. 원본 참조 5개, 컴포넌트 시연 3개, 디자인 가이드 10개와 입력·선택 등 기본 조작 예시 6개가 일반 페이지·섹션 삽입 범주에 섞여 있었다. 실사용자가 운영 페이지와 재사용 섹션을 찾을 때 내부 참고 자료까지 함께 검색하는 문제를 줄인다.

## 목표

WordPress 패턴 등록과 기존 페이지 조합을 유지하면서 원본·시연·가이드·기본 조작 예시 패턴 24개를 일반 블록 삽입기 목록에서 숨긴다. 운영 페이지와 재사용 섹션은 기존 범주에서 계속 찾을 수 있어야 한다.

## 정확한 변경 대상

| 내부 자료 | 파일 수 | 파일명 |
|---|---:|---|
| 원본 참조 | 5 | `page-source-core-values.php`, `page-source-home-heroes.php`, `page-source-subpage-heroes.php`, `page-source-vision.php`, `page-source-website-kit.php` |
| 컴포넌트 시연 | 3 | `section-component-cards-demo.php`, `section-component-controls-demo.php`, `section-component-fields-demo.php` |
| 디자인 가이드 | 10 | `section-guideline-brand-logo.php`, `section-guideline-colors-brand.php`, `section-guideline-colors-category.php`, `section-guideline-colors-ink.php`, `section-guideline-colors-surface.php`, `section-guideline-spacing-layout.php`, `section-guideline-spacing-radius.php`, `section-guideline-spacing-shadow.php`, `section-guideline-type-body.php`, `section-guideline-type-display.php` |
| 기본 조작 원본 예시 | 6 | `section-source-badges.php`, `section-source-buttons.php`, `section-source-chips.php`, `section-source-choices.php`, `section-source-controls.php`, `section-source-fields.php` |

`section-course-source-flow.php`는 이름에 “원본”이 들어가지만 실제 글 목록을 편집 가능한 형태로 배치하는 재사용 섹션이므로 삽입기에 남긴다. 이후 자산 네이밍 정리 묶음에서 사용자용 이름을 검토한다.

## 구현 규칙

1. 대상 PHP 패턴 헤더에 `Inserter: no`를 지정한다. WordPress 공식 패턴 문서는 이 속성을 `false`로 두면 패턴을 일반 삽입기에 숨기고 프로그램 방식 삽입만 가능하게 한다고 설명한다. [WordPress 패턴 등록 문서](https://developer.wordpress.org/themes/patterns/registering-patterns/)
2. 로더가 `Inserter` 헤더를 읽어 등록 속성으로 전달하게 하고, WordPress가 먼저 등록한 숨김 대상은 해제 후 같은 slug로 다시 등록한다. 섹션 원본 6개 glob도 로더 대상에 포함한다.
3. `page-source-website-kit.php`의 범주 표기 `modu-theme-pages`를 다른 페이지 패턴과 같은 `modutheme-pages`로 바로잡는다.
4. 패턴 slug, 제목, 내용, CSS 클래스, 파일명은 바꾸지 않는다. 기존 패턴 이름을 참조하는 페이지와 디자인 라이브러리의 연결을 보존한다.
5. `pages`, `sections`, `queries`, `integrations`의 전체 분류는 이 첫 코드 변경에 넣지 않는다. 동적 조회·폼 역할은 별도 분류 단계에서 확정한다.
6. 대상 이외 페이지 패턴·섹션 패턴, 메뉴, 페이지 본문, 에셋 파일에는 손대지 않는다.

## 검증 기준

- 변경 전 자동 확인이 24개 대상 중 `Inserter: no`가 없는 항목을 실패로 표시한다.
- 변경 후 24개 모두 `Inserter: no`이며 원본 참조 5개 카테고리가 `modutheme-pages`인지 확인한다.
- 각 대상의 slug·제목·콘텐츠 해시가 변경 전과 동일해야 한다.
- 정적 24개 헤더·카테고리 검사와 `git diff --check`에 통과한다. PHP CLI는 현재 실행 환경에서 제공되지 않아 lint 생략 사실을 기록한다.
- `dev.local`의 페이지 편집기에서 검색 `버튼·배지·필터`는 결과 0개, `교회소개`는 실제 운영 패턴이 표시되는지 확인한다. 2026-09-23 Chrome 편집기 결과는 4개였다.
- 디자인 라이브러리와 기존 페이지의 패턴 표시·저장·재편집이 이전과 동일한지 확인한다.

## 보존·복구

변경은 WordPress 패턴 메타데이터 24개, 패턴 로더 1개, 원본 범주 표기 1개에 적용한다. `dev.local`의 Chrome 편집기에서 원본 컨트롤 검색은 0개, 교회소개 검색은 4개로 확인했다. Local 서버의 등록 패턴은 206개이며 182개가 삽입기 표시 대상이다. 디자인 라이브러리의 저장 동작은 변경하지 않았다. 삽입기 노출 문제가 있거나 내부 패턴 참조가 끊기면 `Inserter` 메타데이터·로더 glob·범주 값을 원래대로 되돌린다. 페이지나 패턴 자체를 삭제하지 않았다.
