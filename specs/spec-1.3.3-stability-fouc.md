# Spec: 1.3.3 Stability & FOUC Bugfix Release

## Problem

The plugin (1.3.2) is generating a high volume of fatal-error reports and a
series of frontend rendering complaints. A full audit of the codebase plus the
last 10 days of `support@turbo-addons.com` mail surfaced the following concrete
issues:

1. **Fatal — Mega Menu argument count** (5+ unique sites). `TAHEFOBU_Mega_Menu::render_item_fields()`
   is registered for 5 arguments but the `wp_nav_menu_item_custom_fields` hook
   fires with 4, producing `Too few arguments ... 4 passed ... exactly 5 expected`.
   Reported against PHP 7.4, 8.2, 8.3 and 8.5.
2. **Fatal — "Failed opening required"** (multiple sites). Unguarded `require_once`
   calls in `header-footer-builder-for-elementor.php` and `turbo-header-render.php`
   fatal the whole site when a file is missing (typically after an interrupted /
   partial plugin update).
3. **"Menu list without CSS" / FOUC.** The widget base stylesheets
   (`tahefobu-navigation-menu-style`, etc.) are only enqueued during late Elementor
   rendering (`wp_body_open` / `wp_footer`), i.e. after `wp_head`, so the header/footer
   widgets paint as an unstyled list before CSS arrives.
4. **Stored XSS risk.** The Mega Menu walker echoes the menu-item title through
   `apply_filters('the_title', ...)` without escaping.
5. **Performance — header renders twice.** `turbo-header-template.php` pre-rendered the
   full header markup in `wp_head` (priority 2) as a large render-blocking inline JS
   fallback, then rendered it again on `wp_body_open`. This doubled the Elementor render
   cost and delayed `DOMContentLoaded` (which delays the `tahefobu-ready` reveal), making
   the header appear after the page.
6. **Dead assets.** Unused Font Awesome CSS variants and stray `.min`/empty CSS files were
   shipped in the plugin zip.

## Goals

- Eliminate the two classes of fatal errors (arg-count and missing-file).
- Ensure header/footer widget CSS is enqueued in `<head>` to kill the unstyled flash.
- Close the unescaped-title XSS vector in the Mega Menu walker.
- Keep the change small, backward-compatible, and low-risk.

## Non-goals

- No new features, CPT/meta-key/widget-name changes, or data migrations.
- No redesign of the header/footer render pipeline beyond the CSS enqueue timing.
- No changes to `vendor/` (Freemius) or the WPPulse SDK logic.

## Scope

- `includes/class-tahefobu-megamenu.php`
- `header-footer-builder-for-elementor.php`
- `header-footer-template/header-builder/turbo-header-render.php`
- `header-footer-template/header-builder/turbo-header-template.php`
- `assets/` (dead CSS/JS removal)
- `CHANGELOG.md`, `README.md`, plugin version bump.

## Acceptance Criteria

- `render_item_fields()` no longer fatals when the hook passes 4 args.
- A missing plugin file (e.g. after a partial update) degrades gracefully instead of white-screening the site.
- Widget base CSS is present in `<head>` whenever a header or footer will render.
- Menu-item titles in the Mega Menu walker are escaped.
- `php -l` passes on every modified file.

## Risks / Notes

- Making `$id` optional in `render_item_fields()` is backward compatible with both
  4-arg and 5-arg hook variants.
- Enqueuing all widget styles for any header/footer render adds a few extra CSS
  `<link>` tags; these are the same files Elementor already enqueues, just earlier.
- The "Mobile menu not working on Chrome/Android" report was reviewed but not
  reproduced; it is tracked as a follow-up. The CSS-timing fix may resolve the
  unstyled portion of it.

## Implementation Plan

1. Make `render_item_fields(..., $id = 0)` optional; keep the `add_action` at 5 args.
2. Add a guarded `tahefobu_require_component()` helper and route all plugin
   `require_once` calls through it (or equivalent `is_readable` guards).
3. Escape the Mega Menu walker title with `wp_kses()`.
4. Enqueue the widget base stylesheets early when header/footer will render.
5. Remove the redundant `wp_head` JS-fallback pre-render so the header is rendered once.
6. Load only the widget stylesheets present in the matched template (conditional asset loading, with a safe fallback), so Font Awesome and unused widget CSS are not enqueued on every page.
7. Dedupe `turbo-header-style.css` so it is registered under one handle (`tahefobu-header-style`) with the site-logo/copyright handles as stub dependencies (file no longer loads 2–3×).
8. Add `lint.ps1` — a pre-release PHP syntax checker so a fatal cannot ship again.
9. Delete the unused Font Awesome CSS variants and stray dead CSS files.
10. Remove the silent fatal-error reporter (`HFB_Issue_Reporter`, `?test_turbo_error=1`, and the "Tools → HFB Errors" admin page) — the plugin no longer emails `support@turbo-addons.com` from users' sites.
11. Bump version to 1.3.3 and update CHANGELOG/README.

## Verification Checklist

- [x] PHP syntax check passed for all modified files
- [x] No obvious regression in the affected render/enqueue areas
- [x] Acceptance criteria satisfied by inspection
- [x] CHANGELOG updated
