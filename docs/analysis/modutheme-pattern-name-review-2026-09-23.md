# ModuTheme 패턴 편집기 이름 변경 기록

작성일: 2026-09-23
기준 환경: `http://dev.local/`
기준 목록: [`story-editable-blocks` 디자인 에셋 목록](../../../wt/story-editable-blocks/docs/analysis/modutheme-design-assets.md)

## 적용 범위

편집기에서 보이는 제목 중 영어 제목, 내부 영문 slug를 그대로 노출하는 제목, `CTA` 같은 개발 약어가 들어간 제목 16개를 골라 적용했다. 아래 변경은 패턴 PHP 헤더의 `Title` 값만 바꿨다. 파일명, WordPress 패턴 slug, 범주, 본문 블록, 페이지 ID와 페이지 주소는 유지했다. 패턴 본문이나 실제 기능은 바꾸지 않았다.

표에는 적용 전후 이름과 고정 식별자를 기록했다. 재생성된 에셋 인벤토리와 WordPress 편집기 검색으로 결과를 확인했다.

| 파일 | 패턴 slug | 현재 편집기 이름 | 제안 이름 | 선택 이유 |
| -- | -- | -- | -- | -- |
| `patterns/section-form-shell.php` | `modu-theme/section-form-shell` | Form Page Shell | 양식 · 외부 폼 연결 틀 | 영어 이름을 용도 중심의 한국어로 표시 |
| `patterns/section-home-shared-body.php` | `modu-theme/home-shared-body` | Homepage — Shared Sections | 홈 섹션 · 공통 본문 묶음 | 내부 영어 대신 홈 재사용 본문임을 표시 |
| `patterns/section-home-v1-hero.php` | `modu-theme/home-v1-hero` | Homepage Hero — Editorial Split | 홈 섹션 · 편집형 첫 화면 | 배치 방식과 화면 용도를 한국어로 설명 |
| `patterns/section-home-v3-hero.php` | `modu-theme/home-v3-hero` | Homepage Hero — Asymmetric Media | 홈 섹션 · 비대칭 미디어 첫 화면 | 다른 첫 화면 변형과 구별 |
| `patterns/section-subpage-cta.php` | `modu-theme/section-subpage-cta` | Subpage Optional CTA | 페이지 섹션 · 하단 행동 안내 | `CTA`와 `Subpage`를 방문자·운영자 용어로 변환 |
| `patterns/style1-home-v1.php` | `modu-theme/style1-home-v1` | Homepage — Editorial Split | 홈 전체 · 편집형 구성 | 전체 홈 패턴임을 히어로 섹션과 구별 |
| `patterns/style1-home-v3.php` | `modu-theme/style1-home-v3` | Homepage — Asymmetric Media | 홈 전체 · 비대칭 미디어 구성 | 전체 홈 변형을 이름으로 식별 |
| `patterns/style1-home.php` | `modu-theme/style1-home` | Style 1 Homepage | 홈 전체 · 기본 구성 | 내부 스타일 번호 표기를 제거하고 기본안임을 명시 |
| `patterns/style1-page-hero.php` | `modu-theme/style1-page-hero` | Style 1 Page Hero | 페이지 섹션 · 기본 제목과 분류 안내 | 내부 스타일 번호 대신 편집되는 내용 표시 |
| `patterns/page-faq.php` | `modutheme/page-faq` | FAQ · 편집 페이지 | 자주 묻는 질문 · 편집 페이지 | 약어를 한국어로 풀어 표시 |
| `patterns/page-ministry-newcomers.php` | `modutheme/page-ministry-newcomers` | 사역 · newcomers 편집 페이지 | 새가족 · 편집 페이지 | 영문 slug 조각 대신 사이트 메뉴 이름 사용 |
| `patterns/page-ministry-next-generation.php` | `modutheme/page-ministry-next-generation` | 사역 · next-generation 편집 페이지 | 다음세대 · 편집 페이지 | 영문 slug 조각 대신 사이트 메뉴 이름 사용 |
| `patterns/page-ministry-senior-ministry.php` | `modutheme/page-ministry-senior-ministry` | 사역 · senior-ministry 편집 페이지 | 장년·시니어 · 편집 페이지 | 영문 slug 조각 대신 사이트 메뉴 이름 사용 |
| `patterns/page-ministry-small-groups.php` | `modutheme/page-ministry-small-groups` | 사역 · small-groups 편집 페이지 | 소그룹·구역 · 편집 페이지 | 영문 slug 조각 대신 사이트 메뉴 이름 사용 |
| `patterns/page-ministry-youth-ministry.php` | `modutheme/page-ministry-youth-ministry` | 사역 · youth-ministry 편집 페이지 | 청년부 · 편집 페이지 | 영문 slug 조각 대신 사이트 메뉴 이름 사용 |
| `patterns/section-visit-cta.php` | `modutheme/section-visit-cta` | 소개 · 방문 안내 CTA | 교회소개 · 방문 안내 영역 | 약어를 실제 영역 설명으로 교체 |

## 적용 후 확인

1. 16개 파일에서 `Title` 값만 바뀌고 파일명·slug·범주·본문이 유지되는지 확인했다.
2. 패턴 인벤토리를 다시 생성해 현재 이름과 고정 slug가 일치하는지 확인했다.
3. 패턴 제목·slug를 검사하는 회귀 테스트를 통과했다.
4. Local을 한 번 시작한 뒤 `dev.local/` 공개 홈과 활성 `ModuTheme`을 확인했다. 인앱 브라우저에서는 페이지 ID `861`과 `733`의 패턴 탭이 범주 0개·결과 0개였다. 같은 Local 사이트를 Chrome으로 열자 페이지 ID `733`의 편집기에 패턴 범주 14개가 보였다. `양식 · 외부 폼 연결 틀` 검색은 새 이름의 패턴 1개를 반환했고, 숨긴 참고 패턴 이름 `버튼·배지·필터`는 0개였다. `교회소개` 검색은 운영용 패턴 4개를 반환했다. 페이지 내용은 삽입·수정·저장하지 않았다.
5. Local WordPress를 읽기 전용으로 조회하니 서버에는 패턴 206개가 등록되어 있고, 그중 182개가 삽입기 표시 대상이다. 패턴 범주도 등록되어 있으며, 패턴 REST 응답은 서버 내부 호출에서 HTTP 200이었다. 따라서 **패턴 코드 등록과 변경 이름의 실제 편집기 반영은 확인**됐다.
6. 인앱 브라우저에서 `http://dev.local/wp-json/`와 `/wp-json/wp/v2/block-patterns/patterns`를 직접 열면 둘 다 브라우저가 `ERR_BLOCKED_BY_CLIENT`로 막는다. Chrome에서는 같은 사이트의 편집기 패턴 범주·검색이 정상이다. 인앱 브라우저의 빈 패턴 탭은 이 API 접근 차이와 일치하지만, 앱 내부에서 요청이 막히는 정확한 정책·원인까지는 확인하지 못했다. 편집 작업과 검수는 Chrome에서 진행한다. 테마 패턴 등록 코드는 이 환경 문제를 이유로 바꾸지 않는다.
7. 전체 테스트는 72개 파일·292개 테스트가 통과했다. Chrome 편집기 검증은 런타임 확인이며, 인앱 브라우저의 패턴 탭 표시 문제는 로컬 도구 환경 제한으로 기록한다.

## 이번에 바꾸지 않은 항목

- `Inserter: no`가 설정된 참고·시연 패턴 24개는 기본 삽입 목록에 표시되지 않으므로 이번 이름 변경에서 제외했다.
- 이미 한국어 목적을 알 수 있는 제목은 파일명이나 slug에 `v2`, `source`, `editorial`이 있어도 자동으로 이름을 바꾸지 않았다. 목록 인벤토리에서 개별 목적을 검토한 후 필요할 때 별도 변경안을 만든다.
- 페이지 제목·주소, 메뉴 항목, 메뉴 ID·위치, 실제 접수 기능, 패턴 category는 바꾸지 않는다.
