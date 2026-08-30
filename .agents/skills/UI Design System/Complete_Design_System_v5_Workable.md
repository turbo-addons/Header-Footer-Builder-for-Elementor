# WordPress Admin UI Design System — Turbo Header Footer Builder

**Scope:** WordPress admin interfaces for *Header Footer Builder for Elementor* — the dashboard (`admin.php?page=tahefobu_templates`), its modals (create / conditions / feedback / video), and admin notices.
**Base:** Scoped from *Complete Design System v5* — every Mobile App, iOS/Android-native, Website-marketing, offline, auth, push-notification, analytics, security-UX and app-lifecycle section has been removed. What remains is the Web App layer that actually applies to an admin dashboard.

---

## 1. Layout

- **8px-based geometry.** Every spacing, sizing, and radius value resolves to a token — never a hand-typed pixel value.
- **Grouping & mapping.** Proximity implies relationship. Place a control next to what it affects.
- **Simplicity, not minimalism.** Strip the unnecessary so the core purpose is obvious; show the common path first, advanced options one level deeper.
- **Wayfinding.** Every screen answers: *Where am I? Where can I go? What's here? How do I leave?*
- **Admin content width:** the dashboard is fluid (full width of the admin content column — today `max-width: 98%`). Modals keep a comfortable max width of **560px** (video modal **800px**), never wider.

---

## 2. Grid & Breakpoints

Breakpoint controls the grid; **density** (Comfortable/Compact) is an independent axis on top of it.

| Breakpoint | Min Width | Container Max | Columns | Gutter | Margin |
|---|---|---|---|---|---|
| XS | 0px | Fluid | 4 | 16px | 16px |
| S | 600px | Fluid | 6 | 20px | 24px |
| M | 900px | Fluid | 8 | 24px | 32px |
| L | 1280px | 1200px | 12 | 24px | 48px |
| XL | 1920px | 1600px | 12 | 32px | 80px |

Column width = `(container − 2×margin − (n−1)×gutter) / n` — always fluid, never fixed px.

**Grid rules (Web App):**
- Test at every breakpoint — power users resize windows.
- Compact density unlocks at **M (900px)** and above only — never offer Compact at XS/S.
- **Migration note:** the plugin CSS currently uses `1100px` and `640px` breakpoints. Align them to **1280 / 900 / 600** for consistency. The dashboard main grid (`1fr 320px`) should collapse to a single column at **1280px**.

---

## 3. Typography

One primitive source, one semantic group — **WebApp** (the only scale the admin needs).

| Style | Size | Weight | Used for |
|---|---|---|---|
| Page Title | 24px | 700 | dashboard hero title |
| Section Heading | 16–17px | 700 | panel titles, modal titles |
| Body | 14–16px | 400 | paragraphs, table cells |
| Body Strong | 14–16px | 600 | template names, emphasized rows |
| Label | 13px | 500–600 | field labels |
| Caption | 11–12px | 400–500 | meta, badges, tags |

### Optical rules

- **Tracking is size-specific.** Large text gets slightly negative tracking; body stays near `0`; 11–12px text gets slightly positive tracking.
- **Leading tracks size inversely.** Tight on headings (1.1–1.2), looser on body (1.4–1.6).
- **Hierarchy from weight + size + leading.** Max two weights per screen.
- **System font stack** (already in use): `-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif`.

---

## 4. Colors

Three-tier architecture: **Primitive → Semantic → Component.** Components bind to semantic tokens, never raw hex.

### Plugin token map (`turbo-admin-dashboard.css`)

| Role | Token | Value |
|---|---|---|
| Brand / Primary | `--thfb-primary` | `#2e3195` |
| Primary dark | `--thfb-primary-dark` | `#1e2070` |
| Primary light | `--thfb-primary-light` | `#eef0ff` |
| Accent | `--thfb-accent` | `#ff8800` |
| Success | `--thfb-success` / `--thfb-success-bg` | `#1a9e5c` / `#edfaf3` |
| Warning | `--thfb-warning` / `--thfb-warning-bg` | `#e67e22` / `#fff8ee` |
| Danger | `--thfb-danger` / `--thfb-danger-bg` | `#e53e3e` / `#fff5f5` |
| Text / Muted / Border / BG | `--thfb-text` / `--thfb-muted` / `--thfb-border` / `--thfb-bg` | — |

- **Remove hand-typed hex from component CSS** (e.g. `#df04cd` in the hero gradient, `#ff8800` in promo) — route through tokens or add a new token.
- **Materials:** modal scrim uses `rgba(15,15,30,.55)` + `backdrop-filter: blur(3px)` — blocking modal → scrim (already correct).
- Light mode only for now; dark mode optional later via `prefers-color-scheme`.

---

## 5. Components

- **Variant sets over standalone components.** Every interactive component is a variant set (Size × Variant × State).
- **Buttons:** variants × states, incl. **Loading** (spinner replaces label, width holds).
- **Inputs:** shared state model — Interaction states × Value states.

### Plugin component map

| Component | Plugin class | Notes |
|---|---|---|
| Button (variants: primary, success, ghost, outline-white, white) | `.thfb-btn` | add disabled + loading states |
| Icon button (modal close, row actions) | `.thfb-modal-close`, `.thfb-action-btn` | needs `aria-label` |
| Panel / Card | `.thfb-panel` | header + body |
| Input Field | `.thfb-input` | states: default/focus/error/disabled |
| Select (multi, Select2) | `.thfb-select` | focus ring + z-index in modal |
| Checkbox / Toggle | `.thfb-checkbox-row`, `.thfb-toggle-switch` | |
| Data Table | `.thfb-template-table` | row hover, status badges |
| Badge / Tag | `.thfb-badge`, `.thfb-condition-tag` | |
| Modal / Dialog | `.thfb-modal` | overlay scrim + slide-in |
| Empty state | `.thfb-empty-state` | message + action |
| Feedback banner | `.thfb-btn-feedback` | dashed warning style |

- **One primary action per modal footer**; secondary is ghost. Never two Primary-styled buttons side by side.
- **No cross-file dependencies for core tokens.**

---

## 6. Responsive & Density

- **Breakpoint (§2) and Density are independent axes** — every interactive component ships Comfortable and Compact sizing. Compact is desktop-only (≥900px); Comfortable is the default.
- **Never mix densities** within one form, toolbar, or table.
- **Modal behavior:** `max-width: 560px` (video 800px), `max-height: 90vh`, scroll the body, full-width on ≤640px.

---

## 7. Accessibility

- **Contrast:** every semantic token pair passes WCAG (body ≥4.5:1, large text/UI components ≥3:1).
- **Focus:** 2px ring (`--thfb-primary`, 2px offset) on **every** interactive element via `:focus-visible` — non-negotiable. Currently only inputs have a focus style; buttons/links need it too.
- **Reduced motion:** every animation needs a `@media (prefers-reduced-motion: reduce)` fallback (opacity cross-fade). The modal slide-in currently has none.
- **Touch targets:** minimum **40px** hit area (44px ideal) on buttons.
- **Keyboard:** full Tab order, Enter/Space activates, Esc closes modals (already implemented).

---

## 8. Motion

- CSS transitions/animations ≤ **200ms**, `ease` (buttons) and ~**200ms** slide/fade for modals.
- Motion communicates cause and effect — every state change (press, load, error, success) gets a consistent response.
- **Always provide `prefers-reduced-motion` fallback** (§7).
- No spring-physics/gesture systems needed — those were Mobile App rules and are out of scope for the admin.

---

## 9. UX Psychology

Eight principles — every decision should trace back to one:

1. **Purpose** — decide what *not* to build.
2. **Agency** — keep people in control; easy undo; reserve confirmation dialogs for genuinely destructive, irreversible actions.
3. **Responsibility** — ask for data only when needed, at the right moment.
4. **Familiarity** — build on existing mental models; consistency means predictability.
5. **Flexibility** — design for context and range of ability (§6).
6. **Simplicity** — concise language, clear hierarchy, common path first (§1).
7. **Craft** — nothing is random; every spacing/timing value is a deliberate, defensible choice.
8. **Delight** — the *result* of the other seven, not confetti tacked on top.

- **Feedback fires on the actual causal event**, and only where it earns its place — over-feedback trains people to ignore it.
- **Destructive actions** (e.g. Delete template) are red and confirmed — never the default/rightmost action.

---

## 10. CTA & Conversion (admin context)

Applies to the plugin's upsell/recommendation surfaces (Turbo Addons banner, promo panel, review CTA).

### CTA hierarchy
- **One primary action per view/modal**; every additional CTA at the same visual weight dilutes the first.
- Primary uses `--thfb-primary` (or `--thfb-accent` for promo); secondary steps down through Outline → Ghost — never two Primary buttons side by side.

### Social proof
- Place proof (ratings, counts) adjacent to the decision point.
- Specific numbers beat vague claims ("90+ widgets, 200+ templates" is already good).

### Urgency & scarcity — used honestly
- Real constraints only. Fabricated countdowns erode trust.
- Urgency badges use Warning/Danger tokens, never brand color.

### Friction audit
- Every form field costs conversion — justify each one.
- Inline validation on blur, not on submit.

---

## Worked example — primary CTA button (admin)

A primary button specified once:

| Layer | Web App (admin) |
|---|---|
| Layout | Inline within panel/modal footer |
| Typography | Body Strong, 600 / 14–16px |
| Colors | `--thfb-primary` fill (promo: `--thfb-accent`) |
| Component | Primary variant |
| Responsive | Comfortable always; Compact optional ≥900px |
| Accessibility | 4.5:1 contrast + `:focus-visible` ring |
| Motion | ≤200ms ease, reduced-motion fallback |
| Psychology | One primary CTA per view |

---

## 11. Navigation (admin)

- WordPress provides the admin sidebar + top toolbar — the plugin **never** reinvents global navigation; it renders inside the content area.
- In-page navigation: dashboard panels, table rows, and modals. Deep sections use secondary nav (tabs) scoped to the active panel.
- **Modal exit is unambiguous:** every modal has `Close`/`Cancel` + Esc.

---

## 12. Screen Architecture (admin)

Five regions, present or explicitly omitted:

| Region | Purpose | Admin |
|---|---|---|
| **Header** | Title + primary screen action | Panel header / modal header |
| **Content** | The actual task | Scrollable, grid-based |
| **Primary Action** | The one thing this screen wants done | Inline or modal footer |
| **Secondary/Contextual** | Filters, tabs, sort | Panel controls / sidebar |
| **System Layer** | Toasts, dialogs | Modal overlay |

- A screen spec is not "done" until it states its **Loading / Empty / Error** variant (§13).
- Classify every screen: **List** (template table), **Detail**, **Form** (create/conditions), **Dashboard**, or **Modal/Flow-step**.

---

## 13. Loading / Empty / Error States

Every data-bound view ships **four** states, not one:

| State | Trigger | Rule |
|---|---|---|
| **Loading** | Initial fetch, no data yet | Skeleton that mirrors the layout (not a centered spinner) |
| **Empty** | Zero results | State *why* + one action (e.g. "Create your first template") — `.thfb-empty-state` already exists |
| **Error** | Fetch/action failed | Plain language + **Retry** as primary action; never show raw codes |
| **Partial/Stale** | Refreshing existing data | Subtle "Updating…" indicator, never block the UI |

- **Error message pattern:** `[What happened] + [why] + [what to do next]` — never just "Something went wrong."

---

## 14. Keyboard & Input

- Full keyboard navigation: Tab/Shift+Tab through all interactive elements in visual order, Enter/Space activates, **Esc closes modals** (already implemented).
- Correct `autocomplete` attributes on inputs so browser/OS password managers and autofill work.
- Form submission: Enter submits within a form; inline validation on blur.

---

## 15. Screen Reader (web)

- Every interactive element has an accessible name — icon-only buttons need `aria-label`.
- Decorative images/icons: `aria-hidden="true"`.
- Form fields announce label + state together.
- State changes announce via a **live region** (WordPress: `wp.a11y.speak()`).
- Modals: `role="dialog"`, `aria-modal="true"`, labelled by the heading.
- Reading order matches visual order.

---

## 16. Design Token → CSS

Single source of truth for web: **CSS custom properties in `:root`** (`--thfb-*` in `turbo-admin-dashboard.css`).

- Add missing tokens instead of hardcoding hex/px in component CSS.
- Breakpoints are hard values in `@media` queries (custom properties can't drive media queries directly).
- Never hand-maintain parallel token files.

---

## 17. Testing & Performance

- **Visual regression:** snapshot each component variant set (Web: Storybook/Chromatic or equivalent).
- **Accessibility:** axe-core in CI on every UI-touching change.
- **Performance budgets (Web App):** Time-to-interactive ≤3s; INP ≤200ms; 60fps on transform/opacity; virtualize tables beyond ~50 rows.

---

## 18. Localization & RTL

- **All strings via WordPress i18n** (`esc_html_e`, `__`) — already followed; zero hardcoded UI strings.
- **Never bake text into images.**
- **RTL:** use CSS logical properties (`margin-inline-start`, `text-align: start`), never hardcoded `left`/`right`.
- **Directional icons flip** in RTL (arrows, chevrons); object icons (play, checkmark, logo) never flip.
- **Bengali/Devanagari scripts:** own font fallback, more generous line-height than Latin tokens, and 30–35% width headroom in buttons/labels.

---

## 19. Admin AJAX / Data Contract

### Response envelope

Every admin AJAX response uses `wp_send_json_success()` / `wp_send_json_error()`:

```json
{ "success": true,  "data": { } }
{ "success": false, "data": { "message": "Human-readable reason" } }
```

- The client shows the human `message` — never surface raw codes or stack traces.
- **All admin AJAX actions require a nonce + capability check** (see the `elementor-widget-security` skill).

### Status → UI-state mapping

| Result | UI state |
|---|---|
| success | Render data / success message |
| validation error | Inline field error, not a global error |
| forbidden | Blocked state with explanation |
| server error | Error state + Retry |

---

## Governance

- Version this file semantically (major.minor.patch) with a changelog — this edition is scoped to **WordPress admin (Web App)**; Mobile App / iOS / Android / push / offline / auth / analytics / lifecycle sections were removed.
- Run the health audit quarterly (Token Architecture, Accessibility, Consistency, Coverage) — treat a declining score as build-breaking.
- The accessibility checklist (§7 + §15) is merge-blocking for any new component or screen.
- Any new screen must document its Loading/Empty/Error states (§13) before sign-off.
- Any new AJAX endpoint must document its response shape + nonce/capability checks (§19).
