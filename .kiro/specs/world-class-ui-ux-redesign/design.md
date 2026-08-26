# Design Document — إعادة تصميم واجهة المستخدم لمنصة EduGate

## Overview

هذا الوثيق يحدد القرارات التصميمية والتقنية لإعادة بناء واجهة EduGate. الهدف النهائي هو منصة ترقى لمستوى Coursera وLinkedIn Learning في الجودة البصرية والتجربة الوظيفية، مبنية على Laravel 13 + Tailwind CSS v4 + Alpine.js + Vite.

---

## Architecture Overview

```
resources/
├── css/
│   ├── app.css              ← Design tokens + @theme directive
│   └── components/
│       ├── animations.css   ← Custom keyframes
│       └── typography.css   ← Font stacks
├── js/
│   ├── app.js               ← Alpine.js init + Lucide icons
│   ├── components/          ← Alpine.js component definitions
│   │   ├── navbar.js
│   │   ├── search.js
│   │   ├── filter.js
│   │   ├── compare.js
│   │   └── dashboard.js
│   └── utils/
│       ├── countup.js       ← CountUp animation utility
│       ├── skeleton.js      ← Skeleton loader helper
│       └── toast.js         ← Toast notification system
└── views/
    ├── layouts/
    │   ├── app.blade.php    ← Main layout
    │   └── auth.blade.php   ← Auth split-screen layout
    ├── components/          ← Blade x-components
    │   ├── navbar.blade.php
    │   ├── footer.blade.php
    │   ├── btn-primary.blade.php
    │   ├── btn-secondary.blade.php
    │   ├── btn-ghost.blade.php
    │   ├── badge.blade.php
    │   ├── card.blade.php
    │   ├── input.blade.php
    │   ├── select.blade.php
    │   ├── modal.blade.php
    │   ├── dropdown.blade.php
    │   ├── tooltip.blade.php
    │   ├── avatar.blade.php
    │   ├── alert.blade.php
    │   ├── skeleton.blade.php
    │   ├── scholarship-card.blade.php
    │   ├── university-card.blade.php
    │   ├── country-card.blade.php
    │   ├── pricing-card.blade.php
    │   ├── breadcrumb.blade.php
    │   └── README.md
    ├── index.blade.php           ← Landing page (redesigned)
    ├── search.blade.php
    ├── compare.blade.php
    ├── about.blade.php
    ├── contact.blade.php
    ├── profile.blade.php
    ├── scholarships/
    │   ├── index.blade.php
    │   └── show.blade.php
    ├── universities/
    │   ├── index.blade.php
    │   └── show.blade.php
    ├── countries/
    │   ├── index.blade.php
    │   └── show.blade.php
    ├── dashboard/
    │   ├── index.blade.php
    │   ├── profile.blade.php
    │   └── applications.blade.php
    ├── auth/
    │   ├── login.blade.php
    │   └── register.blade.php
    └── subscription/
        └── pricing.blade.php
```

---

## Design System

### Color Palette

```css
/* resources/css/app.css — Tailwind CSS v4 @theme */
@theme {
  --color-primary:       #EA580C;  /* orange-600 — Brand */
  --color-primary-hover: #C2410C;  /* orange-700 */
  --color-primary-light: #FFF7ED;  /* orange-50 */

  --color-dark:          #0F172A;  /* slate-900 */
  --color-dark-mid:      #1E293B;  /* slate-800 */
  --color-surface:       #F8FAFC;  /* slate-50 */
  --color-border:        #E2E8F0;  /* slate-200 */

  --color-success:       #10B981;  /* emerald-500 */
  --color-warning:       #F59E0B;  /* amber-500 */
  --color-danger:        #EF4444;  /* red-500 */
  --color-info:          #3B82F6;  /* blue-500 */
}
```

### Typography

| Token | Size | Weight | Usage |
|-------|------|--------|-------|
| `text-display` | 96px | 900 | Hero titles |
| `text-hero` | 72px | 900 | Section titles |
| `text-4xl` | 36px | 800 | Card titles |
| `text-2xl` | 24px | 700 | Sub-sections |
| `text-lg` | 18px | 500 | Body text |
| `text-sm` | 14px | 400 | Captions |
| `text-xs` | 12px | 700 | Badges/Labels |

- **EN Font**: `Inter` (Google Fonts, weights: 400, 500, 600, 700, 800, 900)
- **AR Font**: `Cairo` (Google Fonts, weights: 400, 600, 700, 900)
- Both fonts loaded with `font-display: swap`

### Spacing Scale

Base unit: **4px**. All spacing uses Tailwind's default scale (`p-1` = 4px, `p-4` = 16px, `p-8` = 32px, `p-24` = 96px).

### Border Radius

| Class | Value | Usage |
|-------|-------|-------|
| `rounded-lg` | 8px | Inputs, small buttons |
| `rounded-xl` | 12px | Cards inner elements |
| `rounded-2xl` | 16px | Buttons, badges |
| `rounded-3xl` | 24px | Cards |
| `rounded-[2rem]` | 32px | Large cards |
| `rounded-[3rem]` | 48px | Feature sections |
| `rounded-[4rem]` | 64px | Hero sections |
| `rounded-full` | 9999px | Avatars, pills |

### Shadow System

```
shadow-sm    → light cards
shadow-md    → interactive elements
shadow-xl    → prominent cards
shadow-2xl   → modals, popovers
shadow-orange-600/20 → brand-colored CTA shadows
```

---

## Component Library

### x-btn-primary
```blade
<x-btn-primary href="{{ route('register') }}" :size="lg" icon="arrow-right">
    ابدأ مجاناً
</x-btn-primary>
```
- Variants: `sm`, `md` (default), `lg`
- States: `default`, `hover`, `active:scale-95`, `disabled`, `loading` (spinner)
- Always includes `active:scale-95 transition-all`

### x-scholarship-card
```blade
<x-scholarship-card :scholarship="$scholarship" :show-save="auth()->check()" />
```
- Props: `$scholarship`, `$showSave`, `$compact` (for dashboard/related)
- Displays: image/icon, funding badge, title, provider, coverage chips, deadline counter
- Closing soon badge (< 30 days): amber warning
- Expired badge: red with strikethrough deadline
- Save button: optimistic UI toggle (Alpine.js)

### x-university-card
```blade
<x-university-card :university="$university" :show-compare="true" />
```
- Props: `$university`, `$showCompare`, `$compact`
- Cover image + grayscale→color on hover
- Floating logo badge
- QS ranking badge (orange)
- Compare checkbox (adds to compare store)

### x-country-card
```blade
<x-country-card :country="$country" :size="large" />
```
- Full-height image card with gradient overlay
- Flag icon + name + universities count
- Hover: reveal description + arrow button

### x-skeleton
```blade
<x-skeleton type="scholarship-card" :count="6" />
<x-skeleton type="university-card" :count="4" />
<x-skeleton type="text" :lines="3" />
```
- Uses `animate-pulse bg-slate-200`
- Matches exact shape of the real component

### x-badge
```blade
<x-badge color="emerald">Fully Funded</x-badge>
<x-badge color="amber">Closing Soon</x-badge>
<x-badge color="red">Expired</x-badge>
```

### x-modal
```blade
<x-modal id="share-modal" title="مشاركة">
    ...content
</x-modal>
```
- Focus trap (Tab stays inside)
- Escape closes
- `role="dialog" aria-modal="true" aria-labelledby`
- Backdrop click closes

---

## Page-by-Page Design Decisions

### Landing Page (`index.blade.php`)

**Layout Sections (top → bottom):**
1. **Hero** — Full-width, off-white bg `#FBFBFC`, dot-grid pattern, orange gradient blob
2. **Stats** — 4-col grid, floating cards with CountUp animation
3. **Featured Scholarships** — Dark `slate-900` rounded section (pill shape, `mx-4`)
4. **Top Universities** — White bg, 4-col grid, grayscale→color hover
5. **Explore by Country** — Slate-50 bg, 3-col tall image cards
6. **How It Works** — 3 numbered steps with icons
7. **Why Choose Us** — 2-col, bento grid of feature cards on left + copy on right
8. **Testimonials** — 3 quote cards with student avatars
9. **CTA** — Orange gradient rounded pill, large text

**Hero Search Bar** (Alpine.js):
```javascript
// Instant search with debounce
x-data="{ query: '', results: [], loading: false }"
x-on:input.debounce.300ms="fetchSuggestions()"
```
Calls `/api/v1/search?q=...&limit=5`, shows dropdown with grouped results.

**CountUp Animation** (Intersection Observer):
```javascript
// countup.js
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting && !entry.target.dataset.animated) {
      entry.target.dataset.animated = 'true';
      animateCount(entry.target);
    }
  });
}, { threshold: 0.5 });
```

---

### Scholarships Pages

**Index (`scholarships/index.blade.php`)**

Layout: `lg:grid-cols-[280px_1fr]` — Sidebar filter (left/right in RTL) + main grid

Filter Panel (Alpine.js store `filterStore`):
```javascript
Alpine.store('filterStore', {
  q: '', country_id: [], degree_id: null,
  funding_type: '', covers_tuition: false,
  covers_living: false, covers_airfare: false,
  deadline_months: null, gpa_max: null,
  sort: 'deadline_asc',
  async apply() { /* fetch with debounce 400ms */ }
})
```

Results grid: `grid-cols-1 md:grid-cols-2 xl:grid-cols-3`
List view: single column with horizontal card layout
View toggle saved in `localStorage.setItem('scholarships_view', 'grid|list')`

On mobile: Filter Panel becomes Bottom Sheet
```html
<div x-show="filterOpen" 
     x-transition:enter="translate-y-full"
     x-transition:enter-end="translate-y-0"
     class="fixed inset-x-0 bottom-0 z-50 bg-white rounded-t-3xl p-6 shadow-2xl">
```

**Show (`scholarships/show.blade.php`)**

Two-column layout on desktop: `lg:grid-cols-[1fr_340px]`
- Main column: all scholarship details
- Sticky sidebar: apply button + deadline countdown + progress bar + share

Deadline countdown (Alpine.js):
```javascript
x-data="countdownTimer('{{ $scholarship->application_deadline }}')"
```

JSON-LD Schema:
```json
{
  "@context": "https://schema.org",
  "@type": "EducationalOccupationalProgram",
  "name": "{{ $scholarship->title }}",
  "description": "{{ $scholarship->description }}",
  "applicationDeadline": "{{ $scholarship->application_deadline }}"
}
```

---

### Universities Pages

**Index (`universities/index.blade.php`)**

Same sidebar+grid layout as scholarships.
Compare floating bar (Alpine.js store `compareStore`):
```javascript
Alpine.store('compareStore', {
  items: [],    // max 4 universities
  add(uni) { if(this.items.length < 4) this.items.push(uni); },
  remove(id) { this.items = this.items.filter(i => i.id !== id); },
  get canCompare() { return this.items.length >= 2; }
})
```
Floating bar: `fixed bottom-0 left-0 right-0 z-40` — always visible when `items.length >= 1`

**Show (`universities/show.blade.php`)**

Tab navigation (Alpine.js):
- Overview | Programs | Scholarships | Rankings | Reviews

Image gallery: Lightbox using Alpine.js (no external library)

---

### Dashboard (`dashboard/index.blade.php`)

**Layout:** Two-column on desktop `lg:grid-cols-[240px_1fr]`
- Left: sidebar nav (links to dashboard sections)
- Right: main content

**Deadlines Timeline** — sorted by date, color-coded:
```
< 7 days  → bg-red-50   border-red-500  text-red-700
7-30 days → bg-amber-50 border-amber-500 text-amber-700
> 30 days → bg-green-50 border-green-500 text-green-700
```

**Applications Kanban** — 4 columns (horizontal scroll on mobile):
`New → Under Review → Accepted → Rejected`

**Profile Completion Progress:**
```javascript
// Calculate % based on filled fields
const fields = ['name','nationality','bio','gpa','ielts_score','preferred_countries'];
const filled = fields.filter(f => user[f]).length;
const percent = Math.round((filled / fields.length) * 100);
```

---

### Auth Pages (`auth/login.blade.php`, `auth/register.blade.php`)

**Split Screen Layout:**
```html
<div class="min-h-screen grid lg:grid-cols-2">
  <!-- Left/Right: Form -->
  <div class="flex items-center justify-center p-12">
    <!-- form content -->
  </div>
  <!-- Right/Left: Visual Panel -->
  <div class="hidden lg:block relative bg-slate-900">
    <img ...background image...>
    <!-- Student testimonial overlay -->
  </div>
</div>
```

RTL: columns reverse (`lg:grid-cols-2` + `dir="rtl"` reverses naturally)

**Password Strength Indicator:**
```javascript
function checkStrength(password) {
  let score = 0;
  if (password.length >= 8) score++;
  if (/[A-Z]/.test(password)) score++;
  if (/[0-9]/.test(password)) score++;
  if (/[^A-Za-z0-9]/.test(password)) score++;
  return score; // 0=weak, 1-2=medium, 3-4=strong
}
```

---

### Pricing Page (`subscription/pricing.blade.php`)

**Toggle Monthly/Annual:**
```javascript
Alpine.data('pricingToggle', () => ({
  annual: false,
  price(monthly, annualDiscount) {
    return this.annual 
      ? (monthly * 12 * (1 - annualDiscount)).toFixed(0)
      : monthly;
  }
}))
```

Plan hierarchy: `Free → Pro (recommended) → Elite`
- Pro card: larger, orange ring, "Most Popular" badge floating above

---

### Compare Page (`compare.blade.php`)

**Data Flow:**
1. User adds items from University/Scholarship pages via `compareStore`
2. Items persist in `localStorage` across page navigation
3. Compare page reads from store + fetches full data via `/compare/data?ids=1,2,3`

**Table Layout:**
```html
<div class="overflow-x-auto">
  <table class="w-full min-w-[640px]">
    <thead>
      <!-- Item header cards -->
    </thead>
    <tbody>
      <!-- Comparison rows -->
      <!-- Best value: bg-emerald-50 text-emerald-700 -->
      <!-- Worst value: bg-red-50 text-red-700 -->
    </tbody>
  </table>
</div>
```

---

## Navbar Design

### Desktop
```
[Logo] [Scholarships] [Universities] [Countries] [Search] [Compare]  ·  [AR/EN] [🔔] [Avatar ▼]
                                                                          ↑ Guest shows [Login] [Register]
```

### Mobile Drawer
Slides from left (EN) / right (AR) at `z-50`
Full-height overlay, closes on backdrop click or Escape

### Scroll Behavior (Alpine.js)
```javascript
x-data="{ scrolled: false }"
x-on:scroll.window="scrolled = window.scrollY > 80"
:class="scrolled ? 'bg-white/90 backdrop-blur-xl shadow-lg' : 'bg-transparent'"
```

### Active State
Uses `request()->routeIs('scholarships.*')` in Blade for active class.

---

## Animation System

### Tailwind Config Extensions
```javascript
// tailwind.config.js
theme: {
  extend: {
    animation: {
      'fade-in-up':     'fadeInUp 0.6s ease-out forwards',
      'fade-in':        'fadeIn 0.4s ease-out forwards',
      'slide-in-right': 'slideInRight 0.5s ease-out forwards',
      'slide-in-left':  'slideInLeft 0.5s ease-out forwards',
      'scale-in':       'scaleIn 0.3s ease-out forwards',
      'gradient-flow':  'gradientFlow 3s ease infinite',
      'count-up':       'none', // handled by JS
    },
    keyframes: {
      fadeInUp:      { from: { opacity: 0, transform: 'translateY(16px)' }, to: { opacity: 1, transform: 'translateY(0)' } },
      fadeIn:        { from: { opacity: 0 }, to: { opacity: 1 } },
      slideInRight:  { from: { opacity: 0, transform: 'translateX(16px)' }, to: { opacity: 1, transform: 'translateX(0)' } },
      slideInLeft:   { from: { opacity: 0, transform: 'translateX(-16px)' }, to: { opacity: 1, transform: 'translateX(0)' } },
      scaleIn:       { from: { opacity: 0, transform: 'scale(0.95)' }, to: { opacity: 1, transform: 'scale(1)' } },
      gradientFlow:  { '0%,100%': { backgroundPosition: '0% 50%' }, '50%': { backgroundPosition: '100% 50%' } },
    }
  }
}
```

### Staggered Card Animations
```html
@foreach($scholarships as $i => $s)
  <div class="animate-fade-in-up opacity-0"
       style="animation-delay: {{ $i * 100 }}ms; animation-fill-mode: forwards">
    <x-scholarship-card :scholarship="$s" />
  </div>
@endforeach
```

---

## RTL Implementation

### HTML Level
```blade
{{-- layouts/app.blade.php --}}
<html lang="{{ app()->getLocale() }}" 
      dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
```

### Tailwind RTL Classes
- Use `rtl:flex-row-reverse`, `rtl:text-right`, `rtl:mr-0 rtl:ml-auto`
- Icons: `rtl:rotate-180` for directional arrows (→ becomes ←)
- Avoid hardcoded `left-*`/`right-*` — use `start-*`/`end-*` (Tailwind v3.3+)

### Font Switching
```css
/* Arabic content */
[dir="rtl"] { font-family: 'Cairo', sans-serif; }
[dir="ltr"] { font-family: 'Inter', sans-serif; }
```

---

## Accessibility Implementation

### Focus Indicators
```css
/* All interactive elements */
.focus-ring {
  @apply focus:outline-none focus:ring-2 focus:ring-orange-500 focus:ring-offset-2;
}
```

### Skip Link (Navbar — first DOM element)
```html
<a href="#main-content" 
   class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 
          focus:z-[100] focus:bg-orange-600 focus:text-white focus:px-4 focus:py-2 focus:rounded-lg">
  تخطي للمحتوى الرئيسي
</a>
```

### ARIA Landmarks
```html
<header> → Navbar
<nav>    → within Navbar
<main id="main-content"> → page content
<aside>  → Sidebar/Filter Panel  
<footer> → Footer
```

---

## Performance Strategy

### Lazy Loading
All images below the fold:
```html
<img loading="lazy" decoding="async" src="..." alt="...">
```

### Pagination
Default: 20 items per page
Infinite scroll option: `IntersectionObserver` on last card triggers next page fetch

### Optimistic UI Pattern (Alpine.js)
```javascript
async toggleSave(scholarshipId) {
  this.saved = !this.saved;  // immediate UI update
  try {
    await fetch(`/dashboard/scholarships/${scholarshipId}/toggle-save`, { method: 'POST' });
  } catch (e) {
    this.saved = !this.saved;  // rollback on failure
    toast.error('حدث خطأ، حاول مرة أخرى');
  }
}
```

### Toast Notification System (`utils/toast.js`)
```javascript
window.toast = {
  success: (msg) => showToast(msg, 'emerald'),
  error:   (msg) => showToast(msg, 'red'),
  info:    (msg) => showToast(msg, 'blue'),
}
// Renders into #toast-container, auto-removes after 4s
```

---

## Dark Mode Strategy

Dark mode is implemented as Phase 2 (optional). The design tokens and CSS variables are structured to support `dark:` variants from day one:

```css
@theme {
  --color-bg: theme(colors.white);
  --color-text: theme(colors.slate.900);
}

.dark {
  --color-bg: theme(colors.slate.900);
  --color-text: theme(colors.white);
}
```

Toggle stored in `localStorage.setItem('theme', 'dark|light')`, applied before page render via inline script in `<head>` to avoid flash.

---

## SEO & Structured Data

### Meta Tags (per page)
```blade
{{-- In each page's @section('meta') --}}
<meta name="description" content="{{ $scholarship->description }}">
<meta property="og:title" content="{{ $scholarship->title }}">
<meta property="og:image" content="{{ $scholarship->image_url }}">
```

### JSON-LD (Scholarship Detail Page)
```json
{
  "@context": "https://schema.org",
  "@type": "EducationalOccupationalProgram",
  "name": "...",
  "url": "...",
  "applicationDeadline": "...",
  "educationalCredentialAwarded": "...",
  "provider": { "@type": "Organization", "name": "..." }
}
```

### BreadcrumbList (Country/Show pages)
```json
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Home", "item": "/" },
    { "@type": "ListItem", "position": 2, "name": "Countries", "item": "/countries" },
    { "@type": "ListItem", "position": 3, "name": "Germany", "item": "/countries/germany" }
  ]
}
```

---

## Technology Decisions

| Decision | Choice | Reason |
|----------|--------|--------|
| CSS Framework | Tailwind CSS v4 | Already in project, `@theme` for tokens |
| Interactivity | Alpine.js | Lightweight, already in project, no build step |
| Icons | Lucide Icons (CDN) | Already configured with `data-lucide` |
| Build | Vite | Already configured |
| Fonts | Google Fonts (Inter + Cairo) | Free, fast, excellent quality |
| No new PHP dependencies | — | All UI changes are Blade/CSS/JS only |
| No Vue/React | — | Alpine.js is sufficient for complexity |

---

## File Modification Plan

### New Files to Create
- `resources/views/components/` — all x-components (13 new files)
- `resources/views/components/README.md`
- `resources/js/components/navbar.js`
- `resources/js/components/search.js`
- `resources/js/components/filter.js`
- `resources/js/components/compare.js`
- `resources/js/components/dashboard.js`
- `resources/js/utils/countup.js`
- `resources/js/utils/toast.js`

### Files to Modify
- `resources/css/app.css` — Add @theme tokens + animation keyframes
- `tailwind.config.js` — Add custom animations
- `resources/js/app.js` — Register Alpine stores + Lucide init
- `resources/views/layouts/app.blade.php` — Full redesign
- `resources/views/index.blade.php` — Full redesign (currently using index_modern)
- `app/Http/Controllers/HomeController.php` — Add missing $stats, $latestUniversities
- All page views — Redesign with new components

### No Database Changes Required
All redesign work is purely frontend (Blade + CSS + JS). No new migrations needed.
