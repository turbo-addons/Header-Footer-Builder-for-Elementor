# Spec: Promote Turbo Guard (free) on the HFBE dashboard

## Problem
The Turbo H&F Builder dashboard already cross-sells Turbo Addons (Website
Templates promo card). We want to also advertise our free **Turbo Guard –
Security & Malware Scanner** plugin to dashboard users.

## Goals
- Show a "Turbo Guard" advertisement card on the plugin's dashboard page
  (`Turbo H&F Builder` → dashboard).
- The CTA links to the plugin's WordPress.org page
  (`https://wordpress.org/plugins/turbo-guard/`) so users can review and install
  the free plugin from there.
- Keep it visually consistent with the existing promo card and localizable.

## Non-goals
- No site-wide admin notice (only the plugin's own dashboard).
- No state-aware install/activate flow (the WP.org page handles install).
- No changes to Turbo Guard itself.

## Scope
- `header-footer-template/header-footer-menu/header-footer-menu.php`
  (the promo card markup in the dashboard sidebar).
- `assets/css/turbo-admin-dashboard.css` (a `.thfb-promo-guard` style variant).

## Acceptance Criteria
- [x] The dashboard sidebar shows a Turbo Guard promo card below the existing
      Templates promo.
- [x] The button links to `https://wordpress.org/plugins/turbo-guard/` and opens
      in a new tab (`rel="noopener noreferrer"`).
- [x] All user-facing strings are translatable and output is escaped.

## Risks / Notes
- Card is non-dismissible, matching the existing Templates promo card.
- The WP.org plugin page is the single source of truth for install, so the ad
  contains no local install/activate logic to maintain.

## Implementation Plan
1. Render the promo card in the right sidebar after the Templates promo, linking
   to the WordPress.org plugin page.
2. Add `.thfb-promo-guard` CSS variant (security-themed gradient).

## Verification Checklist
- [x] PHP syntax check passed (`php -l`) — PHP 8.2.29, no errors
- [x] No obvious regression on the dashboard
- [x] CHANGELOG updated

## Status: Complete
