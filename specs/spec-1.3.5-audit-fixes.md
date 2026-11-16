# Spec 1.3.5 — Plugin audit: bug fixes & optimizations

Status: Implemented (pending manual browser QA)
Target version: 1.3.5

## Problem
A full audit of the 1.3.4 codebase found several frontend bugs, one public REST
hardening gap, and avoidable per-request work. The worst ones break visible
features (scroll animation, header effects) or hide site content (post titles).

## Findings

### Bugs (fixed in this spec)
| ID | Severity | Area | Problem |
|----|----------|------|---------|
| B1 | High | header/footer hide CSS | `body.turbo-hide-theme-header header` / `body.tahefobu-hide-theme-footer footer, .footer` hide **every** `<header>`/`<footer>` on the page — including `<header class="entry-header">` (post/page titles), `<footer>` in posts/comments/blockquotes, and Elementor containers inside our own templates set to HTML tag `header`/`footer`. |
| B2 | High | header reveal gate | The FOUC gate CSS `html.tahefobu-js #tahefobu-header{transform:none}` + `.tahefobu-ready{opacity:1}` has higher specificity than `.ta-scroll-down` / `.ta-header-hide`, so the "Scroll Animation" (hide on scroll-down) never moves or hides the header. |
| B3 | Medium | header effects JS | When switching to the solid state the JS removes `tahefobu-effects-transparent-yes`, turning the section from `position:absolute` back to in-flow, so page content jumps down by the header height at the scroll threshold. |
| B4 | Low | asset registration | `tahefobu_register_assets()` runs up to 3× per request; each run calls `wp_localize_script()` again, printing `var tahefobuMegaAjax = …` multiple times. |
| B5 | Medium | mega menu REST | `GET tahefobu/v1/megamenu/get_megamenu_content` is public and renders **any** published post id of any post type, and ignores post passwords. `save_menuitem_settings` also accepts `GET` and does not check the id is a nav menu item. |
| B6 | Medium | mega menu ajax load | Ajax-loaded mega menu content is injected without running Elementor's element handlers, so widgets inside it (tabs, sliders, motion effects) stay uninitialised. |
| B7 | Low | copyright widget | Year uses `gmdate()` (UTC), wrong around New Year for non-UTC sites — use `wp_date()`. |
| B8 | Low | site logo widget | "Logo Not Set" placeholder is untranslated and shown to public visitors — show only in the Elementor editor. |
| B9 | Low | mega menu walker | Emits empty `style="color:"` on icons when no color is set. |
| B10 | Low | plugin header | `Requires at least: 4.7.0` but code relies on `wp_body_open` (5.2) and `wp_date` (5.3). |

### Optimizations (done in this spec)
| ID | Area | Change |
|----|------|--------|
| O1 | matching | Memoize `tahefobu_get_matching_{header,footer}_template_id()` per request (after `wp`). Previously header matching ran 2× and footer 2× per page (template_redirect + render/body_class), each re-reading the transient + 2 post-meta lookups. Footer `body_class` now reads the already-computed global. |
| O2 | frontend CSS | The `tahefobu-frontend` inline gate stylesheet was enqueued on **every** frontend page; now only when a header renders. Removed the duplicated theme-hide `<style>` printed in `wp_head` (the enqueued copy already prints in `<head>`). |
| O3 | scroll JS | Sticky, scroll-animation and header-effects handlers are rAF-throttled with passive listeners; header effects only touches the DOM when an element's state changes. |
| O4 | mega menu walker | Per-request cache of decoded item settings (was decoded in both `start_el` and `end_el`). |

### Gaps (documented, NOT changed — need product decision)
- G1 Template priority: matching is first-match in post order, so an older template targeting "All Pages" beats a newer template that explicitly includes a page. A specificity order (include > advanced > broad > entire site) would be more predictable but changes current behaviour.
- G2 Device conditions use server-side UA detection — wrong header/footer is served when a full-page cache does not vary by device.
- G3 Legacy list-screen popups/AJAX in `turbo-header-template.php` / `turbo-footer-template.php` (`edit.php?post_type=…` now redirects to the dashboard) are dead code (~500 lines) — remove in a later release.
- G4 `_tahefobu_is_enabled` meta is written but never read (status uses post_status).
- G5 Template widget-type scan does not follow the Elementor "Template" widget/shortcodes; such nested widgets get their CSS late.

## Goals
- Fix B1–B10 with minimal, targeted edits.
- Apply O1–O4 without changing rendering output.

## Non-goals
- G1–G5, new features, refactoring the legacy popups.

## Scope
`header-footer-builder-for-elementor.php`, `header-footer-template/header-builder/turbo-header-template.php`,
`header-footer-template/footer-builder/turbo-footer-render.php`, `header-footer-template/footer-builder/turbo-footer-template.php`,
`helper/helper.php`, `includes/class-tahefobu-megamenu.php`, `assets/js/turbo-header-behavior.js`,
`assets/js/turbo-header-effects.js`, `assets/js/mega-menu-hf.js`, `assets/css/turbo-header-style.css`,
`widgets/copy-right-hf.php`, `widgets/site-logo-hf.php`, `README.MD`, `CHANGELOG.md`.

## Acceptance Criteria
- Post/page titles (`<header class="entry-header">`) and article/comment footers stay visible when a Turbo header/footer renders; theme header/footer still hidden.
- Elementor containers with HTML tag `header`/`footer` inside Turbo templates stay visible.
- With "Scroll Animation" on, the header slides away on scroll-down and returns on scroll-up.
- Header Effects with "Transparent Header" no longer shifts page content at the scroll threshold.
- `tahefobuMegaAjax` printed once.
- `get_megamenu_content` returns 404 for post types outside the mega-menu template list and for password-protected posts.
- `php -l` passes on all modified PHP files; `node --check` passes on modified JS.

## Risks / Notes
- B1 uses complex `:not()` selectors (Chrome 88+, Firefox 84+, Safari 9+). Older browsers drop the rule → theme header not hidden, header still shown (fail-open).
- B3: solid background is applied with inline `!important` to beat the transparent `!important` rule.

## Implementation Plan
1. Shared `tahefobu_theme_hide_css()` helper builds scoped hide CSS for header & footer.
2. Fix reveal gate CSS; rAF-throttle behavior JS.
3. Effects JS: keep transparent class, toggle `tahefobu-effects-solid` + inline important bg.
4. Static guard in `tahefobu_register_assets()`; memoize matching.
5. REST hardening + walker cache + ajax handler init.
6. Widget fixes, header/readme/changelog version bump to 1.3.5.

## Verification Checklist
- [x] PHP syntax check passed (all modified PHP files)
- [x] JS syntax check passed (`node --check`)
- [x] Regression review of matching / render / enqueue flow
- [x] Security review (REST permission + escaping)
- [ ] Manual browser QA on Hello Elementor + Astra (sticky, scroll animation, header effects, mega menu ajax)
- [x] CHANGELOG / readme updated
