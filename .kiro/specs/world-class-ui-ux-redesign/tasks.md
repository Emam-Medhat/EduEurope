# Implementation Plan: EduGate World-Class UI/UX Redesign

## Overview

This plan converts the design document into incremental coding tasks for a Laravel 13 + Tailwind CSS v4 + Alpine.js application. Tasks are grouped into five phases that build on each other:

1. **Foundation** — Design tokens, CSS architecture, layout shells
2. **Core Components** — Blade component library
3. **Page Redesigns** — All public and authenticated pages
4. **Advanced Features** — Compare, Dashboard, Search
5. **Cross-cutting Concerns** — Accessibility, Performance, i18n, Dark Mode

Each task references specific files from `design.md` and specific requirements clauses. The implementation is purely frontend (Blade + CSS + JS) — no database migrations required.

---

## Tasks

---

### Phase 1 — Foundation: Design System & Layout

- [ ] 1. Extend Tailwind CSS v4 design tokens in `resources/css/app.css`
  - [ ] 1.1 Update `@theme` block with complete color palette
    - Add all missing semantic colors: `--color-info: #3B82F6`, `--color-dark: #0F172A`, `--color-dark-mid: #1E293B`, `--color-border: #E2E8F0`, `--color-primary-hover: #C2410C`, `--color-primary-light: #FFF7ED`
    - Ensure all existing `--color-primary-*`, `--color-secondary-*`, `--color-surface`, `--color-success-*`, `--color-warning-*`, `--color-danger-*` are present and correct
    - _Requirements: 1.1, 1.8_

  - [ ] 1.2 Add complete typography and spacing tokens to `@theme` in `resources/css/app.css`
    - Verify `--font-sans`, `--font-arabic`, `--font-display` are defined
    - Add `--text-display: 6rem` (96px) and `--text-hero: 4.5rem` (72px) tokens
    - Confirm all spacing tokens align with 4px base scale
    - _Requirements: 1.2, 1.3_

  - [ ] 1.3 Define complete border-radius and shadow token set in `@theme`
    - Confirm `--radius-sm` through `--radius-3xl` and `--radius-full`
    - Confirm `--shadow-sm` through `--shadow-2xl`, `--shadow-brand`, `--shadow-brand-lg`
    - _Requirements: 1.4, 1.5_

  - [ ] 1.4 Add all animation keyframes and CSS custom animation classes to `resources/css/app.css`
    - Add or confirm keyframes: `fadeInUp`, `fadeIn`, `slideInRight`, `slideInLeft`, `scaleIn`, `pageEnter`, `bookmarkPop`, `gradientFlow`, `shimmer`
    - Add `--animate-*` tokens in `@theme` for each keyframe
    - Add `.stagger-1` through `.stagger-8` utility classes with `animation-delay`
    - _Requirements: 18.1, 18.4_

  - [ ]* 1.5 Write unit tests for CSS token presence
    - Verify all `--color-*`, `--font-*`, `--shadow-*`, `--radius-*` tokens are in `app.css`
    - _Requirements: 1.8_

- [ ] 2. Update `tailwind.config.js` with animation extensions
  - [ ] 2.1 Extend `theme.extend.animation` with all named animations
    - Add: `fade-in-up`, `fade-in`, `slide-in-right`, `slide-in-left`, `scale-in`, `gradient-flow`, `page-enter`, `shimmer`
    - Add matching `keyframes` entries for each animation
    - _Requirements: 18.1_

  - [ ] 2.2 Verify `content` array covers all view paths recursively
    - Ensure `./resources/views/**/*.blade.php` and `./resources/js/**/*.js` are scanned
    - _Requirements: 20.5_

- [ ] 3. Update `resources/js/app.js` — Alpine stores and utilities
  - [ ] 3.1 Confirm and extend Alpine `toast` store
    - Ensure `show(message, type, duration)`, `dismiss(id)` methods exist
    - Add `warning` and `info` types to the store
    - _Requirements: 18.10, 20.7_

  - [ ] 3.2 Confirm and extend Alpine `compare` store
    - Verify `add(item, type)`, `remove(id)`, `clear()`, `has(id)`, `persist()` all work correctly
    - Ensure localStorage keys `edugate_compare` and `edugate_compare_type` are used
    - _Requirements: 11.1_

  - [ ] 3.3 Add `countUp` Alpine data component
    - Uses `IntersectionObserver` with threshold 0.4, fires once only
    - Accepts `target` (number) and optional `duration` (ms) props
    - Eased cubic animation via `requestAnimationFrame`
    - _Requirements: 3.3, 18.9_

  - [ ] 3.4 Add `revealOnScroll` Alpine data component
    - Sets `shown: true` once element intersects viewport (threshold 0.15)
    - Disconnects observer after first trigger
    - _Requirements: 18.2_

  - [ ] 3.5 Create `resources/js/utils/toast.js` — standalone toast utility
    - Exports `window.toast = { success, error, info, warning }` helpers
    - Each helper delegates to `Alpine.store('toast').show(...)`
    - Auto-removes after 4 seconds
    - _Requirements: 18.10_

  - [ ] 3.6 Create `resources/js/utils/countup.js` — standalone CountUp utility
    - `animateCount(el, target, duration)` function using `requestAnimationFrame`
    - Wraps IntersectionObserver for viewport-triggered start
    - _Requirements: 3.3, 18.9_

- [ ] 4. Redesign `resources/views/layouts/app.blade.php` — main layout shell
  - [ ] 4.1 Update `<html>` and `<head>` with full SEO and font meta
    - Ensure `lang`, `dir` attributes are correct
    - Add `preconnect` for Google Fonts, load Inter + Cairo with `font-display: swap`
    - Add inline `<script>` before `</head>` to apply saved dark mode theme from `localStorage` to prevent FOUC
    - Add `@stack('head')` and `@stack('scripts')` stacks
    - _Requirements: 20.4, 21.1, 21.3_

  - [ ] 4.2 Redesign the Navbar in `app.blade.php`
    - Desktop layout: Logo | Nav Links | Actions (dark mode, lang, notif, avatar/auth buttons)
    - Implement scroll detection (`isScrolled` at 80px) with `bg-white/90 backdrop-blur-xl shadow-lg` transition
    - Highlight active nav link via `request()->routeIs(...)` with `nav-link-active` class
    - Notification bell with unread count badge, polling-ready architecture, visible only when authenticated
    - Profile dropdown with name, email, links to dashboard/profile/pricing, logout form
    - Guest state: Login + "Start free" buttons
    - Dark mode toggle button (sun/moon icons) — saves to `localStorage` key `edugate_theme`
    - Language switcher link `route('lang.switch', ...)`
    - Skip-to-content link as first DOM element (`<a href="#main-content" class="skip-link">`)
    - `z-50` sticky, always visible
    - _Requirements: 2.1, 2.3, 2.4, 2.5, 2.9, 19.5, 21.2_

  - [ ] 4.3 Implement mobile drawer in `app.blade.php`
    - Slides from `start` (LTR: left, RTL: right) using `x-transition`
    - Backdrop click and Escape key both close drawer
    - All nav links + Pricing + About + auth CTA buttons
    - `role="dialog" aria-modal="true"` on drawer container
    - _Requirements: 2.2, 17.2, 19.6_

  - [ ] 4.4 Redesign the Footer in `app.blade.php`
    - 4-column grid: Brand+social | Platform links | Company links | Newsletter+lang switcher
    - Newsletter form with inline submission (toast on success), no page reload
    - Language toggle buttons (EN/ع) with active state
    - Copyright row with EduGate branding
    - _Requirements: 2.8_

  - [ ] 4.5 Create `resources/views/layouts/auth.blade.php` — auth split-screen layout
    - `min-h-screen grid lg:grid-cols-2` layout
    - Left panel: form area with logo, centered content
    - Right panel (hidden on mobile): full-height image with gradient overlay + student testimonial quote
    - RTL: columns reverse naturally via `dir="rtl"` on `<html>`
    - _Requirements: 14.3_

- [ ] 5. Checkpoint — Foundation complete
  - Ensure `npm run build` compiles without errors
  - Verify design tokens are available in browser DevTools
  - Ask the user if questions arise.

---

### Phase 2 — Core Component Library

- [ ] 6. Create and update primary Blade UI components
  - [ ] 6.1 Create/update `resources/views/components/btn-primary.blade.php`
    - Props: `$href` (optional, renders `<a>` vs `<button>`), `$size` (sm/md/lg), `$icon`, `$loading` (bool), `$disabled`
    - Classes: `btn-primary` from `app.css`, size variants adjust `px-*`, `py-*`, `text-*`
    - Loading state: spinner icon + `disabled` attribute
    - `active:scale-95 transition-all` always applied
    - `min-height: 44px` for touch targets
    - _Requirements: 1.6, 17.7, 18.5_

  - [ ] 6.2 Create/update `resources/views/components/btn-secondary.blade.php` and `btn-ghost.blade.php`
    - Mirror structure of `btn-primary` with `btn-secondary` / `btn-ghost` CSS classes
    - Same props interface: `$href`, `$size`, `$icon`, `$loading`, `$disabled`
    - _Requirements: 1.6, 17.7_

  - [ ] 6.3 Create/update `resources/views/components/badge.blade.php`
    - Props: `$color` (primary/success/warning/danger/neutral/info), `$size`
    - Maps to `.badge-*` utility classes
    - _Requirements: 1.6_

  - [ ] 6.4 Create/update `resources/views/components/card.blade.php`
    - Props: `$interactive` (bool, adds hover lift), `$padding`
    - Renders `.card` or `.card-interactive` from `app.css`
    - `$slot` for content
    - _Requirements: 1.6_

  - [ ] 6.5 Create/update `resources/views/components/input.blade.php`
    - Props: `$name`, `$label`, `$type`, `$placeholder`, `$required`, `$error`, `$hint`
    - Renders `<label for="...">` linked via matching `id` attribute
    - Inline error message slot (red text + error icon) when `$error` is set
    - Applies `.input-field` class; focus ring via `focus:ring-2 focus:ring-primary-500/20`
    - `min-height: 44px` on input
    - _Requirements: 1.6, 19.2, 19.4_

  - [ ] 6.6 Create/update `resources/views/components/select.blade.php`
    - Props: `$name`, `$label`, `$options` (array), `$selected`, `$error`
    - Linked `<label>` via `for`/`id`
    - Applies `.input-field` styling
    - _Requirements: 1.6, 19.2_

  - [ ] 6.7 Create/update `resources/views/components/modal.blade.php`
    - Props: `$id`, `$title`, `$size` (sm/md/lg)
    - `role="dialog" aria-modal="true" aria-labelledby="{{ $id }}-title"` on dialog container
    - Focus trap: Tab stays inside while open (Alpine.js `x-trap` from `@alpinejs/focus`)
    - Escape key closes; backdrop click closes
    - `x-transition` scale-in animation
    - _Requirements: 1.6, 19.6, 19.7_

  - [ ] 6.8 Create/update `resources/views/components/dropdown.blade.php`
    - Props: `$id`, `$trigger` (slot), `$align` (start/end)
    - `@click.away` to close; Escape key closes
    - Logical `end-0` / `start-0` for RTL compatibility
    - `x-transition` fade animation
    - _Requirements: 1.6, 19.6_

  - [ ] 6.9 Create/update `resources/views/components/tooltip.blade.php`
    - Props: `$text`, `$position` (top/bottom/start/end)
    - Pure CSS tooltip or lightweight Alpine hover toggle
    - `role="tooltip"` and `aria-describedby` linking
    - _Requirements: 1.6_

  - [ ] 6.10 Create/update `resources/views/components/alert.blade.php`
    - Props: `$type` (success/error/warning/info), `$dismissible`
    - Icons from Lucide per type
    - Dismissible: Alpine `x-show` + close button with `aria-label`
    - _Requirements: 1.6_

  - [ ] 6.11 Create/update `resources/views/components/avatar.blade.php`
    - Props: `$src`, `$name`, `$size` (xs/sm/md/lg)
    - Fallback: initials from `$name` on colored background if `$src` is empty
    - `<img>` with `alt="{{ $name }}"` when image provided
    - _Requirements: 1.6, 19.1_

  - [ ] 6.12 Create/update `resources/views/components/skeleton.blade.php`
    - Props: `$type` (scholarship-card/university-card/country-card/text/table-row), `$count`
    - Each type renders the exact shape of its real component using `animate-pulse bg-secondary-200`
    - `$count` loops via `@for`
    - _Requirements: 1.6, 18.7, 20.2_

  - [ ] 6.13 Create/update `resources/views/components/breadcrumb.blade.php`
    - Props: `$items` (array of `['label' => '', 'url' => '']`)
    - `<nav aria-label="Breadcrumb">` + `<ol>` with `<li>` items
    - Last item: `aria-current="page"` without a link
    - Includes `<script type="application/ld+json">` BreadcrumbList schema
    - Logical `start`/`end` separators for RTL compatibility
    - _Requirements: 2.7, 19.9_

  - [ ] 6.14 Create/update `resources/views/components/toast.blade.php`
    - Alpine.js binding to `$store.toast.items`
    - Fixed position `bottom-4 end-4 z-[200]` toast stack
    - Each toast: colored icon, message, dismiss button with `aria-label`
    - `x-transition` slide-in-right / slide-out-right animation
    - _Requirements: 1.7, 18.10_

- [ ] 7. Create entity card components
  - [ ] 7.1 Create/update `resources/views/components/scholarship-card.blade.php`
    - Props: `$scholarship`, `$showSave` (bool), `$compact` (bool for dashboard/related usage)
    - Displays: funding badge, title, provider/university name, coverage chips, deadline with countdown badge if ≤30 days, "Expired" badge if past deadline
    - Save/bookmark button with `x-data` optimistic toggle — POST to `route('dashboard.scholarships.toggle-save', id)`, rollback on failure, `aria-label` updates on state change
    - Bookmark animation: `scale-in` via CSS class on toggle
    - Hover: `card-interactive` lift + shadow
    - `<article>` wrapper with descriptive `aria-label`
    - _Requirements: 3.6, 4.4, 4.10, 18.3, 18.8, 19.1_

  - [ ] 7.2 Create/update `resources/views/components/university-card.blade.php`
    - Props: `$university`, `$showCompare` (bool), `$compact`
    - Cover image with `loading="lazy" decoding="async"` + grayscale→color hover via `group-hover:grayscale-0`
    - Floating logo badge with white bg and shadow
    - QS ranking orange badge (bottom-left of cover)
    - Compare checkbox: toggles `Alpine.store('compare').add/remove(...)` with visual feedback
    - `<article>` wrapper
    - _Requirements: 6.2, 18.3_

  - [ ] 7.3 Create/update `resources/views/components/country-card.blade.php`
    - Props: `$country`, `$size` (default/large)
    - Full-height image with `loading="lazy"` + gradient overlay
    - Hover reveals description + arrow button (opacity transition)
    - Shows country name, university count, scholarship count
    - `<article>` with `aria-label`
    - _Requirements: 8.1, 18.3_

  - [ ] 7.4 Create/update `resources/views/components/compare-bar.blade.php`
    - Alpine.js `$store.compare` reactive floating bar
    - `fixed bottom-0 inset-x-0 z-40` — visible when `items.length >= 1`
    - Shows thumbnail chips for each item + remove button
    - "Compare Now" button (links to `/compare`) enabled when `items.length >= 2`
    - `x-transition` slide-up animation
    - _Requirements: 6.4_

  - [ ] 7.5 Create `resources/views/components/pricing-card.blade.php`
    - Props: `$plan`, `$annual` (bool), `$recommended` (bool), `$currentPlan` (bool)
    - Displays: plan name, price (monthly/annual with savings%), feature list with ✓/✗ icons, CTA button
    - Recommended plan: larger card, orange ring, floating "Most Popular" badge
    - Current plan: replaces CTA with "Your Current Plan" text
    - _Requirements: 15.1, 15.2, 15.7_

- [ ] 8. Update component documentation
  - [ ] 8.1 Update `resources/views/components/README.md`
    - Document all 20+ components with: description, props table, usage example, accessibility notes
    - _Requirements: 1.10_

- [ ] 9. Checkpoint — Component library complete
  - Ensure all `x-*` components render without PHP errors
  - Verify skip-link, focus rings, and aria attributes in browser DevTools
  - Ask the user if questions arise.

---

### Phase 3 — Page Redesigns

- [ ] 10. Redesign `resources/views/index.blade.php` — Landing Page
  - [ ] 10.1 Implement Hero section
    - Full-width `#FBFBFC` background with dot-grid pattern (`background-image: radial-gradient(...)`) and orange gradient blob
    - Animated badge with pulsing dot: "منصة رقم 1 للمنح في الوطن العربي"
    - `<h1>` at `text-5xl lg:text-8xl` with gradient text span using `animate-gradient-flow`
    - Hero search bar: text field + country select + field select + submit button, all inside glassmorphism container
    - Instant search: Alpine `x-data` with `input.debounce.300ms` calling `/api/v1/search?q=...&limit=5`, displaying grouped dropdown
    - _Requirements: 3.1, 3.2_

  - [ ] 10.2 Implement Stats section with CountUp animation
    - 4-column grid of stat cards (scholarships, universities, countries, users)
    - Each card uses `x-data="countUp({{ $stat['value'] }})"` Alpine component with `x-init`
    - Cards use `card-interactive` hover lift; icon switches to orange on hover
    - `<section>` with `aria-label`
    - _Requirements: 3.3, 18.9_

  - [ ] 10.3 Implement "Featured Scholarships" section
    - Dark `slate-900` rounded pill section: `rounded-[4rem] mx-4 lg:mx-6`
    - Orange glow blobs via absolute positioned blur divs
    - 3-column grid of scholarship cards (dark variant with glass bg)
    - "View All" button linking to `/scholarships`
    - Staggered `animate-fade-in-up` on each card via `x-data="revealOnScroll"`
    - _Requirements: 3.5, 18.2_

  - [ ] 10.4 Implement "Top Universities" section
    - 4-column grid using `<x-university-card>` component
    - Controller must pass `$latestUniversities` — verify `HomeController.php` provides it
    - _Requirements: 3.7_

  - [ ] 10.5 Implement "Explore by Country" section
    - 3-column grid of tall (h-[450px]) `<x-country-card size="large">` components
    - Hover: reveal description + arrow button with `translate-y` transition
    - _Requirements: 3.8_

  - [ ] 10.6 Implement "How It Works" section (3 numbered steps)
    - Step cards with large step number, icon, title, description
    - Background fill color changes on hover (`hover:bg-white hover:border-orange-200`)
    - _Requirements: 3.12_

  - [ ] 10.7 Implement "Why Choose Us" bento grid + copy section
    - 2-column layout: left = 2×2 bento grid of feature cards; right = headline + social proof avatars
    - 4 feature cards: Verified Data, Advanced Filtering, Global Network, Completely Free
    - Social proof: 5 avatar images + "+2000" count pill
    - _Requirements: 3.10_

  - [ ] 10.8 Implement "Trusted By" logos bar
    - Grayscale logos that transition to color on hover (`grayscale hover:grayscale-0 transition-all`)
    - Logos: EU, UNESCO, EIT, DAAD
    - _Requirements: 3.4_

  - [ ] 10.9 Implement Testimonials section
    - 3-column grid of quote cards with student photo (`<img loading="lazy">`), name, country, scholarship name
    - Cards with subtle border + hover lift
    - _Requirements: 3.9_

  - [ ] 10.10 Implement CTA section
    - Orange gradient rounded pill (`rounded-[4rem]`) with large heading + two buttons
    - Inline glow shadow: `shadow-[0_40px_100px_-20px_rgba(234,88,12,0.4)]`
    - _Requirements: 3.10_

  - [ ] 10.11 Update `app/Http/Controllers/HomeController.php`
    - Ensure `index()` passes: `$stats` (array with icon/value/label), `$featuredScholarships` (6 items), `$latestUniversities` (8 items), `$featuredCountries` (3 items)
    - _Requirements: 3.5, 3.7, 3.8_

- [ ] 11. Redesign `resources/views/scholarships/index.blade.php`
  - [ ] 11.1 Implement two-column layout with sidebar filter panel
    - Desktop: `lg:grid-cols-[280px_1fr]` layout
    - Sidebar is `<aside aria-label="Filters">`
    - Filter fields: text search, country multi-select, degree, field of study, funding type, coverage checkboxes (tuition/living/airfare/health), deadline months, GPA min
    - "Apply Filters" + "Reset" buttons + dynamic result count
    - _Requirements: 4.1_

  - [ ] 11.2 Implement Alpine.js `filterStore` for scholarships
    - `Alpine.store('filterStore', { q, country_id, degree_id, funding_type, covers_*, deadline_months, gpa_max, sort, apply() })`
    - `apply()` fetches `/scholarships` with params, debounce 400ms, updates results container
    - Auto-applies on any filter change via `x-on:change`
    - Sort by: latest, nearest deadline, most viewed, most saved
    - _Requirements: 4.1, 4.2, 4.6_

  - [ ] 11.3 Implement grid/list view toggle with localStorage persistence
    - Toggle button group (grid icon / list icon)
    - Grid: `grid-cols-1 md:grid-cols-2 xl:grid-cols-3`; List: single-column horizontal cards
    - `localStorage.setItem('scholarships_view', 'grid|list')`
    - _Requirements: 4.5_

  - [ ] 11.4 Implement result count display + skeleton + empty state
    - Show "127 منحة متاحة" heading updating dynamically
    - Skeleton: `<x-skeleton type="scholarship-card" :count="6">` during loading
    - Empty state: illustration + message + "Reset filters" and "Search suggestions" buttons
    - _Requirements: 4.3, 4.7, 4.8_

  - [ ] 11.5 Implement mobile Bottom Sheet filter panel
    - `fixed inset-x-0 bottom-0 z-50 bg-white rounded-t-3xl p-6 shadow-2xl`
    - `x-transition:enter="translate-y-full"`, `x-transition:enter-end="translate-y-0"`
    - Sticky "Filter" FAB button at bottom of viewport on mobile
    - _Requirements: 17.3_

  - [ ] 11.6 Implement Pagination component
    - Standard Blade pagination with custom styling matching design system
    - 20 items per page default
    - _Requirements: 4.9, 20.3_

- [ ] 12. Redesign `resources/views/scholarships/show.blade.php`
  - [ ] 12.1 Implement Hero section for scholarship detail
    - Cover image/gradient, scholarship name `<h1>`, provider, country, funding type badge, "Apply Now" + "Save" buttons
    - Expired warning banner: `bg-red-50 border-red-500` shown when deadline ≤ 7 days or past
    - _Requirements: 5.1, 5.8_

  - [ ] 12.2 Implement desktop sticky sidebar
    - `sticky top-24` sidebar: "Apply Now" CTA, deadline with Alpine countdown timer, Progress Bar (days remaining / total days), Share button (copies URL via Clipboard API)
    - Countdown Alpine component: `x-data="countdownTimer('{{ $scholarship->application_deadline }}')`
    - _Requirements: 5.9_

  - [ ] 12.3 Implement "Quick Overview" info cards row
    - Horizontal cards: total value, duration, deadline, eligible nationalities, degree level
    - _Requirements: 5.2_

  - [ ] 12.4 Implement "Coverage" chips and "Requirements" section
    - Coverage: colored chips with ✓/✗ for tuition, living, airfare, health insurance, books
    - Requirements: GPA, IELTS/TOEFL/Duolingo scores, gender, age, recommendation letters, interview
    - _Requirements: 5.3, 5.4_

  - [ ] 12.5 Implement scholarship description, host university, and related scholarships
    - Description: `prose-edugate` class for formatted text
    - Host university: compact university info card + link to university page
    - Related: 3-column grid of `<x-scholarship-card :compact="true">`
    - _Requirements: 5.5, 5.6, 5.7_

  - [ ] 12.6 Inject JSON-LD Schema.org structured data
    - `<script type="application/ld+json">` with `EducationalOccupationalProgram` type
    - Fields: `name`, `description`, `applicationDeadline`, `provider`
    - _Requirements: 5.10_

- [ ] 13. Redesign `resources/views/universities/index.blade.php`
  - [ ] 13.1 Implement filter panel + sort for universities
    - Filters: text search, country, type (public/private/technical), tuition range (range slider), QS ranking range, "Has scholarships" toggle
    - Sort: QS ranking, newest, most scholarships
    - Result count display
    - _Requirements: 6.1, 6.5_

  - [ ] 13.2 Implement grid/list view with compare checkbox integration
    - Each `<x-university-card :show-compare="true">` renders compare checkbox
    - Checkbox state synced with `Alpine.store('compare')`
    - View toggle saved to `localStorage('universities_view')`
    - _Requirements: 6.2, 6.3_

  - [ ] 13.3 Implement Compare floating bar visibility
    - `<x-compare-bar>` already in layout; verify it receives updates from `compareStore`
    - Bar appears on scroll and remains visible even when filter results change
    - _Requirements: 6.4_

  - [ ] 13.4 Implement Pagination for universities
    - 20 items per page; same styled pagination component
    - _Requirements: 6.6, 20.3_

- [ ] 14. Redesign `resources/views/universities/show.blade.php`
  - [ ] 14.1 Implement University Hero section
    - Full-width cover image with gradient overlay, floating logo, `<h1>` name, city+country, badges: QS rank/type/verified, website link
    - _Requirements: 7.1_

  - [ ] 14.2 Implement Quick Stats + Description + sticky sidebar
    - Quick stats: student count, acceptance rate, tuition range, founding year
    - Description text with `prose-edugate`
    - Sticky sidebar: contact info, Save button, Compare button, anchor links to sections
    - _Requirements: 7.2, 7.3, 7.8_

  - [ ] 14.3 Implement tab navigation (Overview / Programs / Scholarships / Rankings / Reviews)
    - Alpine.js `x-data="{ tab: 'overview' }"` tab switcher
    - Each tab panel: `x-show="tab === '...'"` with `x-transition`
    - Programs: sorted by degree level
    - Rankings: table from multiple sources (QS, THE)
    - Reviews: star rating + comment cards; empty state if no reviews
    - Scholarships tab: `<x-scholarship-card :compact="true">` grid + "View All" link
    - _Requirements: 7.4, 7.5, 7.6, 7.7_

  - [ ] 14.4 Implement Image Gallery with Lightbox
    - Grid of university images; clicking opens full-screen lightbox (Alpine.js only, no external lib)
    - Lightbox: prev/next navigation, Escape to close, `aria-modal="true"` on overlay
    - Error fallback: show placeholder/message if images fail to load
    - _Requirements: 7.9_

- [ ] 15. Redesign `resources/views/countries/index.blade.php`
  - [ ] 15.1 Implement featured countries section at top
    - "Most Requested" featured section with 3-4 large `<x-country-card size="large">` components
    - _Requirements: 8.4_

  - [ ] 15.2 Implement region filter tab bar + country grid
    - Horizontal tab bar: All | Europe | Asia | North America | Middle East | etc.
    - Filters country grid via Alpine.js without page reload
    - Country cards display name, region, university count, scholarship count, opportunity indicator
    - Zero-scholarship countries show with empty state indicator
    - _Requirements: 8.1, 8.2, 8.3_

- [ ] 16. Redesign `resources/views/countries/show.blade.php`
  - [ ] 16.1 Implement Country Hero + Study Stats section
    - Hero: cover image, flag, country name `<h1>`, region, short description
    - Study stats cards: avg tuition, living cost, university count, scholarships count
    - _Requirements: 9.1, 9.2_

  - [ ] 16.2 Implement Top Universities + Available Scholarships sections
    - Universities: compact `<x-university-card>` grid; empty state if none
    - Scholarships: compact `<x-scholarship-card>` grid; empty state if none
    - _Requirements: 9.3, 9.4_

  - [ ] 16.3 Implement "Study Guide" section + Arabic content support
    - Formatted prose section: education system, languages, visa requirements, living costs
    - When `app()->getLocale() === 'ar'`, use `name_ar`, `description_ar` fields
    - _Requirements: 9.5, 9.6_

  - [ ] 16.4 Inject BreadcrumbList JSON-LD schema
    - Home > Countries > {Country Name} breadcrumb
    - Both visual `<x-breadcrumb>` component and JSON-LD script tag
    - _Requirements: 2.7_

- [ ] 17. Redesign `resources/views/auth/login.blade.php` and `auth/register.blade.php`
  - [ ] 17.1 Implement Login page with split-screen layout
    - Extends `layouts.auth`
    - Left panel: EduGate logo, email field, password field with show/hide toggle (Alpine.js), "Remember me" checkbox, "Forgot password?" link, Login button, "No account? Register" link
    - Inline validation errors under each field
    - _Requirements: 14.1, 14.4_

  - [ ] 17.2 Implement Register page with split-screen layout
    - Extends `layouts.auth`
    - Fields: full name, email, password with strength indicator (4 segments: weak/medium/strong), confirm password, terms checkbox
    - Password strength: Alpine.js function `checkStrength(password)` → score 0-4, colored progress bar
    - Inline validation errors under each field
    - "Already have an account? Login" link
    - _Requirements: 14.2, 14.4, 14.6_

  - [ ] 17.3 Implement success redirect and Toast on login
    - On successful login, redirect to `/dashboard`
    - Flash a Toast: "أهلاً بعودتك {name}!" / "Welcome back, {name}!"
    - _Requirements: 14.5_

- [ ] 18. Redesign `resources/views/about.blade.php` and `resources/views/contact.blade.php`
  - [ ] 18.1 Redesign About page
    - Mission section with large headline
    - Founding story prose section
    - Key stats (same animated counters as homepage using `countUp`)
    - Team section (conditional on data existence)
    - _Requirements: 16.1_

  - [ ] 18.2 Redesign Contact page
    - Contact form: name, email, subject, message fields — all with linked labels
    - Contact info sidebar: email, social media links
    - On successful submission: toast + "Thank you" message + field reset
    - On error: retain field values + show error message
    - _Requirements: 16.2, 16.3, 16.4_

- [ ] 19. Redesign `resources/views/subscription/pricing.blade.php`
  - [ ] 19.1 Implement Pricing Cards with monthly/annual toggle
    - Alpine.js `pricingToggle` component: `{ annual: false, price(monthly, discount) }`
    - Toggle switch with "Save 20%" label for annual
    - 3 cards: Free | Pro (recommended, larger with orange ring) | Elite
    - Each card: name, price, features list with ✓/✗, CTA button
    - Unauthenticated: all cards show CTA linking to `/register`
    - Authenticated + current plan: show "Your Current Plan" badge on matching plan
    - _Requirements: 15.1, 15.2, 15.3, 15.7_

  - [ ] 19.2 Implement Comparison table and FAQ accordion
    - Full-width comparison table below cards
    - FAQ: Alpine.js accordion (`x-data="{ open: null }"`) with `x-show` + `x-transition`
    - _Requirements: 15.4, 15.5_

- [ ] 20. Checkpoint — All page redesigns complete
  - Browse each page and verify layout, components, and data rendering
  - Ask the user if questions arise.

---

### Phase 4 — Advanced Features

- [ ] 21. Redesign `resources/views/search.blade.php` — Advanced Search Page
  - [ ] 21.1 Implement centered Spotlight Search bar
    - Large centered input auto-focused on page load (`x-init="$nextTick(() => $refs.searchInput.focus())"`)
    - Tabs below: Scholarships | Universities | Countries
    - Instant results via Alpine.js + debounce 300ms calling `/api/v1/search`
    - Recent searches from `localStorage('edugate_recent_searches')` shown when input is empty
    - Elapsed time display: "Found 47 results in 0.23s"
    - _Requirements: 10.1, 10.2, 10.3, 10.6_

  - [ ] 21.2 Implement advanced filter panel for search page
    - Filters work per active tab (scholarship filters vs university filters)
    - Filters apply without needing a search term (browsing mode)
    - Empty state: alternative suggestions + "no results" message
    - _Requirements: 10.4, 10.5_

- [ ] 22. Redesign `resources/views/compare.blade.php` — Compare Tool
  - [ ] 22.1 Implement compare table layout
    - Reads `Alpine.store('compare').items` + fetches full data from `/compare/data?ids=1,2,3`
    - `overflow-x-auto` table: `<thead>` with item header cards (image + name + remove button)
    - University rows: QS rank, type, location, tuition range, acceptance rate, student count, available scholarships
    - Scholarship rows: funding type, total value, coverage chips, deadline, GPA req, language req
    - Best value highlighted `bg-success-50 text-success-700`; worst value `bg-danger-50 text-danger-700`
    - _Requirements: 11.1, 11.2, 11.3, 11.4, 11.5_

  - [ ] 22.2 Implement empty state and action buttons
    - Empty state: illustration + "Add items to compare" message + inline search to find items
    - "Export PDF" button (uses `window.print()` with print CSS) — always visible
    - "Share Link" button (copies URL with `?ids=...` to clipboard) — always visible
    - _Requirements: 11.6, 11.7_

  - [ ] 22.3 Implement mobile horizontal scroll for compare table
    - `overflow-x-auto` container with `min-w-[640px]` inner table
    - Swipe gesture hint on mobile
    - _Requirements: 17.5_

- [ ] 23. Redesign `resources/views/dashboard/index.blade.php` — Student Dashboard
  - [ ] 23.1 Implement dashboard two-column layout with sidebar nav
    - Desktop: `lg:grid-cols-[240px_1fr]`
    - Sidebar: nav links (Overview, Applications, Saved, Deadlines, Profile)
    - Mobile: single column with collapsible sidebar (accordion)
    - _Requirements: 12.1, 17.6_

  - [ ] 23.2 Implement Welcome section + Quick Stats cards
    - Personalized greeting: "أهلاً {name}" with avatar
    - "Complete your profile" banner if completion < 80%
    - 4 Quick Stats cards: saved scholarships, applications, upcoming deadlines (30 days), unread notifications
    - _Requirements: 12.1, 12.2_

  - [ ] 23.3 Implement Upcoming Deadlines timeline
    - Sorted by date, color-coded: `< 7 days` → red, `7-30 days` → amber, `> 30 days` → green
    - Empty state message when no upcoming deadlines
    - _Requirements: 12.3_

  - [ ] 23.4 Implement Applications Kanban board
    - 4 columns: New | Under Review | Accepted | Rejected
    - Each column: scrollable card stack
    - Drag-to-reorder optional; status change via dropdown on each card
    - Mobile: horizontal scroll between columns
    - On status update: optimistic UI update → PATCH `/dashboard/applications/{id}` → rollback + error toast on failure
    - _Requirements: 12.4, 12.8_

  - [ ] 23.5 Implement Saved Scholarships, Notifications, Recommendations sections
    - Saved: 4-6 compact `<x-scholarship-card :compact="true">` + "View All" link
    - Notifications: last 5 with "Mark all read" form button
    - Recommendations: 3-4 scholarship cards based on user profile (nationality, field, degree)
    - All sections use deferred Alpine.js `x-init` loading after main content renders
    - _Requirements: 12.5, 12.6, 12.7, 20.8_

  - [ ] 23.6 Implement Profile Completion Progress Bar
    - Fields checked: name, nationality, bio, gpa, ielts_score, preferred_countries
    - `percent = filled_count / total_count * 100`
    - Visual progress bar + checklist of remaining items
    - _Requirements: 12.9_

- [ ] 24. Redesign `resources/views/dashboard/profile.blade.php` and `resources/views/profile.blade.php`
  - [ ] 24.1 Implement Personal Information section
    - Avatar upload with preview (file input + Alpine.js `URL.createObjectURL`)
    - Fields: full name, email (read-only), nationality, current country, date of birth, short bio textarea
    - _Requirements: 13.1_

  - [ ] 24.2 Implement Academic Qualifications + Language Skills sections
    - Academic: last degree, GPA input (0.0–4.0 / 0–100 toggle), major, preferred fields (multi-select), target degree level
    - Language: English level dropdown, IELTS/TOEFL/Duolingo score inputs with expiry date
    - _Requirements: 13.2, 13.3_

  - [ ] 24.3 Implement Study Preferences + Save with progress update
    - Preferred countries (multi-select with flag icons), budget range slider, funding preferences
    - On save: POST to `route('dashboard.profile.update')` → success toast + profile completion % recalculates
    - Toast fires regardless of whether fields changed
    - _Requirements: 13.4, 13.5_

  - [ ] 24.4 Implement Profile Completion Progress Bar on profile page
    - Same logic as dashboard: visual bar + visible checklist
    - _Requirements: 13.6_

- [ ] 25. Checkpoint — Advanced features complete
  - Test compare store persistence across page navigation
  - Test dashboard kanban status update + rollback
  - Ask the user if questions arise.

---

### Phase 5 — Cross-cutting Concerns

- [ ] 26. Accessibility (WCAG 2.1 AA) audit and fixes
  - [ ] 26.1 Audit and fix all image `alt` attributes across all views
    - Decorative images: `alt=""` + `role="presentation"`
    - Country/university/scholarship images: descriptive alt text from model name fields
    - Grep all `<img` tags and ensure `alt` attribute is present
    - _Requirements: 19.1_

  - [ ] 26.2 Audit all form elements for linked labels
    - Every `<input>`, `<select>`, `<textarea>` must have `<label for="id">` or `aria-label`
    - Fix any missing label associations in all blade views
    - _Requirements: 19.2_

  - [ ] 26.3 Verify color contrast ratios
    - Test all primary text/background combinations in DevTools or axe
    - Orange-600 `#EA580C` on white must meet 4.5:1 for normal text
    - Badge colors (success/warning/danger) must meet minimum 4.5:1
    - Fix any failing combinations by adjusting to darker shade
    - _Requirements: 19.3_

  - [ ] 26.4 Audit focus indicators and keyboard navigation
    - Verify `focus:ring-2 focus:ring-primary-500 focus:ring-offset-2` on all interactive elements
    - Test Tab order is logical on all pages (top to bottom, LTR and RTL)
    - _Requirements: 19.4_

  - [ ] 26.5 Implement HTML Semantic Landmarks on all pages
    - Ensure every page has: `<header>`, `<nav>`, `<main id="main-content">`, `<footer>`
    - Index/listing pages: `<aside>` for filter panel
    - Detail pages: `<article>` for main content
    - _Requirements: 19.9_

  - [ ] 26.6 Add `lang`/`dir` attributes to mixed-content sections
    - Where Arabic text appears in an otherwise English page (or vice versa), wrap in `<span lang="ar" dir="rtl">` or `<section dir="rtl">`
    - _Requirements: 19.10_

- [ ] 27. Performance optimizations
  - [ ] 27.1 Audit and add `loading="lazy" decoding="async"` to all below-fold images
    - Search all blade views for `<img` tags without `loading="lazy"`
    - Hero images and LCP images must NOT have `loading="lazy"` (above fold)
    - _Requirements: 20.1_

  - [ ] 27.2 Implement `srcset` and `sizes` on entity card images
    - Add `srcset="{{ $imageUrl }}?w=400 1x, {{ $imageUrl }}?w=800 2x"` pattern in scholarship/university/country cards
    - _Requirements: 20.6_

  - [ ] 27.3 Verify Vite build configuration for code splitting
    - Check `vite.config.js` for manual chunks or CSS splitting per page
    - Ensure `@vite(['resources/css/app.css', 'resources/js/app.js'])` is the single entry point
    - _Requirements: 20.5_

  - [ ] 27.4 Implement deferred data loading in Dashboard with Alpine.js `x-init`
    - Notifications section: `x-init="$nextTick(() => fetchNotifications())"` pattern
    - Recommendations section: lazy load after main dashboard content visible
    - _Requirements: 20.8_

- [ ] 28. RTL / Arabic language support audit
  - [ ] 28.1 Replace all hardcoded `left-*`/`right-*` with logical `start-*`/`end-*` classes
    - Grep for `left-0`, `right-0`, `ml-`, `mr-`, `pl-`, `pr-`, `text-left`, `text-right` in all blade views
    - Replace with `start-0`, `end-0`, `ms-`, `me-`, `ps-`, `pe-`, `text-start`, `text-end`
    - _Requirements: 1.9_

  - [ ] 28.2 Audit RTL directional icon transforms
    - Add `[dir="rtl"] .lucide-arrow-right { transform: scaleX(-1) }` and similar rules in `app.css`
    - Verify all arrow/chevron icons flip correctly in Arabic mode
    - _Requirements: 1.9_

  - [ ] 28.3 Test all pages in Arabic locale (`/lang/ar`)
    - Verify mobile drawer slides from right, flex layouts reverse, text aligns correctly
    - Check Cairo font loads and renders properly
    - _Requirements: 9.6_

- [ ] 29. Dark Mode implementation
  - [ ] 29.1 Add dark mode CSS variable overrides to `app.css`
    - `.dark { --color-surface: #0F172A; --color-surface-muted: #1E293B; }` etc.
    - Add `dark:` variant classes to all components that need dark support
    - Key classes: `dark:bg-secondary-900`, `dark:text-secondary-100`, `dark:border-secondary-700`
    - _Requirements: 21.1_

  - [ ] 29.2 Add inline theme-init script to `<head>` in `app.blade.php`
    - Before CSS loads: `if (localStorage.edugate_theme === 'dark' || (!localStorage.edugate_theme && window.matchMedia('(prefers-color-scheme: dark)').matches)) document.documentElement.classList.add('dark')`
    - Prevents flash of light mode (FOUC)
    - _Requirements: 21.2, 21.3_

  - [ ] 29.3 Apply dark mode variants to all primary components
    - Cards, inputs, navbar, sidebar, modals, badges — add `dark:` class pairs for bg, text, border
    - _Requirements: 21.1_

- [ ] 30. Final global checkpoint
  - Run `npm run build` and verify zero errors
  - Browse all pages in both EN (LTR) and AR (RTL) locales
  - Verify dark mode toggle persists across pages
  - Ask the user if questions arise.

---

## Notes

- Tasks marked with `*` are optional and can be skipped for a faster MVP
- No database migrations are required — all changes are Blade + CSS + JS only
- Tailwind CSS v4 uses `@theme` directive in `app.css` instead of `tailwind.config.js` for tokens
- Alpine.js stores (`toast`, `compare`) are registered globally in `app.js` and available on all pages
- All new files follow the directory structure defined in `design.md`
- RTL is handled at the HTML level via `dir` attribute; use logical CSS properties throughout
- The `<x-compare-bar>` component is already included in `app.blade.php` layout footer

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1.1", "1.2", "1.3", "1.4", "2.1", "2.2"] },
    { "id": 1, "tasks": ["1.5", "3.1", "3.2", "3.3", "3.4", "3.5", "3.6"] },
    { "id": 2, "tasks": ["4.1", "4.2", "4.3", "4.4", "4.5"] },
    { "id": 3, "tasks": ["6.1", "6.2", "6.3", "6.4", "6.5", "6.6", "6.7", "6.8", "6.9", "6.10", "6.11", "6.12", "6.13", "6.14"] },
    { "id": 4, "tasks": ["7.1", "7.2", "7.3", "7.4", "7.5", "8.1"] },
    { "id": 5, "tasks": ["10.11", "11.2"] },
    { "id": 6, "tasks": ["10.1", "10.2", "10.3", "10.4", "10.5", "10.6", "10.7", "10.8", "10.9", "10.10", "11.1", "11.4", "15.1", "15.2", "17.1", "17.2", "17.3", "18.1", "18.2", "19.1", "19.2"] },
    { "id": 7, "tasks": ["11.3", "11.5", "11.6", "12.1", "12.2", "12.3", "12.4", "12.5", "12.6", "13.1", "13.2", "13.3", "13.4", "14.1", "14.2", "14.3", "14.4", "16.1", "16.2", "16.3", "16.4"] },
    { "id": 8, "tasks": ["21.1", "21.2", "22.1", "22.2", "22.3", "23.1", "23.2", "23.3", "23.4", "23.5", "23.6", "24.1", "24.2", "24.3", "24.4"] },
    { "id": 9, "tasks": ["26.1", "26.2", "26.3", "26.4", "26.5", "26.6", "27.1", "27.2", "27.3", "27.4", "28.1", "28.2", "28.3"] },
    { "id": 10, "tasks": ["29.1", "29.2", "29.3"] }
  ]
}
```
