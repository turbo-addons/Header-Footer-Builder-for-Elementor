# Spec: Next-Level Release — Gap-Filling + Back-Compat Hardening

- **Status:** Implemented & verified (php -l passes on all modified files)
- **Target version:** 1.3.0 (backward-compatible minor bump)
- **Transparent → solid on scroll:** implemented as an Elementor-editor panel (Header Effects), not a modal toggle — per user request, cloned from Sticky Header Effects for Elementor
- **Audience:** 20k+ active installs. No existing header/footer/site may break on upgrade.

## Problem statement

Competitive gap analysis vs Elementor Pro Theme Builder and ElementsKit (see below) shows
HFBE is behind on three feature areas while carrying a set of latent defects that are upgrade
and runtime hazards for the live install base.

## Competitive gap summary (research)

| Area | Elementor Pro | ElementsKit | HFBE today |
|---|---|---|---|
| Condition depth (taxonomy, author, 404, search, date, role, device, logged-in) | 18 condition classes | yes | basic only |
| Ready template library | kit | 1000+ | none (EXCLUDED from this spec per user) |
| Transparent → solid on scroll | manual CSS | built-in | no |
| Mega menu | widget (experiment) | dedicated builder | dropdown only |

## Goals

1. Fix every Critical/High risk from the audit without changing stored data formats.
2. Add taxonomy / author / 404 / search / date / front-page / user-role / login-state /
   device display conditions for header AND footer.
3. Add transparent-header → solid-on-scroll behavior.
4. Add a standalone template-based Mega Menu widget (lightweight, no new CPT).
5. Introduce a DB-version + upgrade-routine foundation so future releases stay safe.
6. Keep 100% backward compatibility: no CPT slug changes, no `_tahefobu_*` meta key changes,
   no widget name/control renames, old `_tahefobu_display_targets` values keep working.

## Non-goals

- Ready-made template / layout library (explicitly excluded by user).
- New CPTs or document types.
- Full mega-menu builder with its own editor UI (template-based standalone mega menu widget only).
- Elementor core `container`/flexbox migration of stored templates.

## Scope

### A. Critical & high-risk fixes (back-compat safe)

| # | Fix | Files |
|---|---|---|
| A1 | Gate `?test_turbo_error=1` diagnostic behind `manage_options` | `header-footer-builder-for-elementor.php` |
| A2 | Add `all_pages` branch to header matcher (headers configured "All Pages" currently never render) | `header-footer-template/header-builder/turbo-header-template.php` |
| A3 | Fail-safe opacity gate: only hide header when JS confirmed present; add `<noscript>` override | main file + `turbo-header-behavior.js` |
| A4 | Raise declared min Elementor to 3.5.0 (code already requires `elementor/widgets/register`) + guard `breakpoints` access | main file + `widgets/navigation-menu-hf.php` |
| A5 | Wire dead option `tahefobu_enable_wp_body_open_fallback` (toggle currently has no effect) | `header-footer-template/header-builder/turbo-header-render.php` |
| A6 | Fix malformed SLIDER control (missing `range` wrapper, duplicate `min`) | `widgets/navigation-menu-hf.php:1134-1142` |
| A7 | Fix `esc_attr()` double-encode of attribute strings in Top Bar | `widgets/top-bar-hf.php:371,405` |
| A8 | Register missing style handles referenced by Site Logo & Copy Right widgets | `helper/helper.php` |
| A9 | Guard `$screen->post_type` dereference when `get_current_screen()` is null | header/footer template files |
| A10 | DB version option `tahefobu_db_version` + upgrade routine: bump busts header/footer transients; future migration hook | main file |
| A11 | Null-safe `strpos` on `$args->menu_id`/`menu_class` in nav walker | `widgets/navigation-menu-hf.php` |

### B. Advanced display conditions (header + footer)

New `_tahefobu_display_targets` values (additive — old values untouched):

- `all_pages` (header currently missing this branch)
- `front_page`
- `is_404`
- `is_search`
- `date_archive` (is_date)
- `tax:{taxonomy}:{term_id}` (taxonomy term archives, e.g. `tax:category:5`)
- `author:{id}` (author archives)
- `logged_in` / `logged_out`
- `role:{role_slug}` (current user role)
- `device:desktop` / `device:mobile` / `device:tablet`

Behavior:
- Additive values in the same `_tahefobu_display_targets` array; sanitized with a whitelist-aware
  sanitizer (allow `:` colon) so existing `sanitize_key` calls in matcher caching are upgraded.
- New shared helper `tahefobu_targets_match( $targets, $current_page_id, $is_footer = false )`
  keeps header/footer matchers in sync (single source of truth).
- Admin UI: new option groups in create/edit popups (turbo-header-template.php,
  turbo-footer-template.php) AND dashboard modals (header-footer-menu.php).
- Device detection uses `wp_is_mobile()` + `$_SERVER['HTTP_USER_AGENT']` heuristic for tablet;
  desktop is default. Server-side only (no extra JS).
- Matcher order preserved: exclusions → woo → specific includes → new conditions → entire_site fallback.

### C. Transparent header → solid on scroll

Implemented as a **Header Effects** panel inside the Elementor editor, following the
"Sticky Header Effects for Elementor" pattern (modules/transparent/module.php):

- `includes/class-tahefobu-header-effects.php` registers a "Header Effects" controls
  section on Elementor Section/Container elements (`elementor/element/{section,container}/
  section_effects/after_section_end`), gated to `tahefobu_header` documents only.
- Controls: Enable switch, Scroll Distance (px, default 200), Transparent Header
  (prefix_class `tahefobu-effects-transparent-` + position:absolute selector),
  Solid Background Color, Bottom Shadow switch. All `frontend_available => true` so
  settings print as `data-settings` on the rendered element.
- `assets/js/turbo-header-effects.js` reads `data-settings`, toggles
  `tahefobu-effects-transparent-yes` (transparent) vs solid background + shadow after
  the scroll distance. CSS lives in `assets/css/turbo-header-style.css`.
- Settings are stored in Elementor template data (not post meta) — no data migration,
  zero effect on existing headers that never enabled the panel.

### D. Standalone Mega Menu widget (professional, ElementsKit-pattern)

Implemented as a **completely separate widget** (`TAHEFOBU_Mega_Menu` in
`widgets/mega-menu-hf.php`), not bolted onto the Menu widget. Follows the
ElementsKit mega-menu architecture:

- **Per-menu-item setup in Appearance → Menus** (`includes/class-tahefobu-megamenu.php`):
  - Renders a "Turbo Mega Menu" field group under each top-level menu item via
    `wp_nav_menu_item_custom_fields`: Enable Mega Menu checkbox, Elementor Template
    select (with Edit-with-Elementor link), Panel Width mode (Default / Full / Custom).
  - Saved to post meta `_tahefobu_megamenu_settings` on the menu item via the
    `wp_update_nav_menu_item` action (nonce + capability gated).
- **Custom Walker** `TAHEFOBU_Mega_Menu_Walker` (same file): reads item meta, adds
  `tahefobu-megamenu-has` / `tahefobu-dropdown-menu-{width}` classes + `data-vertical-menu`
  width attr, and in `end_el()` appends `<div class="tahefobu-megamenu-panel">` containing
  `get_builder_content_for_display( $template_id, true )`.
- **Widget controls**: Select Menu, Trigger (Hover/Click), Align, Menu Item styles
  (typography/color/padding), Panel styles (bg/padding/shadow/radius).
- **Frontend**: `assets/css/mega-menu-hf.css` positions the panel absolutely below the item
  with opacity/visibility/translateY transitions (hover or click); `assets/js/mega-menu-hf.js`
  handles click-trigger + custom/full-width sizing from `data-vertical-menu`.
- Registered in `register_new_hf_widgets()`; style/script handles in `helper/helper.php`.
- Guarded: items without enable+template render as normal menu items. The regular Menu
  widget is untouched (diff = A-fixes only).

### E. Housekeeping

- CHANGELOG entry for 1.3.0.
- Fix broken UTF-8 frontmatter in `.claude/skills/elementor-widget-security/SKILL.md`,
  `hfbe-turbo-patterns/SKILL.md`, `hfbe-widget-patterns/SKILL.md` so opencode discovers them.
- Bump `TAHEFOBU_HEADER_FOOTER_BUILDER_FOR_ELEMENTOR_PLUGIN_VERSION` + plugin header to 1.3.0.

## Acceptance criteria

1. Existing stored `_tahefobu_display_targets`, `_tahefobu_include_pages`,
   `_tahefobu_exclude_pages`, `_tahefobu_is_sticky`, `_tahefobu_has_animation` values still
   render identically after upgrade (no migration, no format change).
2. All 11 A-fixes in place; no new PHP warnings on PHP 7.4 / 8.1.
3. Every new condition type from B evaluates correctly for header and footer; matcher cache
   honors new values (cache bumped on upgrade).
4. Transparent header (C) is opt-in and has zero effect when unset.
5. Mega menu (D) renders the assigned Elementor template as a full-width panel under enabled items (hover or click); items without enable+template keep normal dropdown behavior.
6. `php -l` passes on every modified PHP file.
7. Security review (elementor-widget-security): no unescaped output, all new inputs
   sanitized/validated, new AJAX-capable paths nonce+cap gated.
8. Regressions: `?test_turbo_error=1` requires admin; `all_pages` header now renders.

## Risks / notes

- Raising min Elementor to 3.5.0 changes the version gate: users on Elementor 3.0–3.4 will see
  the "requires" admin notice and the plugin will not load until they update. This is the
  correct trade-off vs. the current silent broken-widget behavior (widgets already fail to
  register below 3.5).
- New condition values include `:` and `-`; the old `sanitize_key` in matcher caching strips
  them, so caching must switch to `sanitize_text_field`.
- Mega menu template rendering reuses `get_builder_content_for_display()`; CSS is enqueued by
  Elementor on render. Watch for duplicated CSS under embedded styles — acceptable.
- No uninstall.php is added (out of scope; noted for future).

## Implementation plan (order matters)

1. A-fixes (main file, render files, widgets, helper) — smallest, highest-value, all additive.
2. A10 DB-version foundation early so B/C/D can bust caches correctly on upgrade.
3. B shared matcher helper + header/footer matchers + admin UI (popups + dashboard) + JS.
4. C Header Effects panel in the Elementor editor (controls on Section/Container, effects JS + CSS).
5. D standalone Mega Menu widget (widget controls + render + CSS).
6. E version bump, CHANGELOG, skill frontmatter fixes.
7. Verification: php -l on all modified files + manual regression checklist.

## Verification checklist

- [ ] `php -l` on: main plugin file, helper/helper.php, all 5 widgets, turbo-header-template.php,
      turbo-header-render.php, turbo-footer-template.php, turbo-footer-render.php,
      header-footer-menu.php.
- [ ] On a legacy header saved with `entire_site` + sticky + animation: renders identically pre/post.
- [ ] Header with `all_pages` now renders on a static page.
- [ ] Taxonomy/author/404/search/date/role/login/device conditions render on the right pages,
      and do not render on wrong pages.
- [ ] `?test_turbo_error=1` as anonymous → no output; as admin → report.
- [ ] Header Effects (editor, Advanced tab of a Section/Container in a header template): with Transparent Header ON the header is transparent + overlaps content at top, then turns solid (configured color) + shadow after the scroll distance; zero effect when disabled.
- [ ] Mega Menu widget: enable "Turbo Mega Menu" on a top-level item in Appearance → Menus, assign an Elementor template → full-width animated panel renders on hover (and on click when Trigger=Click); custom/full width modes apply; unassigned items keep normal dropdown; regular Menu widget unaffected.
- [ ] wp_body_open fallback toggle actually disables the server fallback when unchecked.
- [ ] No new PHP notices with WP_DEBUG on.
