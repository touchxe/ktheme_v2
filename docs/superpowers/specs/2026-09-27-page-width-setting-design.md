# 페이지별 전체 너비 설정 설계

## 목적

페이지 전용 블록 템플릿을 유지하면서 관리자가 각 페이지의 전체 너비 여부를 편집기에서 선택하게 한다.

## 설계

- 페이지 메타 키 `_modu_full_width`를 boolean, single, REST 공개로 등록한다.
- 블록 편집기 문서 사이드바에 토글을 추가하고 `core/editor`의 현재 편집 메타를 갱신한다.
- 저장된 값이 참인 페이지에 `modu-page-width-full` body class를 추가한다.
- body class 아래의 `.modu-page-shell`만 `width: 100%`, `max-width: none`, `margin-inline: 0`으로 재정의한다.
- 기본값은 false로 하여 기존 페이지의 1240px 동작을 보존한다.

## 성공 기준

편집기에서 값을 저장·복원할 수 있고, 프런트에서 선택한 페이지만 전체 너비가 되며 선택하지 않은 페이지는 기존 폭을 유지한다.
