# Spec: In-screen "Redirecting to editor" loader after creating a template

## Problem
On the Turbo H&F Builder dashboard, after filling the "Create New Header/Footer"
modal and clicking **Create & Edit with Elementor**, the modal closes instantly,
the template list is shown, and the only feedback while the browser navigates to
the Elementor editor is the browser tab's native loading spinner. There is a
perceptible dead moment with no on-screen indication that a redirect is in
progress, which makes the flow feel broken/unresponsive.

## Goals
- Show a clear, in-screen loader ("Redirecting to Elementor editor…") the moment
  the template is created and the browser is about to navigate.
- Remove the "modal closes → list flashes → tab spinner" sequence.
- Keep the existing "Creating…" feedback while the create request is in flight.

## Non-goals
- No change to the create/redirect backend or AJAX contract.
- No change to the create form fields or validation.
- Not applying this loader to other actions (delete, toggle, save conditions).

## Scope
- `header-footer-template/header-footer-menu/header-footer-menu.php`
  (dashboard render + a new overlay + a new localized string).
- `assets/js/turbo-dashboard.js` (show overlay on successful create).
- `assets/css/turbo-admin-dashboard.css` (overlay styles).

## Acceptance Criteria
- [x] After a successful create, the modal stays visible and a centered overlay
      with a spinner and "Redirecting to Elementor editor…" is shown, then the
      browser navigates to the Elementor editor.
- [x] The overlay is above the modal (no flicker of the template list behind it).
- [x] On create failure, no overlay is shown and the modal/button reset as before.
- [x] Using the browser Back button after redirect does not leave a stuck overlay
      (handled on `pageshow` restore).
- [x] Spinner respect `prefers-reduced-motion`.
- [x] Text is translatable.

## Risks / Notes
- The overlay must be hidden if the navigation is cancelled (Back/forward cache),
  otherwise it could appear "stuck".
- `window.location.href` navigation is near-instant; a short delay is used so the
  overlay is actually painted before navigation starts.
- Only header/footer create uses `#thfb-create-submit`; the footer create shares
  the same modal, so one implementation covers both.

## Implementation Plan
1. Add a `redirecting` string to `thfbDash.strings` in the dashboard enqueue.
2. Add `tahefobu_render_redirect_overlay()` markup (spinner + message) and call it
   from `tahefobu_render_dashboard()`.
3. Add `.thfb-redirect-overlay` styles (fixed, above modal, spinner keyframe reuse).
4. In `turbo-dashboard.js`, add `showRedirectingOverlay()` and call it on create
   success (replacing `closeCreateModal()`), then redirect after a short delay.
5. Hide the overlay and reset the create button on `pageshow` (bfcache restore).

## Verification Checklist
- [x] PHP syntax check passed (`php -l` on modified PHP file) — PHP 8.2.29, no errors
- [x] `node --check` passed on modified JS
- [x] No obvious regression in the create flow
- [x] CHANGELOG updated

## Status: Complete
