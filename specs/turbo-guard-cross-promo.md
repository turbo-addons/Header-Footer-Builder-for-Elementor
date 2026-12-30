# Turbo Guard cross-promotion + Black Friday card removal (1.3.6)

## Problem
- The dashboard sidebar still shows the Turbo Guard Black Friday banner after the offer ended.
- The Turbo Guard sidebar card only links to a plugin search, and it is seen only by people who open our dashboard page.
- Header Footer Builder (30K+ installs) is the free top-of-funnel for Turbo Guard in the WP-Turbo ICP plan, but it does not reach site owners at the moment they may need a malware scan.

## Goals
- Remove the expired Black Friday banner, its CSS and images.
- Make the sidebar card's button context-aware (Install, Activate, or Open Malware Scanner) and speak to the ICP (hacked sites, Japanese SEO spam).
- Add a calm, dismissible admin notice offering a free scan with Turbo Guard.

## Non-goals
- No discounts, countdowns or fear-based copy.
- No site-wide nag: the notice never appears on editor screens or unrelated admin pages.
- No remote requests or tracking.

## Scope
- `header-footer-template/header-footer-menu/header-footer-menu.php`: banner removed, `tahefobu_turbo_guard_cta()` added, card copy updated.
- `assets/css/turbo-admin-dashboard.css`: banner styles removed.
- `assets/images/turbo_guard_black_friday*.{png,jpg}`: deleted (no references left).
- `includes/class-hfb-recommend-turbo-guard.php` and `assets/css/turbo-guard-notice.css`: new notice.
- `header-footer-builder-for-elementor.php`: loads the notice.

## Acceptance Criteria
- No Black Friday text, image or CSS remains in the plugin.
- The sidebar button shows Install, Activate or Open Malware Scanner depending on Turbo Guard's state.
- The notice shows only when all of these hold:
  - the user can install or activate plugins;
  - the screen is Dashboard, Plugins or the plugin's own page;
  - the plugin has been in use for 7 days or more;
  - Turbo Guard is not active;
  - the user has not dismissed it;
  - the Turbo Addons recommendation is not showing.
- Dismissing works without JavaScript, is stored per user in `wpturbo_tg_promo_dismissed` (shared with our other plugins) and never comes back.
- When two of our plugins are active, the notice renders at most once per page.

## Risks / Notes
- WordPress.org guideline 11: notices must be dismissible and must not hijack the admin. Both are covered by the screen limits and the permanent dismissal.
- The first-seen time is stored in `wpturbo_tg_promo_first_seen`. On existing installs the 7-day clock starts at the update.

## Verification Checklist
- [x] PHP syntax check passed
- [x] No remaining references to the Black Friday assets
- [ ] Manual check on a test site: card button states, notice rules, dismiss
