# Changelog

## [1.3.7] - 2026-12-30
### Fixed
- With Elementor's CSS Print Method set to "Internal Embedding", the header/footer template CSS was echoed at the start of the response: robots.txt (Google Search Console syntax errors), `wp-sitemap.xml` and feeds (invalid XML), and normal pages before the doctype (quirks mode). The template CSS is now enqueued on `wp_enqueue_scripts` (priority 20) instead of `template_redirect`, after Elementor registers `elementor-frontend`.
### Changed
- With "External File", the header/footer template stylesheet now loads after the theme and page stylesheets instead of before them.

## [1.3.6] - 2026-12-03
See `specs/mega-menu-item-width.md` and `specs/turbo-guard-cross-promo.md`.
### Removed
- Expired Turbo Guard Black Friday banner (markup, CSS and the two banner images) from the dashboard sidebar.
### Added
- Dismissible Turbo Guard recommendation notice (`includes/class-hfb-recommend-turbo-guard.php`): Dashboard, Plugins and the plugin's own page only; after 7 days; hidden while Turbo Guard is active or while the Turbo Addons recommendation shows; permanent per-user dismissal shared with other WP-Turbo plugins.
### Changed
- Sidebar Turbo Guard card: context-aware button (`tahefobu_turbo_guard_cta()`): Install, Activate or Open Malware Scanner; ICP copy for hacked / SEO-spam sites.
### Fixed
- Mega Menu: the per-item **Mega Menu Width as** setting in Appearance → Menus (Default / Full Width / Custom Width + Menu Width) had no effect on the site; every panel used the widget's Panel Width. Full Width now spans the screen and Custom Width uses the item's px width on desktop; Default Width still follows the widget's Panel Width.
- Mega Menu on phones: the mobile menu's link styles (block, padding, colour, typography, width) also hit every link inside a mega menu template, so Icon Lists, buttons and cards in the panel broke apart (icons above their text). The styles and the widget's Mobile Menu controls now target only the menu's own links.

## [1.3.5] - 2026-11-16
See `specs/spec-1.3.5-audit-fixes.md`.
### Fixed
- Theme-hide CSS hid every `<header>`/`<footer>` on the page — including post titles (`.entry-header`), comment/blockquote footers, and `header`/`footer`-tag containers inside Turbo templates. Selectors are now scoped away from post content and our own wrappers (`tahefobu_theme_hide_css()`).
- Removed the duplicate theme-hide `<style>` printed on `wp_head` (its `.elementor-location-header{display:block}` contradicted the enqueued rule).
- Header "Scroll Animation" never hid the header: the FOUC reveal gate (`transform:none`, `opacity:1` at ID specificity) overrode the scroll classes. The gate now only styles the not-ready state.
- Header Effects: switching to the solid state removed the transparent (absolute) class and shifted page content; the class is now kept and the solid colour applied inline with `!important`.
- `tahefobuMegaAjax` was localized up to 3× per page (`tahefobu_register_assets()` now runs once).
- Mega Menu Ajax-loaded panels now run Elementor element handlers for the injected content.
- Copyright widget year now uses the site timezone (`wp_date`).
- Site Logo "Logo Not Set" placeholder is translatable and only shown inside the Elementor editor.
- Mega Menu walker no longer prints an empty `style="color:"` on icons.
- Plugin header: `Requires at least` raised to 5.3 (uses `wp_body_open` / `wp_date`), added `Requires PHP: 7.4`.
- Header Effects "Transparent Header": in the Elementor editor the section dropped ~60px (the empty section wrap let the Add Section box's margin collapse through); the section now stays in normal flow while editing.
- Header Effects on the frontend: the transparent header sat a few px below the top edge because the next element's margin collapsed through the 0-height header wrapper; the wrapper is now `display:flow-root`.
- Logged-in users: the sticky / scroll-animation header slid over the WP admin bar and blocked its links. The top offset now follows the admin bar (32px, 46px, or 0 below 600px where the bar scrolls away), the fixed header's z-index sits below the bar, and a hidden header no longer catches clicks.
- Scroll animation with a transparent Header Effects section never moved the header (its wrapper is 0px tall); the section itself now slides out of view.
- Animation-only mode was never sticky: the `#tahefobu-header { position: relative }` rule out-ranked the class rule. Sticky is now applied inline.
- Admin dashboard on phones: the template table stretched the page past the viewport and cut off the action buttons; rows now stack as cards under 640px.
- Dashboard empty-state text typo ("Heder") and the mismatched "Add New" text after deleting the last template.
- Header behavior/effects JS and the header stylesheet are versioned with the file modification time (`tahefobu_asset_ver()`), so a cached old JS can no longer run against a newer stylesheet.
### Security
- `tahefobu/v1/megamenu/get_megamenu_content` (public) now only renders mega-menu template post types and refuses password-protected posts.
- `tahefobu/v1/megamenu/save_menuitem_settings` is POST-only and validates the id is a nav menu item.
### Performance
- Header/footer matchers are memoized per request; footer `body_class` reuses the computed result instead of re-matching.
- Reveal-gate inline CSS is only enqueued on pages where a Turbo header renders.
- Sticky, scroll-animation and header-effects scroll handlers are passive and `requestAnimationFrame`-throttled; effects touch the DOM only on state change.
- Mega Menu item settings are decoded once per request.

## [1.3.3] - 2026-09-16
### Added
- "Menu Alignment" (left/center/right) control in the Mega Menu widget's Style → Mobile Menu section.
- "Menu Padding" control in the Mega Menu widget's Style → Mobile Menu section.
- "List Style" switcher in the Mega Menu widget's Style → Dropdown section (show/hide submenu bullets).
- "Enable icon" toggle in the Mega Menu per-item settings modal (Appearance → Menus) so an icon can be switched off without deleting the selection.

### Removed
- Mega Menu Content tab "Item Alignment", "Toggle Alignment", and "Align" controls (they had no visible effect; mobile text alignment is now handled by "Menu Alignment" in the Style tab).
- Menu-level "Enable this menu for Megamenu content" checkbox in Appearance → Menus (mega menu is now enabled per-item only, via the item's "Mega Menu" modal).
- Unused Font Awesome CSS variants (`all.css`, `brands.css`, `regular.css`, `solid.css`, `font-awesome.css`, `fontawesome.css`, `svg-with-js.css`, `v4-shims.css` + their `.min` copies) — only `all.min.css` is enqueued.
- Dead `assets/css/turbo-header-style.min.css` and empty `assets/css/turbo-footer-template-popup.css`.
- The silent fatal-error reporter (`HFB_Issue_Reporter`) — the plugin no longer captures PHP errors or automatically emails `support@turbo-addons.com` from users' sites, and the `?test_turbo_error=1` diagnostic and "Tools → HFB Errors" admin page are gone.

### Fixed
- Fatal error `Too few arguments to function TAHEFOBU_Mega_Menu::render_item_fields()` — the `wp_nav_menu_item_custom_fields` hook fires with 4 arguments on many sites while the callback required 5. The 5th parameter is now optional.
- Fatal error `Failed opening required` after interrupted/partial plugin updates — plugin component `require_once` calls are now guarded so a single missing file degrades gracefully instead of white-screening the site.
- Header/footer widgets (Menu, Icon Button, Top Bar, Site Logo, Copyright, Mega Menu) painting as an unstyled list — their base stylesheets are now enqueued in `<head>` whenever a header or footer will render, eliminating the "menu without CSS" flash and part of the FOUC.
- Header could flash (or get stuck) as an unstyled list on cached/live sites — the header is now revealed right after first paint (once render-blocking stylesheets are applied), with `load`/timeout safety nets, instead of too early (DOM ready) or too late (`window.load`).
- Mega Menu mobile "Divider" switcher had no effect when unchecked — the divider is now opt-in via the switcher instead of an unconditional default border.
- Mega Menu "Menu Item Width" control was resizing dropdown (submenu) items instead of top-level menu items.
- Mega Menu mobile menu showed a double scrollbar (page + menu) when open — page scrolling is now locked while the menu is open.
- Mega Menu dropdown (submenu) items were showing list-style bullets by default — now hidden unless the "List Style" switcher is enabled.
- Mega Menu "Item Padding" (Dropdown section) left/right values now also inset the dropdown divider, so horizontal padding creates a visible gap (previously the divider stayed edge-to-edge).
- Mega Menu regular submenu dropdowns were not showing on desktop (hover or click) — only the Elementor mega panel had show rules. Desktop dropdowns now appear on hover/click like the mobile accordion.
- Mega Menu desktop dropdowns near the right edge of the screen were being clipped — they now flip to open leftward (right-aligned to the item) when they would overflow the viewport.
- Mega Menu panel alignment could be wrong in the Elementor editor preview (measured before final layout) while correct on the live site — alignment now re-runs after the widget renders and when the panel opens.
- Mega Menu dropdown text could overflow past the dropdown edge — the dropdown now sizes to its content (`width: max-content`, capped at 360px) and links wrap with `white-space: normal` / `overflow-wrap: break-word`, so long item titles fit instead of clipping.
- Navigation Menu dropdown text overflowed its fixed 180px box (inherited `white-space: nowrap`) — the submenu now auto-sizes to its content (capped at 300px) and wraps long item titles.
- Navigation Menu dropdowns near the right edge of the screen were clipped — first-level submenus now flip to open leftward (right-aligned to the item) when they would overflow the viewport.
- Security: menu-item titles in the Mega Menu walker are now escaped with `wp_kses()` to prevent stored XSS.
- Performance: the header template was rendered twice per page (once into a large render-blocking inline JS fallback in `<head>` and again on `wp_body_open`) — the redundant `<head>` pre-render is removed, halving the Elementor render cost and letting the header appear together with the page instead of after it.
- Performance: widget stylesheets (and the 58 KB Font Awesome) were enqueued on every header/footer page regardless of which widgets the template used — now only the CSS for widgets actually present in the template is loaded in `<head>`, with Font Awesome loading only when the Mega Menu widget is used.
- Performance: `turbo-header-style.css` was registered under three handles (`tahefobu-header-style`, `tahefobu-site-logo-style`, `tahefobu-copy-right-style`), so the same file could load 2–3× — the site-logo/copyright handles are now stub dependencies of the single `tahefobu-header-style` handle, so the file loads once.

## [Unreleased]
### Added
- Full ElementsKit-style Mega Menu feature set (per-menu-item): icon + icon color, badge (text/color/background), mega menu width type (Default / Full / Custom) with custom width, position type (Default / Relative), Ajax load, and mobile submenu content type (builder content vs WP submenu list).
- Tabbed "Mega Menu" admin modal (Content / Icon / Badge / Settings) opened from Appearance → Menus, with a template select and a "Create Mega Menu Template" button that creates a new Elementor template and opens it in the editor.
- REST endpoints for saving/loading menu-item settings and Ajax-loading megamenu content, plus a content-editor redirect endpoint.
- Mega Menu walker now renders badges, icons, submenu indicators, width data attributes, position classes, and the Elementor megamenu panel (with Ajax-load placeholder).
- Dashboard cross-sell card promoting the free Turbo Guard security plugin, linking to its WordPress.org plugin page (`https://wordpress.org/plugins/turbo-guard/`).

### Changed
- Dashboard: creating a header/footer now shows an in-screen "Redirecting to Elementor editor…" loader while the browser navigates to the editor, instead of closing the modal and flashing the template list.

## [1.3.0] - 2026-08-12
### Added
- Advanced display conditions for headers & footers: Front Page, All Pages, 404, Search Results, Date Archives, taxonomy term archives, author archives, logged-in/logged-out users, user roles, and device targeting (desktop/tablet/mobile). Backward-compatible with existing saved conditions.
- Header Effects panel inside the Elementor editor (Advanced tab of any Section/Container in a header template): Transparent Header → Solid on scroll, with configurable scroll distance, solid background color, and bottom shadow. Settings are stored in the Elementor template data, not post meta.
- New standalone **Mega Menu** widget with professional per-menu-item setup (pattern borrowed from ElementsKit): in **Appearance → Menus**, each top-level menu item gets a "Turbo Mega Menu" section where you enable the mega menu and assign an Elementor template (with a direct Edit-with-Elementor link). Width modes: Default / Full Width / Custom Width. The widget picks a menu and renders it with a custom Walker — a proper full-width animated panel on hover or click. Completely separate from the regular Menu widget.
- Responsive **Mobile Menu** for the Mega Menu widget: hamburger toggle with 5 icon variants + alignment, breakpoint selector (Mobile/Tablet/Laptop/All Sizes) driven by CSS media queries — renders correctly in the Elementor editor preview — plus accordion submenus and Mobile Menu style controls (toggle color/size, menu background, item colors). Fully opt-in via the "Responsive / Mobile Menu" switch.
- DB version option (`tahefobu_db_version`) with a safe upgrade routine that flushes cached template matching on version changes.

### Fixed
- Security: the `?test_turbo_error=1` diagnostic report is now restricted to logged-in administrators (previously viewable by any visitor).
- Headers configured with "All Pages" display condition now render (previously silently never displayed).
- Header no longer stays invisible when JavaScript is unavailable — the opacity gate is scoped to JS-enabled pages with a no-script override.
- The "Enable server-side header fallback (wp_body_open)" admin toggle now actually controls the fallback.
- Declared minimum Elementor version raised to 3.5.0 (matches actual code requirements; prevents silent broken widgets on older Elementor).
- Guarded `Elementor\Plugin::$instance->breakpoints` access so the Menu widget cannot fatal on older Elementor.
- Fixed malformed Dropdown Offset slider control in the Menu widget.
- Fixed `esc_attr()` double-encoding of external-link/nofollow attributes in the Top Bar widget.
- Registered missing style handles for Site Logo and Copyright widgets (previously rendered unstyled).
- Guarded `get_current_screen()` null returns and null-safe `strpos()` in the menu walker (PHP 8.1+).

### Notes
- Fully backward compatible: no CPT slug, meta key, widget name, or stored data format changes. Existing headers, footers, and Elementor data keep working unchanged.

## [1.2.7] - 2026-08-03
### Added
- Server-side header fallback via `wp_body_open` (guarded by filter `tahefobu_enable_wp_body_open_fallback`).
- Admin Tools → HFB Errors page to view and clear captured fatal/uncaught errors.
- Admin toggle to enable/disable the server-side fallback (Tools → HFB Errors).

### Fixed
- JS fallback for early header insertion is now guarded to avoid duplicate insertion.

### Notes
- The server-side fallback is opt-in via filter and has an admin toggle to quickly disable if compatibility issues are observed.
- Recommended: test on staging before wide rollout. Monitor captured errors after release.
  