# Mega Menu — ElementsKit Feature Clone

## Problem
The current Mega Menu widget only supports "enable + Elementor template + width" per
menu item. ElementsKit's Mega Menu offers a richer feature set (icon, badge, position
type, custom/full width, Ajax load, mobile submenu content type, and a dedicated
Elementor "content" post edited from the menu screen). This spec brings our Mega Menu
to 100% feature parity with the ElementsKit Mega Menu module.

## Goals
- Per-menu-item settings: enable, icon + icon color, badge text/color/background,
  width type (default/full/custom) + custom width value, position type
  (relative/top), Ajax load on/off, mobile submenu content type (builder content /
  WP submenu list).
- A tabbed admin modal (Content / Icon / Badge / Settings) opened from a "Mega Menu"
  button on each top-level menu item in Appearance → Menus.
- Content tab: a template `<select>` (existing Elementor templates) plus a
  "Create Mega Menu Template" button that creates a new Elementor template and
  opens it in the editor.
- A menu-level "Enable this menu for Megamenu content" metabox.
- REST endpoints: save/get menuitem settings, get megamenu content (for Ajax load),
  and a create-template endpoint.
- Custom walker renders badges, icons, submenu indicators, width data attributes,
  position classes, and the Elementor megamenu panel (with Ajax-load placeholder).

## Non-goals
- Replacing the regular `Menu` (navigation-menu-hf) widget.
- Porting ElementsKit's offcanvas mobile drawer — the existing mobile dropdown is kept.
- Shipping the ElementsKit icon font; Font Awesome (already used by the plugin) is used.
- Pro/upsell gating (ElementsKit's "PRO" labels are not replicated).

## Scope
- `includes/class-tahefobu-megamenu.php` (rewrite: backend module + walker)
- `assets/css/megamenu-admin.css`, `assets/js/megamenu-admin.js` (new admin UI)
- `assets/css/mega-menu-hf.css`, `assets/js/mega-menu-hf.js` (extend frontend)
- `assets/vendor/fonticonpicker/*`, `assets/vendor/font-awesome/*` (new vendor assets)
- `widgets/mega-menu-hf.php` (update render)
- `helper/helper.php`, `header-footer-builder-for-elementor.php` (asset + init wiring)

## Acceptance Criteria
- Every ElementsKit per-item option is editable in the modal and persisted.
- Badge, icon, submenu indicator, and megamenu panel render on the frontend.
- Full/default/custom width + relative/top position behave correctly.
- Ajax load fetches megamenu content on first open.
- Mobile submenu content type (builder vs WP list) is honored.
- "Edit Megamenu Content" opens the Elementor editor for the item's content post.
- Backward compatible with previously saved per-item settings (enable + template).

## Risks / Notes
- Existing settings use an array format (`enable`/`template`/`width`/`width_value`);
  the new format is JSON with more keys — a migration maps old → new on read.
- The content CPT must be public + elementor-capable but hidden from admin menus.
- Elementor editor inside an iframe is used exactly as ElementsKit does.
- Nonces + capability checks on all REST endpoints (security skill applied).

## Implementation Plan
1. Copy fonticonpicker + Font Awesome vendor assets.
2. Rewrite the backend class: settings model, admin modal + metabox, REST, content CPT,
   editor redirect, and the custom walker.
3. Write admin CSS/JS for the modal, tabs, icon picker, and save/load.
4. Extend frontend CSS/JS for badge/icon/position/width/Ajax/mobile content type.
5. Update the mega-menu widget render() to use the new walker output.
6. Wire asset registrations and init in helper.php + main plugin file.

## Verification Checklist
- [ ] PHP syntax check passed for all modified PHP files
- [ ] No regression in the existing Mega Menu widget
- [ ] Admin modal saves/loads settings and opens Elementor content editor
- [ ] Frontend renders badge/icon/panel, width + position + Ajax load work
- [ ] Security review (escaping, nonce, capability checks) applied
