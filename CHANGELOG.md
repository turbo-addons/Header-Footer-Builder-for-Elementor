# Changelog

## [Unreleased]
### Added
- Full ElementsKit-style Mega Menu feature set (per-menu-item): icon + icon color, badge (text/color/background), mega menu width type (Default / Full / Custom) with custom width, position type (Default / Relative), Ajax load, and mobile submenu content type (builder content vs WP submenu list).
- Tabbed "Mega Menu" admin modal (Content / Icon / Badge / Settings) opened from Appearance → Menus, with a template select and a "Create Mega Menu Template" button that creates a new Elementor template and opens it in the editor.
- Menu-level "Enable this menu for Megamenu content" metabox.
- REST endpoints for saving/loading menu-item settings and Ajax-loading megamenu content, plus a content-editor redirect endpoint.
- Mega Menu walker now renders badges, icons, submenu indicators, width data attributes, position classes, and the Elementor megamenu panel (with Ajax-load placeholder).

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
  