# Spec: Mega Menu per-item width

Status: complete (2026-12-01)

## Problem statement
Appearance → Menus → Mega Menu → Settings offers "Mega Menu Width as: Default / Full Width / Custom Width" and a "Menu Width" field. The walker prints the `tahefobu-dropdown-menu-{type}` class and `data-vertical-menu`, but `assets/js/mega-menu-hf.js` stopped applying them, so the setting does nothing on the site.

## Goals
- Default Width: the panel follows the widget's responsive Panel Width (unchanged).
- Full Width: the desktop panel spans the viewport from its left edge.
- Custom Width: the desktop panel uses the item's px width and the widget's Panel Alignment.

## Non-goals
- No change to the mobile (hamburger) menu, the admin modal, or saved data.

## Scope
`assets/js/mega-menu-hf.js` (`tahefobuItemWidth()`, `tahefobuApplyPanelAlign()`).

## Acceptance criteria
- Custom Width 900 → the desktop panel is 900px wide, aligned per the widget setting.
- Full Width → panel width = `documentElement.clientWidth`, left edge at 0.
- Default Width → no inline width; the widget's Panel Width applies.

## Risks / notes
- Sites that chose Full/Custom earlier and relied on the widget width will now see the item setting (the setting they picked).
- The script is versioned with the plugin version, so browsers pick it up after the next version bump.

## Verification checklist
- [x] `node --check assets/js/mega-menu-hf.js`
- [x] Live demo, Full Width: panel 1440px = viewport, left edge 0 (inline width applied). Default Width path is unchanged code; Custom Width not checked live.

## Addendum: mobile link styles leaking into the panel
Problem: `.tahefobu-mega-mobile-menu a` (CSS) and the widget's Mobile Menu selectors styled every `<a>` in the hamburger menu, including links inside the Elementor template shown for a mega item, so Icon List items stacked the icon above the text.
Fix: the selectors now use `a:is(.tahefobu-menu-nav-link, .tahefobu-dropdown-item)` (the walker's own link classes) in `assets/css/mega-menu-hf.css` and `widgets/mega-menu-hf.php`.
- [x] `php -l widgets/mega-menu-hf.php`
- [x] Phone (390px): the Destinations template keeps the Icon List layout; menu links keep their mobile styling.
