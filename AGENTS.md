# AGENTS.md — 프로젝트 마스터 매니페스트
# ============================================================
# 이 파일은 Cursor, Antigravity, GitHub Copilot, Gemini CLI 등
# 모든 AI 코딩 에이전트가 공통으로 읽는 단일 source of truth입니다.
# ============================================================

## 프로젝트 개요

- **이름**: 모두 테마 (ModuTheme)
- **설명**: 업종별 홈페이지를 공통 런타임과 확장 패키지로 제공하는 WordPress 테마 프로젝트
- **이름 규칙**: `docs/PROJECT_NAMING.md`를 단일 기준으로 사용
- **기술 스택**: Next.js 14+ (App Router) / NestJS / PostgreSQL / Tailwind CSS + shadcn/ui / Anthropic Claude API
- **패키지 매니저**: pnpm (worktree 최적화를 위해 `enableGlobalVirtualStore: true` 필수)

## 서버 환경 및 배포 설정

- **테마 수정·개발 테스트 사이트**: `https://mododev.graphikos.kr/` (NAS WordPress; 2026-09-27 외부 브라우저 접속 확인)
- 실제 WordPress 화면·편집기·메뉴·기능 확인은 `mododev.graphikos.kr`을 기준으로 합니다. 코드의 자동 테스트와 빌드는 별도로 실행합니다. `modo.local`은 로컬 보조 환경입니다.
- **관리자 접속**: `https://mododev.graphikos.kr/wp-admin/` (2026-09-27 로그인 후 관리자 대시보드 표시 확인)
- **NAS 사이트 파일 경로**: `/volume1/docker/wp-migration/data/juswer/www` (NAS SSH로 경로 존재 확인)
- **NAS SFTP**: Tailscale 경유 접속과 사이트 계정 인증을 확인했습니다. 주소·계정·인증 정보는 Git에서 제외한 `.env.local`과 로컬 연결 메모에만 보관합니다.
- **NAS 테마 폴더**: 2026-09-29 `modo.local` 이전 후 활성 테마는 SFTP `/wp-content/themes/modu-theme`입니다. 이전 테마 `ktheme-v2` 파일은 비활성 상태로 남아 있습니다.
- **NAS 컨테이너 / 포트**: `wp-juswer` / `8185` (접속표 기준)
- **접속 확인(2026-09-29)**: `modo.local` 이전 후 공개 홈페이지와 REST API가 HTTP 200을 반환했고, 발행 페이지 41개가 모두 열렸습니다. 관리자 `juswer` 로그인을 다시 확인했습니다. 상세 접속·백업 결과는 Git에서 제외한 로컬 연결 메모에 기록했습니다.
- 기존 `dev.local`, `modutheme-clean.local` 관련 문서는 당시 검증 기록입니다. 새 작업의 기본 테스트 주소로 사용하지 않습니다.
- **카페24**: `juswer.mycafe24.com`은 사용하지 않는 예전 서버입니다. 기존 FTP 배포 스크립트를 개발 NAS에 그대로 실행하지 않습니다.
- **배포 원칙**: 실제 파일 배포는 대상 사이트와 테마 호환성을 확인한 후 진행합니다. `mododev.graphikos.kr`은 개발·검증 서버입니다.

## 빌드 / 테스트 / 실행 명령어

```bash
pnpm install              # 의존성 설치
pnpm dev                  # 개발 서버 (포트 자동 할당)
pnpm test                 # 유닛 테스트
pnpm test:e2e             # Playwright E2E
pnpm lint && pnpm typecheck
pnpm build && pnpm start  # 프로덕션 빌드

# Worktree 관리 (scripts/ 참조)
pnpm wt:add <name>        # worktree 생성 + 포트/DB 자동 할당
pnpm wt:list              # 목록
pnpm wt:remove <name>     # 정리
pnpm wt:launch            # 병렬 에이전트 런칭
```

---

## 🗣️ 진행·결과 설명 규칙

모든 작업 단계와 결과는 비기술 사용자도 바로 이해할 수 있는 쉬운 한국어로 설명한다.

각 단계의 시작·중간·완료 보고에는 다음 세 항목을 순서대로 포함한다.

1. **무엇을 하는가** — 변경 대상과 작업 범위를 한 문장으로 설명한다.
2. **왜 필요한가** — 사용자·운영·판매 관점의 이유를 한 문장으로 설명한다.
3. **완료되면 무엇이 달라지는가** — 눈에 보이는 결과 또는 다음 단계에 주는 이점을 한 문장으로 설명한다.

검증 결과는 명령어 이름만 나열하지 말고, `확인한 내용 → 결과 → 남은 제한사항` 순서로 풀어쓴다. 약어와 내부 코드명은 꼭 필요할 때만 쓰고, 처음에는 쉬운 표현을 함께 제공한다.

## 🗺️ 수정·구현 계획 작성 규칙

사용자가 수정 계획, 구현 계획, 실행 계획, 작업 순서 또는 개선 방안을 요청하면 실제 구현을 시작하지 않는다. 먼저 관련 코드·문서·기존 동작을 필요한 범위에서 확인하고, 확인되지 않은 내용은 사실처럼 단정하지 않으며 `가정` 또는 `확인 필요`로 표시한다.

계획 시작 부분에는 전체 난이도 요약을 먼저 제공한다. 예: `전체 난이도: L2~L3. 화면 수정 자체는 L2이지만, 기존 데이터 호환성과 배포 영향 확인은 L3 판단이 필요합니다.`

계획은 기본적으로 다음 표 형식을 사용한다.

| 단계 | 목표 | 난이도 | 판단 근거 | 권장 수준 | 선행 조건 | 완료 확인 |
| -- | -- | --- | ----- | ----- | ----- | ----- |

각 단계에는 아래 내용을 빠짐없이 포함한다.

1. 작업 목표와 변경 범위
2. 난이도(L1/L2/L3)
3. 난이도 판단 근거
4. 권장 모델 수준 및 추론 강도
5. 예상 산출물
6. 완료 확인 방법(테스트, lint, typecheck, 빌드, 수동 검증 등)
7. 선행 조건
8. 상위 난이도로 올려야 하는 조건
9. 변경 금지 영역 또는 호환성 주의사항

난이도는 작업 시간이나 코드 줄 수가 아니라 변경 범위와 영향받는 사용자 경로, 불확실성과 추가 조사 필요성, 상태·데이터·권한·호환성 결합 정도, 외부 API·배포·복구·동시성·실패 처리의 존재, 검증 및 롤백 난이도를 종합해 판단한다.

- **L1 낮음**: 변경 대상·입력·완료 기준이 확정된 문구, 설정, 목록, 반복 수정
- **L2 중간**: 기존 구조 안에서 여러 파일·컴포넌트·기능을 연결하고 동작을 검증하는 수정
- **L3 높음**: 구조 선택, 원인 불명의 문제 분석, 권한·상태 전이·데이터 호환성·배포·외부 연동, 여러 서비스 또는 사용자 경로에 영향을 주는 변경, 되돌리기 어려운 판단

권장 모델 수준 및 추론 강도는 다음 기준을 사용한다.

- **L1**: 경량 또는 일반 모델 / `low~medium`
- **L2**: 일반 구현 모델 / `medium~high`
- **L3**: 분석·설계 역량이 높은 모델 / `high` 이상

모델 또는 추론 강도는 권장사항일 뿐 작업 시간·비용·품질을 보장하지 않는다. 계약, 실패 테스트, 변경 파일, 검증 기준이 확정되면 난이도와 권장 수준을 낮출 수 있다. 반대로 여러 경로의 상태 충돌, 원인 미확정 오류, 권한·데이터 손실 위험, 외부 연동 실패·복구 문제가 발견되면 해당 단계만 상위 난이도로 올리고 그 이유를 사용자에게 알린다.

계획만 요청받은 경우 구현하지 않으며, 계획에는 불필요한 리팩터링이나 요청 범위 밖 기능을 포함하지 않는다.

---

## 🎨 디자인 시스템 — 반드시 docs/DESIGN.md를 참조하라

**모든 UI 코드 작성 전에 `docs/DESIGN.md`를 읽어야 합니다.**
이 파일은 프로젝트의 디자인 토큰(컬러, 타이포그래피, 스페이싱, 컴포넌트 스타일)의
단일 source of truth입니다. Linear.app 기반으로 커스텀되어 있습니다.

- UI 컴포넌트 작성 시 → `docs/DESIGN.md` Section 2 (Color Palette), Section 3 (Typography) 참조
- 레이아웃 작성 시 → Section 5 (Layout), Section 6 (Depth & Elevation) 참조
- "AI Slop" 방지 → Section 7 (Do's and Don'ts) 필독
- Tailwind 토큰은 이미 `tailwind.config.ts`의 `theme.extend`에 1:1 매핑되어 있음

**금지 사항** (AI Slop Detection 기준):
- 3-column feature grid (icon-in-colored-circle + bold title + 2-line description × 3)
- Purple/violet/indigo gradient backgrounds
- 제네릭 히어로 카피 ("Welcome to [X]", "Unlock the power of...")
- Inter / Roboto / System UI 폰트 (디자인 시스템이 지정한 폰트만 사용)

---

## 🧭 사이트 IA / Slug 규칙 — 반드시 docs/SITE_IA_SLUG_RULES.md를 참조하라

**메뉴, 페이지, archive, single, contact form 생성 또는 수정 전에 `docs/SITE_IA_SLUG_RULES.md`를 읽어야 합니다.**
이 파일은 교회 홈페이지의 메뉴 구조, 사이트맵, slug 사전, 화면 타입 판단 규칙의 단일 기준입니다.

- 페이지 생성 시 → slug 사전을 우선 사용하고, 한글 slug/공백/언더스코어를 사용하지 않습니다.
- 메뉴 수정 시 → 1차 IA와 사이트맵을 기준으로 헤더/푸터 메뉴를 연결합니다.
- 콘텐츠 목록이 필요한 경우 → archive + single 구조를 우선 검토합니다.
- 등록, 문의, 신청, 요청 페이지 → contact form 또는 신청 폼 페이지로 구성합니다.
- 국내 선교와 해외 선교는 `선교 안내 /mission/`에 통합하고, `선교소식` 메뉴는 만들지 않습니다.
- `교단소식`은 미디어 하위 메뉴로 유지합니다.

---

## 🧠 3-레이어 에이전트 파이프라인

### Layer 1 — Decision (gstack 포트)
**WHY를 결정한다.** 비즈니스 판단, 엔지니어링 판단, 디자인 판단.

Cursor에서: `@gstack-office-hours`, `@gstack-plan-ceo-review`, `@gstack-plan-design-review`
Antigravity에서: `.agent/workflows/` 내 워크플로우 실행

주요 스킬:
- `office-hours` — YC 창업자 관점으로 아이디어 압축
- `plan-ceo-review` — 비즈니스 방향성 검증
- `plan-eng-review` — 기술 부채 크로스체크
- `plan-design-review` — 디자인 plan을 0-10 점수로 반복 정제
- `design-review` — 라이브 URL 감사 (Playwright MCP + 80-item 체크리스트)
- `design-consultation` — DESIGN.md 초안 생성 (신규 프로젝트용)
- `design-shotgun` — OpenAI gpt-image-1로 3~6 변종 병렬 생성
- `design-html` — 승인된 PNG를 프로덕션 HTML/JSX로 변환

### Layer 2 — Documentation (BMAD)
**WHO/WHAT을 정의한다.** PRD, 아키텍처, 유저 스토리.

`@bmad-pm`, `@bmad-architect`, `@bmad-sm`, `@bmad-qa`

산출물은 `docs/prd/`, `docs/architecture/`, `_bmad-output/stories/`에 저장.

### Layer 3 — Execution (Superpowers)
**HOW를 실행한다.** Brainstorm → Plan → TDD → Debug → Verify.

`@sp-brainstorming`, `@sp-writing-plans`, `@sp-executing-plans`, `@sp-tdd`,
`@sp-systematic-debugging`, `@sp-verification`, `@sp-worktrees`

Antigravity: `.agent/skills/` 하위의 13개 스킬 (skainguyen1412 포트 기준).

### 핵심 게이트 (절대 건너뛰지 말 것)

1. **worktree 게이트**: brainstorming → writing-plans → **[승인 직후 반드시 worktree 생성]** → executing-plans
2. **TDD 게이트**: 구현 코드 전에 실패 테스트 먼저. 테스트 없이 작성된 코드는 삭제하라.
3. **verification 게이트**: "완료했습니다" 선언 전에 실제 명령 실행 + 출력 캡처.
4. **디자인 게이트**: UI PR 전에 `@gstack-design-review` 최소 1회 실행.

---

## 🤝 하이브리드 워크플로우 (Antigravity + Codex)

솔로 풀스택 개발 환경에서 높은 생산성을 내기 위해, 두 AI 에이전트를 병행 사용합니다.

### 1. 역할 분담
- **Antigravity (기획 및 관리)**:
  - `Manager View` 역할 수행
  - 프로젝트 전체 구조 설계, 컴포넌트 리뷰 및 브라우저 통합 검증
  - 코드 작성 전 TDD 규칙 점검 및 멀티에이전트 조율
- **Codex (실행 및 코딩)**:
  - 백그라운드 터미널(CLI) 및 앱을 통한 무거운 구현/리팩토링 전담
  - SWE(Software Engineer) 수준의 깊은 논리 코딩 및 대량 파일 조작

### 2. 핸드오프 (Handoff) 및 실행 프로토콜
1. **명세(Spec) 작성**: Antigravity가 `docs/superpowers/specs/` 하위에 요구사항과 설계 명세서를 작성합니다.
2. **백그라운드 위임**: Antigravity가 `.agent/skills/using-codex` 스킬을 통해 터미널에서 `codex "Implement [Task] based on [Spec]"` 명령어를 실행합니다.
3. **병렬 검토**: Codex가 백그라운드에서 작업하는 동안 Antigravity는 다른 기획 작업을 하거나, 작업 완료 후 `git diff`로 결과를 통합 검증합니다.

---

## 🔀 명령어 라우팅 규칙

사용자 요청을 받으면 다음 패턴에 따라 에이전트/스킬을 선택한다:

| 사용자 요청 패턴 | 사용할 스킬 |
|---|---|
| "새 기능 구상" / "이거 어때?" | `@gstack-office-hours` |
| "버그 / 에러 / 안 돼요" | `@sp-systematic-debugging` (절대 Phase 1 건너뛰지 말 것) |
| "새 기능 구현해줘" | story 확인 → `@sp-brainstorming` → `@sp-writing-plans` → **worktree 생성** → `@sp-executing-plans` |
| "코드 리뷰해줘" | `@gstack-review` |
| "배포 준비" | `@gstack-qa` → `@gstack-ship` |
| "디자인 검토" | `@gstack-design-review` (URL 필요) |
| "디자인 초안 필요" | `@gstack-design-consultation` → `@gstack-design-shotgun` |
| 단순 오타/스타일 수정 | 직접 처리 (파이프라인 생략) |

## ⚠️ 충돌 방지 원칙

1. **비즈니스/디자인 판단은 gstack 최우선** — Superpowers나 BMAD는 이 영역을 침범하지 말 것
2. **문서 구조/애자일 관리는 BMAD 최우선** — 스토리 없이 구현 금지
3. **코드 실행/TDD는 Superpowers 최우선** — BMAD `/dev`는 Superpowers에 위임
4. **세션 분리** — Phase 전환 시 새 세션. 산출물은 `docs/` 또는 `_bmad-output/`에 저장
5. **가벼운 작업은 풀 파이프라인 우회** — 오타, 스타일 수정 등

## 🧱 Worktree 규칙

- `main` 브랜치는 오직 `main/` 디렉터리에만 있고, 절대 feature 체크아웃하지 않는다
- 모든 feature 작업은 `../wt/<prefix>-<name>/` 형태의 linked worktree에서 수행
- 접두사 규칙:
  - `story-` — BMAD 스토리 구현
  - `exp-` — vibe coding / 실험 (실패 시 폐기)
  - `review-` — PR 리뷰 전용
  - `hotfix-` — 긴급 버그 수정
- 포트 할당: main(3000/3001), wt-1(3010/3011), wt-2(3020/3021), ...
- DB: `pnpm wt:add`가 자동으로 worktree별 DB 클론 생성
- 공유 파일(`.cursor/rules`, `AGENTS.md`, `DESIGN.md` 등)은 **main에서만 수정**, worktree는 rebase

## 📁 프로젝트 구조

```text
modu-theme/
├── AGENTS.md                    ← 이 파일 (공통 매니페스트)
├── docs/
│   ├── DESIGN.md                ← 디자인 시스템 SSOT
│   ├── prd/                     ← BMAD PM 산출물
│   ├── architecture/            ← BMAD architect 산출물
│   ├── superpowers/specs/       ← brainstorming 결과
│   └── superpowers/plans/       ← writing-plans 결과
├── _bmad-output/stories/        ← BMAD 스토리
├── .cursor/rules/               ← Cursor .mdc 매니페스트
│   ├── superpowers/             ← 13개 Superpowers 스킬
│   ├── gstack/                  ← 디자인 4종 + 리뷰/QA 4종
│   └── bmad/                    ← BMAD 에이전트 rules
├── .agent/                      ← Antigravity 전용
│   ├── skills/                  ← 13개 SKILL.md
│   ├── workflows/               ← gstack/BMAD 포트
│   └── rules/                   ← 가드레일
├── scripts/                     ← wt:* 스크립트
├── vendor/                      ← pretext.js (gstack design-html)
├── tailwind.config.ts           ← DESIGN.md 토큰 매핑
├── pnpm-workspace.yaml          ← enableGlobalVirtualStore: true
└── .worktreeinclude             ← worktree 자동 복사 파일 목록
```
