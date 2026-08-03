# Changelog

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
  