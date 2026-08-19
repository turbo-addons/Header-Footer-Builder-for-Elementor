# Sticky Header Warning for Header Effects

## Problem

The "Header Effects" feature (transparent → solid on scroll, controlled in the
Elementor editor) only works when the header template has "Make Header Sticky"
enabled. When sticky is off, the header scrolls away with the page, so the
transparent/scroll effect never shows. Users are not informed of this
dependency in the admin modals, leading to confusion about why Header Effects
do nothing.

## Goals

- Show a warning message next to the "Make Header Sticky" checkbox in both the
  "Create New Header" modal and the "Edit Header Conditions" modal.
- The message explains that Header Effects will not work unless sticky header
  is enabled.

## Non-goals

- No change to sticky/header-effect runtime behavior.
- No new settings or meta keys.
- No changes to the footer modals.

## Scope

- `header-footer-template/header-builder/turbo-header-template.php` (both
  modals' "Header Style" section).
- `assets/css/turbo-header-template-popup.css` (warning styling).

## Acceptance Criteria

- The "Create New Header" modal shows a warning beside "Make Header Sticky".
- The "Edit Header Conditions" modal shows the same warning beside "Make Header
  Sticky".
- The message text is translatable via `esc_html_e()`.
- Existing sticky/animation checkboxes still work unchanged.

## Risks / Notes

- Minor UI addition only; no PHP logic changed.
- Keep the warning short so it does not break the modal layout.

## Implementation Plan

1. Add a styled warning element after the "Make Header Sticky" label in the
   create modal.
2. Add the same warning element in the edit conditions modal.
3. Add `.tahefobu-sticky-warning` styles to the popup CSS.

## Verification Checklist

- [ ] PHP syntax check passed
- [ ] Both modals render the warning beside "Make Header Sticky"
- [ ] No regression in sticky/animation toggles
- [ ] Text uses `esc_html_e()` for translation
