# 모두 테마 기업 프리셋·용어·재사용 패턴 조사

작성일: 2026-11-06 / 성격: 개발 계획의 근거 자료. 구현 완료 목록이 아니다.

일반 기업 홈페이지에서 쓰는 메뉴·용어와 필요한 화면을 조사하고 기존 모두 테마 자산에 대응한다. 업종마다 같은 기능을 다시 만드는 일을 줄이기 위해서다. 결과는 기업 기본 프리셋과 선택 확장의 범위를 정하는 데 사용한다.

## 1. 조사 범위와 한계

- 기업 공식 사이트 6곳의 공개 메뉴·페이지를 읽었다. 제조·소재·IT·서비스 사례이며 국내 기업 전체의 대표 표본이나 메뉴 사용 빈도 조사가 아니다.
- 아래 ‘관찰’은 실제 공식 페이지의 구성이고 ‘제안’은 모두 테마를 위한 설계 판단이다. 사이트 콘텐츠·디자인·고객 로고를 복제하거나 샘플 자료로 가져오지 않는다.
- 로컬 main과 상품화 작업본의 파일을 읽었다. 파일 존재, 과거 검증 기록, 이번 실행 검증을 구분한다.
- 브라우저에서 http://dev.local/ 공개 홈이 열렸고 교회소개·예배·공동체·설교·헌금 등 교회 콘텐츠를 확인했다. 관리자 설정·DB·업로드·파일 공유 여부는 확인하지 않았다. 셸 HTTP 요청은 연결 실패했지만 브라우저는 성공했으므로 사이트 장애로 판정하지 않는다.

## 2. 공식 기업 사이트 관찰

| 출처 | 관찰한 구성 | 제품 설계에 주는 의미 |
| -- | -- | -- |
| [삼영전자](https://www.samyoung.co.kr/) | 제품소개·고객지원·회사소개·투자정보·인재채용, 제품검색·자료실·인증·특허 | 제조형의 제품 정보·기술자료와 선택 투자/채용 영역을 구분 |
| [덕산약품](https://duksan.kr/) | 회사소개·고객센터·제품 정보·자료실·찾아오시는길, 규격서·기술문서 검색 | 일반 자료 목록과 제품별 전문 문서 검색을 구분 |
| [삼양사 기업 개요](https://www.samyangcorp.com/kr/company/about) | 기업 개요·연혁·사업 부문·연구개발·네트워크 | 소개·연혁·사업은 기본 후보, 연구개발·네트워크는 선택 |
| [다우기술 사이트맵](https://www.daou.co.kr/ko/guide/sitemap) | 서비스·다우소개·사회책임경영·IR·채용, 개요·비전·연혁·오시는 길 | 서비스형 용어와 사업군→서비스 상세 연결 참고 |
| [안랩 SMB](https://smbplace.ahnlab.com/), [도입사례](https://smbplace.ahnlab.com/contents/interview) | 제품소개·콘텐츠센터·고객지원, 도입 인터뷰·다운로드 안내 | 제품·서비스와 사례·지원자료의 연결 |
| [소프트이천](https://www.soft2000.com/), [견적 요청](https://www.soft2000.com/request-software) | 소프트웨어·솔루션·기술지원, 회사 소개·견적/제안 요청 | 기업 문의와 구매 후 지원을 구분하고 목적별 접수 구성 제공 |

삼양사 루트는 조사 도구에서 403이었으나 위 상세 페이지와 [ESG 보고서](https://www.samyangcorp.com/kr/esg/report), [투자 자료실](https://www.samyangcorp.com/kr/investors/archive)은 확인했다. 메뉴 존재를 외부 연동·업무 처리 기능의 동작 검증으로 해석하지 않는다.

조사에 따른 제안: 첫 설치에는 ‘일반 기업 기본형’을 필수로 제공한다. 제조·제품형과 전문서비스형은 같은 기본형의 선택 구성으로 확장한다. IR·ESG·채용은 기본 메뉴에 강제하지 않는다.

## 3. 기업 용어와 주소 제안

표시 이름은 바꿀 수 있지만 영구 콘텐츠 식별자와 기존 공개 주소는 자동 변경하지 않는다. 아래 slug는 새 기업 구성용 제안이며 교회 사이트의 주소 변경 지시가 아니다.

| 목적 | 기본 표시 이름 | 대체 표현 | 새 사이트 slug | 범위·판단 |
| -- | -- | -- | -- | -- |
| 조직 소개 | 회사소개 | 기업소개, 기업 개요 | about | 기본 |
| 방향 | 비전·핵심가치 | 미션·비전 | vision | 기본은 소개 안 섹션, 독립 페이지는 선택 |
| 이력 | 연혁 | 회사연혁 | history | 기본 페이지 후보 |
| 사업 전체 | 사업소개 | 사업분야, 사업영역 | business | 기본 |
| 판매 품목 | 제품소개 | 제품정보 | products | 제조·유통형 선택 |
| 제공 업무 | 서비스 | 서비스 소개 | services | 서비스형 선택 |
| 문제 해결 상품군 | 솔루션 | 솔루션 소개 | solutions | 실제 상품군이 있을 때 선택 |
| 수행 기록 | 프로젝트 | 수행사례 | projects | 납품·제작·시공 중심 선택 |
| 도입 효과 | 고객사례 | 도입사례 | cases | 과제·해결·결과 중심 선택 |
| 소통 | 소식 | 기업소식, 뉴스룸 | news | 기본, 공지·기업소식·보도자료 분류 |
| 문서 | 자료실 | 다운로드 | resources | 기본, 소개서·카탈로그 등 |
| 영업·일반 상담 | 문의하기 | 상담 문의 | contact | 기본 |
| 가격·제안 요청 | 견적 요청 | 제안 요청 | quote-request | 선택, 자동 견적 계산 기능은 아님 |
| 구매 후 지원 | 고객지원 | 고객센터 | support | 선택, 일반 영업 문의와 구분 |
| 반복 질문 | 자주 묻는 질문 | FAQ | faq | 선택 |
| 신뢰 근거 | 인증·특허 | 품질 인증 | certifications | 실제 자료가 있을 때 선택 |
| 장소 | 오시는 길 | 사업장 안내 | location | 기본 단일 사업장, 복수 사업장은 확장 |
| 인물 | 구성원 | 임직원, 전문가 | people | 선택, 부서·직책·담당 업무 사용 |
| 채용 | 채용 | 인재채용 | careers | 선택, 초기에는 안내·외부 링크 |
| 투자자 안내 | 투자정보 | IR | investors | 선택, 주가·공시 연동은 별도 |
| 지속가능 활동 | 지속가능경영 | ESG | sustainability | 선택, 보고서·활동 안내 |

편집 기준:

- 사업소개·제품소개·서비스·솔루션을 모두 기본 1차 메뉴로 만들지 않는다. 고객의 사업 특성에 맞춰 선택한다.
- ‘주요실적’이 프로젝트인지 재무실적인지 불명확하면 ‘수행사례’ 또는 ‘프로젝트’를 쓴다.
- 공통 설정은 ‘사이트명/회사·기관명’, ‘담당자’, ‘부서’, ‘직책’, ‘문의 유형’, ‘자료’, ‘콘텐츠’처럼 중립적인 용어를 쓴다. 교회명·사역·설교자 등의 용어는 교회 구성에만 둔다.
- 뉴스룸은 소식의 표시 이름 선택지이며 별도 콘텐츠 저장 모델을 무조건 추가하지 않는다.
- 사업 성과 수치·고객사·인증·추천사는 제공된 근거가 있을 때만 사용한다. 기업명과 연락처를 임의 실존 정보로 채우지 않는다.

## 4. 기존 자산과 필요한 패턴

경로 기준: 아래 상대 경로는 상품화 작업본 /Users/shin-youngbin/workspace/wt/story-modutheme-productization 의 wp-content 아래다. main에 그대로 존재한다고 가정하지 않는다.

이번 파일 조사에서 main 패턴 PHP는 4개, 상품화 작업본은 197개였고 상품화 엔진 블록 메타데이터는 26개였다. 파일 수이며 독립 디자인·검증 완료 기능 수가 아니다. main만 기준으로 신규 제작 범위를 정하지 않는다.

| 용도 | 기존 근거 | 판정 | 제공 우선순위 |
| -- | -- | -- | -- |
| 헤더·푸터 | 엔진 blocks/site-header, blocks/existing-menu, 테마 patterns/footer-editable.php | 재사용, 기업 메뉴·사이트 정보 연결 | P0 |
| 기업 홈 대표 영역 | section-home-v1-hero.php, section-home-v3-hero.php | 기존 구조를 기업 설명·사업/문의 행동으로 구성 | P0 |
| 회사 소개 | section-story-introduction.php, page-about-editorial.php | 코어 블록 조합 재사용, 업종 콘텐츠 분리 | P0 |
| 비전·가치·지표 | section-value-cards.php, section-overlapping-values.php, section-vision-stats.php, inc/presets/general-values.php | 재사용, 지표 단위·기준일·근거 보완 | P0 선택 섹션 |
| 연혁 | page-history.php, page-history-editorial.php, section-history-starter.php | 재사용, 기업 예시 구성 | P0 |
| 인물 소개 | section-lead-profile.php, section-profile-directory.php, people-directory | 재사용, church-people 직접 연결 분리 | P1 |
| 사업·서비스 목록/상세 | section-program-list.php, section-course-grid.php, course-catalog | 부분 재사용, 교육 상태를 강제하지 않는 상세 조합 추가 | P0 |
| 제품 사양·자료 연결 | section-resource-catalog.php, section-document-grid.php | 신규 조합 후보, 규격표·관련 문서·문의 연결 | P1 제조형 |
| 프로젝트·고객사례 | 갤러리·캐러셀, 기획 카탈로그 case-system | 신규 조합 후보, 과제·수행·결과·관련 사업 | P1 서비스형 |
| 고객사·파트너 | 일반 이미지·갤러리, 선교 화면의 Partnership 영역 | 신규 독립 패턴 후보, 이름·로고·링크·관계 종류 | P1 선택 |
| 인증·특허 | 자료·갤러리 공통 부품 | 신규 조합 후보, 명칭·발급기관·취득/유효기간·문서 | P1 선택 |
| 진행 절차 | section-process-steps.php, inc/resource-sections.php | 재사용, 상담→제안→수행→인계 예시 | P0 선택 섹션 |
| 소식·영상 | page-news-editorial.php, content-feed, home-updates | 재사용, 교회 메타 분리와 여러 목록 독립성 확인 | P0 |
| 자료실·소개서 | section-document-grid.php, section-library-tiles.php, content-feed documents | 재사용, 파일 정보·버전·연결 보완 | P0 |
| 문의·위치 | section-contact-form.php, section-contact-location.php, location-map, inquiry-bridge.php | 기존 폼 연결 재사용, 기업 목적·필드 구성 | P0 |
| 자주 묻는 질문 | page-faq.php의 core/details | 독립 섹션으로 보완, 교회 질문·탭 분리 | P1 |

P0는 기업 기본형에 필요한 범위, P1은 기본형 완료 후 선택 확장이다. P1을 선택하지 않아도 첫 출시 기본형 설치·운영이 완결되어야 한다.

## 5. 코드상 결합과 검증 항목

- 상품화 엔진 inc/dynamic-content-feed.php:9, :19 및 blocks/content-feed/render.php:16에 성경 본문 필드와 교회용 표시가 있다. 필드 정의·렌더러·관리자 라벨을 함께 분리해야 한다.
- 같은 목록의 feed_page·feed_category가 공유되는 코드가 있다. 한 페이지의 두 목록에서 필터와 페이지 이동이 독립적인지 확인해야 한다. 이번에 실제 오류를 재현한 것은 아니다.
- 엔진 modutheme-engine.php는 설교·예배·주보와 범용 블록을 함께 등록한다. 기업 구성에서 교회 전용 블록·관리 메뉴·메타 입력을 제외하는 계약이 필요하다.
- 테마 inc/setup/admin.php에는 교회명과 네 종류의 교회 폼에 묶인 설정이 있다. 변경 미리보기·토큰·상태 비교·잠금·실행 기록 기반은 재사용하되 기업 설치가 이미 구현되었다고 표시하지 않는다.
- main functions.php:839와 상품화 functions.php:924의 필수 페이지 생성 경로는 범용 작업본에서 업종 선택/적용과 분리해야 한다. 교회 원본 코드를 수정하는 방식으로 해결하지 않는다.
- 기존 tests/dynamic-content-feed-contract.test.mjs, tests/php/dynamic-content-feed-block.php, tests/php/setup-integration.php, tests/php/setup-planner.php 등의 존재를 확인했다. 이번 조사에서 실행하지 않았다.

## 6. 기존 기획과 연결

- templates/catalogs/modutheme-industry-production-catalog.json에는 manufacturing-b2b, portfolio-agency, professional-consulting-support 등 관련 업종과 기존 프리셋 ID가 있다. 기본 기업 프리셋의 신규 ID 후보 corporate-basic은 확정 전에 기존 레지스트리와 중복 검증한다.
- templates/catalogs/modutheme-page-family-prompt-catalog.json의 catalog-and-detail, case-system, quote-form은 기획 목록이다. currentStatus가 new인 항목을 구현 완료로 집계하지 않는다.
- [디자인 라이브러리 조사 계획](modutheme-design-library-research-plan-2026-11-06.md)의 탐색·미리보기 방식은 재사용한다. 이 범용화 작업에서 교회 라이브러리 사이트를 직접 수정하지 않고 dev.local의 기업 용도 분류와 상태 표시에 연결한다.

## 7. WordPress 재사용 정책 근거

일반 패턴은 삽입 뒤 개별 콘텐츠가 되며 원본 변경이 기존 사용처의 구조를 자동 갱신하지 않는다. 공통 구조 갱신과 페이지별 내용 보존을 구분해야 한다. [공식 패턴 문서](https://developer.wordpress.org/themes/patterns/introduction-to-patterns/)

사용자가 저장한 템플릿/파트와 블록의 저장 형태에 따라 업데이트 반영 방식이 다르다. 영구 식별자, 이전 블록 데이터, 사용자 편집 보존을 검증한다. [공식 업데이트 지침](https://developer.wordpress.org/block-editor/how-to-guides/propagating-updates/)

전역 스타일 변형은 사이트의 표현을 바꾸는 설정이다. 선택한 스타일은 사용자 설정으로 저장될 수 있으므로 스킨 파일의 업데이트가 기존 사이트에 그대로 적용된다고 약속하지 않는다. [공식 스타일 변형 문서](https://developer.wordpress.org/themes/global-settings-and-styles/style-variations/)
