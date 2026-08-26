# Requirements Document — Scholarship Platform UI Redesign

## Introduction

هذا المستند يصف متطلبات إعادة تصميم واجهة المستخدم لمنصة **EduEurope** (scholarship-platform) بهدف رفعها لمستوى المنصات العالمية مثل Coursera وLinkedIn Learning وStudyportals. المنصة مبنية على Laravel 13 + Tailwind CSS + Alpine.js وتدعم اللغتين العربية (RTL) والإنجليزية (LTR). الجمهور المستهدف هو طلاب يبحثون عن منح دراسية في الخارج.

---

## Glossary

- **Design_System**: مجموعة tokens ومكونات بصرية موحدة تُستخدم عبر كل صفحات المنصة.
- **Platform**: تطبيق EduEurope بمجمله (Laravel + Blade + Tailwind + Alpine.js).
- **Hero_Section**: القسم الأول في الصفحة الرئيسية الذي يستقبل الزائر ويحتوي على CTA رئيسي.
- **Scholarship_Card**: مكون بصري يعرض بيانات منحة دراسية واحدة.
- **University_Card**: مكون بصري يعرض بيانات جامعة واحدة.
- **Country_Card**: مكون بصري يعرض بيانات دولة واحدة.
- **Filter_Panel**: لوحة تصفية تتيح تضييق نتائج البحث.
- **Dashboard**: منطقة المستخدم الخاصة بعد تسجيل الدخول.
- **Skeleton_Screen**: عنصر بصري placeholder يظهر أثناء تحميل البيانات.
- **Micro_interaction**: تأثير بصري صغير يعطي feedback لحركة المستخدم (hover, click, focus).
- **Dark_Mode**: وضع الألوان الداكنة الاختياري.
- **RTL**: Right-to-Left — اتجاه الكتابة للعربية.
- **LTR**: Left-to-Right — اتجاه الكتابة للإنجليزية.
- **WCAG**: Web Content Accessibility Guidelines — معيار إمكانية الوصول.
- **Tokens**: متغيرات CSS لتعريف الألوان والمسافات والخطوط.
- **Navbar**: شريط التنقل العلوي.
- **CTA**: Call To Action — زر أو رابط يدعو المستخدم لاتخاذ إجراء.
- **Pro_User**: مستخدم مشترك في خطة Pro أو Elite.
- **Free_User**: مستخدم على الخطة المجانية.

---

## Requirements

---

### Requirement 1: Design System Tokens

**User Story:** As a developer, I want a unified design token system, so that all UI components share consistent colors, typography, spacing, and shadows across the entire platform.

#### Acceptance Criteria

1. THE Design_System SHALL define a primary color palette using CSS custom properties (variables) with at minimum: `--color-primary-500` (#E8820C), `--color-primary-600` (#D4720A), `--color-surface-base` (white/dark variants), `--color-text-primary`, `--color-text-muted`, and `--color-border`.
2. THE Design_System SHALL define a type scale with at minimum 6 sizes (xs, sm, base, lg, xl, 2xl) using `rem` units, targeting Inter for LTR and Cairo for RTL.
3. THE Design_System SHALL define a spacing scale (4px base grid) exported as Tailwind config values.
4. THE Design_System SHALL define component-level border-radius tokens: `--radius-card` (2rem), `--radius-button` (0.75rem), `--radius-input` (0.75rem).
5. THE Design_System SHALL define shadow tokens: `--shadow-card`, `--shadow-dropdown`, `--shadow-modal` using layered box-shadows.
6. WHEN Dark_Mode is active, THE Design_System SHALL automatically swap surface, text, and border tokens to their dark counterparts without changing any component markup.
7. WHERE the locale is `ar`, THE Design_System SHALL apply the Cairo font family and set `dir="rtl"` on the `<html>` element.
8. THE Design_System SHALL document all tokens in a `resources/css/design-tokens.css` file as the single source of truth.

---

### Requirement 2: Component Library

**User Story:** As a developer, I want a set of reusable Blade components for common UI patterns, so that every page is built from consistent, well-tested building blocks.

#### Acceptance Criteria

1. THE Platform SHALL provide a `<x-button>` Blade component supporting variants: `primary`, `secondary`, `ghost`, `danger`, and sizes: `sm`, `md`, `lg`.
2. THE Platform SHALL provide a `<x-card>` Blade component supporting variants: `default`, `elevated`, `outlined`, `dark`.
3. THE Platform SHALL provide a `<x-badge>` component supporting color variants: `green` (active/full), `amber` (closing-soon), `red` (expired), `blue` (partial), `gray` (default).
4. THE Platform SHALL provide a `<x-skeleton>` component that renders animated shimmer placeholders matching the shape of `<x-card>`, `<x-scholarship-card>`, and `<x-university-card>`.
5. THE Platform SHALL provide a `<x-scholarship-card>` component that accepts a `$scholarship` Eloquent model and renders: title, provider, funding type badge, deadline status, coverage icons, and a save/bookmark toggle.
6. THE Platform SHALL provide a `<x-university-card>` component that accepts a `$university` Eloquent model and renders: cover image with grayscale-to-color hover, logo, name, location, QS ranking badge, and scholarship count.
7. THE Platform SHALL provide a `<x-country-card>` component that accepts a `$country` Eloquent model and renders: flag image, country name, university count, scholarship count.
8. WHEN a `<x-scholarship-card>` is rendered, THE Platform SHALL display a deadline urgency indicator: red pulsing dot when ≤ 30 days remain, amber dot when ≤ 90 days, green dot otherwise.
9. IF a component receives invalid or missing required props, THEN THE Platform SHALL render the component gracefully with empty-state fallback content instead of throwing an exception.

---

### Requirement 3: Navbar & Global Navigation

**User Story:** As a student, I want a clear, fast navigation bar, so that I can find any section of the platform within one click regardless of the current page.

#### Acceptance Criteria

1. WHEN the user scrolls more than 10px from the top, THE Navbar SHALL transition from transparent to `bg-white/90 backdrop-blur-xl` with a bottom border and drop shadow.
2. THE Navbar SHALL highlight the active route link with the primary gradient background and white text.
3. WHEN a user is authenticated, THE Navbar SHALL display their avatar, plan badge, and an unread-notification count badge on the Dashboard link.
4. WHEN the unread notification count is zero, THE Navbar SHALL hide the notification count badge.
5. THE Navbar SHALL include a language switcher that toggles between `en` and `ar` locales and persists the choice across sessions via a cookie.
6. WHEN the viewport width is below 1024px, THE Navbar SHALL replace the desktop nav links with a full-screen mobile menu overlay containing all nav links, auth actions, and language switcher.
7. THE Navbar SHALL include a search trigger button that opens an animated search overlay covering the full width of the page.
8. WHEN the search overlay is open, THE Platform SHALL auto-focus the search input field.
9. IF a user presses the Escape key while the search overlay is open, THEN THE Platform SHALL close the overlay and return focus to the trigger button.
10. THE Navbar SHALL be keyboard-navigable and meet WCAG 2.1 AA focus-visible requirements.

---

### Requirement 4: Home Page — Hero Section

**User Story:** As a first-time visitor, I want an impactful hero section, so that I immediately understand the platform's value and am motivated to search for scholarships.

#### Acceptance Criteria

1. THE Hero_Section SHALL render a full-viewport-height section with an animated gradient background and subtle dot-grid pattern.
2. THE Hero_Section SHALL display an animated headline with gradient text on the key phrase, using a `@keyframes` CSS animation for gradient flow.
3. THE Hero_Section SHALL contain a smart search bar with three inline inputs: keyword, country selector, and field-of-study selector, plus a CTA submit button.
4. WHEN the search form is submitted, THE Platform SHALL redirect to `/scholarships` with the query parameters `q`, `country`, and `field` appended to the URL.
5. THE Hero_Section SHALL display a "trusted by" logos section below the search bar, showing at least 4 recognizable educational organization logos in grayscale, transitioning to color on section hover.
6. WHEN the page first loads, THE Hero_Section SHALL animate its headline, description, and search bar using staggered `fade-in-up` CSS transitions (100ms delay increments).
7. THE Hero_Section SHALL display at least 3 animated floating statistics above the fold (total scholarships, universities, countries) using a count-up JavaScript animation.
8. WHERE the locale is `ar`, THE Hero_Section SHALL mirror the search bar layout to RTL and use Arabic text for all labels and placeholders.

---

### Requirement 5: Home Page — Content Sections

**User Story:** As a student exploring the platform, I want to see featured scholarships, top universities, and popular destinations on the home page, so that I can discover opportunities without performing a search.

#### Acceptance Criteria

1. THE Platform SHALL render a Featured Scholarships section displaying at minimum 6 scholarship cards on a dark (`slate-900`) rounded panel with ambient glow effects.
2. WHEN a Scholarship_Card is hovered, THE Platform SHALL animate the card: lift (+`-translate-y-4`), switch background from dark glass to white, and reveal the provider and arrow icon.
3. THE Platform SHALL render a Top Universities section displaying at minimum 8 university cards in a responsive 4-column grid (2 columns on mobile).
4. WHEN a University_Card is hovered, THE Platform SHALL transition the cover image from grayscale to full color and scale the university logo.
5. THE Platform SHALL render an "Explore by Country" section with full-height country cards (min 400px) using the country flag as background image.
6. WHEN a Country_Card is hovered, THE Platform SHALL reveal a description text and animated arrow button using CSS translate transitions.
7. THE Platform SHALL render a "Why Choose Us" section with a 2-column layout: a feature-card grid on the left and a trust/social-proof block on the right.
8. THE Platform SHALL render a CTA banner section with a gradient orange background, headline, description, and two action buttons (Register, View Scholarships).
9. WHEN the page loads, THE Platform SHALL lazy-load all images below the fold using the `loading="lazy"` attribute and Intersection Observer for Alpine.js reveal animations.

---

### Requirement 6: Scholarships Listing Page

**User Story:** As a student, I want to browse and filter scholarships with a professional interface, so that I can quickly find opportunities that match my profile.

#### Acceptance Criteria

1. THE Platform SHALL render the scholarships listing page with a sticky Filter_Panel on the left (desktop) and a slide-in drawer on mobile.
2. THE Filter_Panel SHALL include controls for: keyword search, country (multi-select), degree level (multi-select), funding type (radio), coverage items (checkboxes), deadline range (select), and GPA maximum (range slider).
3. WHEN a filter is changed, THE Platform SHALL update the results list without a full page reload using Alpine.js fetch or form-based AJAX.
4. THE Platform SHALL display the active filter count as a badge on the mobile "Filters" button.
5. WHEN filters are applied, THE Platform SHALL show a "Clear all filters" action that resets all filter controls to their default state.
6. THE Platform SHALL render each scholarship as a `<x-scholarship-card>` in a responsive grid (1 column mobile, 2 columns tablet, 3 columns desktop).
7. THE Platform SHALL display a Skeleton_Screen of 6 skeleton cards while the results are loading.
8. IF no results match the active filters, THEN THE Platform SHALL render a styled empty state with an illustration, message, and a "Clear filters" CTA.
9. THE Platform SHALL render a results count and sort selector (Deadline, Newest, Most Popular) above the results grid.
10. THE Platform SHALL implement server-side pagination with numbered page links and Previous/Next controls.
11. WHEN an authenticated user clicks the bookmark icon on a Scholarship_Card, THE Platform SHALL toggle the saved state via an AJAX POST to `/dashboard/scholarships/{id}/toggle-save` and update the icon state without page reload.
12. WHEN a guest user clicks the bookmark icon, THE Platform SHALL redirect to the login page with a `redirect` query parameter back to the current URL.

---

### Requirement 7: Scholarship Detail Page

**User Story:** As a student, I want a rich scholarship detail page, so that I can read all information I need to decide whether to apply.

#### Acceptance Criteria

1. THE Platform SHALL render a scholarship detail hero with: title, provider logo/name, country flag, funding type badge, deadline countdown, and primary CTA ("Apply Now") button.
2. WHEN the scholarship deadline is within 30 days, THE Platform SHALL display a pulsing red urgency banner below the hero: "Closing in X days — apply now."
3. THE Platform SHALL render a coverage section using icon + label badges for: Tuition, Living, Airfare, Health Insurance, Books.
4. THE Platform SHALL render an eligibility checklist section covering: nationalities, degree level, GPA requirement, age range, and English requirement.
5. THE Platform SHALL render a requirements section with the full description and a collapsible "Documents Required" list.
6. THE Platform SHALL render a sticky sidebar (desktop) containing: deadline countdown, total value, apply button, and save button.
7. WHEN a user clicks "Apply Now", THE Platform SHALL open the `application_link` in a new browser tab.
8. THE Platform SHALL render a "Related Scholarships" section at the bottom with 3–4 scholarship cards from the same country or field.
9. THE Platform SHALL increment the `views_count` of the scholarship on each page visit.
10. WHERE the locale is `ar` and `title_ar` and `description_ar` are not null, THE Platform SHALL render Arabic content in those fields.

---

### Requirement 8: Universities Listing & Detail Pages

**User Story:** As a student, I want to browse universities and read detailed profiles, so that I can identify institutions that match my academic goals.

#### Acceptance Criteria

1. THE Platform SHALL render the universities listing page with a search bar and filter controls for: country, type (public/private/technical), QS ranking range, and acceptance rate.
2. THE Platform SHALL render each university as a `<x-university-card>` in a responsive grid.
3. WHEN the universities listing page loads, THE Platform SHALL display Skeleton_Screens while data is loading.
4. THE Platform SHALL render a university detail page with a full-width cover image hero, university logo overlay, name, location, type badge, and key stats (ranking, acceptance rate, student count, tuition range).
5. THE Platform SHALL render a tabbed interface on the university detail page with tabs: Overview, Programs, Scholarships, Rankings, Reviews.
6. WHEN a tab is clicked, THE Platform SHALL switch tab content using Alpine.js without a page reload.
7. THE Platform SHALL render a Rankings section displaying QS and THE ranking history as a simple visual timeline or table.
8. THE Platform SHALL render a Scholarships tab listing all active scholarships associated with the university as `<x-scholarship-card>` components.
9. IF the university has no cover image, THEN THE Platform SHALL render a gradient placeholder using the primary color palette.

---

### Requirement 9: Countries Listing & Detail Pages

**User Story:** As a student, I want to explore study destinations by country, so that I can understand the academic environment and available opportunities before applying.

#### Acceptance Criteria

1. THE Platform SHALL render the countries listing page as a responsive grid of `<x-country-card>` components with a search-by-name input.
2. WHEN a country card is clicked, THE Platform SHALL navigate to `/countries/{slug}`.
3. THE Platform SHALL render a country detail page with: flag hero image, country name, continent badge, and summary statistics (total universities, total scholarships, average tuition).
4. THE Platform SHALL render a "Top Universities" section on the country detail page listing up to 6 universities sorted by QS ranking.
5. THE Platform SHALL render a "Available Scholarships" section on the country detail page listing active scholarships for that country.
6. THE Platform SHALL render a living cost and lifestyle highlights section using icon + text cards.
7. WHERE the locale is `ar` and `name_ar` is not null, THE Platform SHALL display the country name in Arabic.

---

### Requirement 10: Dashboard — Student Experience

**User Story:** As a student, I want a clean, informative dashboard, so that I can track my scholarship applications, saved scholarships, and upcoming deadlines in one place.

#### Acceptance Criteria

1. THE Dashboard SHALL render a welcome banner with the user's name, avatar, current plan badge, and a profile completion progress bar.
2. THE Dashboard SHALL render a stats row with cards for: Saved Scholarships count, Active Applications count, Upcoming Deadlines count, and Profile Completion percentage.
3. THE Dashboard SHALL render a "Saved Scholarships" section displaying the user's saved scholarships as `<x-scholarship-card>` components.
4. THE Dashboard SHALL render an "Applications" section displaying the user's applications in a kanban-style status board or sortable list (status: Interested, Applied, Interview, Accepted, Rejected).
5. WHEN an application status is changed, THE Platform SHALL update the status via PATCH to `/dashboard/applications/{id}` and reflect the change without a full page reload.
6. THE Dashboard SHALL render a "Deadlines" sidebar panel listing the next 5 upcoming scholarship deadlines sorted by `application_deadline` ascending.
7. WHEN a scholarship deadline is within 7 days, THE Platform SHALL highlight its entry in the deadlines panel with a red background and a bell icon.
8. THE Dashboard SHALL render a notifications panel showing the latest 5 unread notifications with "Mark all as read" action.
9. WHEN "Mark all as read" is clicked, THE Platform SHALL POST to `/dashboard/notifications/read` and hide all notification badges.
10. WHERE the user has a Free plan, THE Dashboard SHALL render an upgrade CTA banner with plan comparison summary and a link to the pricing page.
11. THE Dashboard SHALL be fully functional on mobile viewport (320px minimum width) with a bottom navigation bar replacing the sidebar navigation.

---

### Requirement 11: Auth Pages (Login & Register)

**User Story:** As a new or returning student, I want clean, welcoming auth pages, so that signing up or logging in feels effortless and on-brand.

#### Acceptance Criteria

1. THE Platform SHALL render the login and register pages with a two-column layout: a decorative brand panel on the left (hidden on mobile) and the form on the right.
2. THE Platform SHALL render the register form with fields: name, email, password, password confirmation, and a terms acceptance checkbox.
3. THE Platform SHALL render the login form with fields: email, password, and a "Remember me" checkbox.
4. WHEN a form validation error occurs, THE Platform SHALL display inline error messages below each relevant field in red text.
5. THE Platform SHALL render a password visibility toggle button inside the password input field.
6. IF the registration form is submitted with a duplicate email, THEN THE Platform SHALL display a specific error message: "This email is already registered. Try logging in instead."
7. WHERE the locale is `ar`, THE Platform SHALL render the auth pages in RTL layout with Arabic labels.

---

### Requirement 12: Responsive & Mobile-First Design

**User Story:** As a student on a mobile device, I want every page to be fully usable on a small screen, so that I can search and browse scholarships on the go.

#### Acceptance Criteria

1. THE Platform SHALL use a mobile-first CSS approach where base styles target 320px+ viewports and larger breakpoints progressively enhance the layout.
2. THE Platform SHALL render all grid layouts as single-column on viewports below 640px, two-column between 640px–1024px, and three-or-more column above 1024px.
3. THE Platform SHALL replace sidebar Filter_Panels with a bottom-sheet or full-screen drawer on viewports below 1024px.
4. THE Platform SHALL ensure all tap targets are at minimum 44×44px in size on touch devices.
5. THE Platform SHALL render the Dashboard with a sticky bottom navigation bar (Home, Saved, Applications, Profile) on viewports below 768px.
6. WHEN a mobile user opens the Filter_Panel drawer, THE Platform SHALL trap focus within the drawer and close it on Escape key press or outside tap.

---

### Requirement 13: Performance — Lazy Loading & Skeleton Screens

**User Story:** As a student on a slow connection, I want pages to feel fast and progressive, so that I can start browsing before all data finishes loading.

#### Acceptance Criteria

1. THE Platform SHALL apply `loading="lazy"` to all images that are not in the initial viewport (below the fold).
2. THE Platform SHALL render Skeleton_Screens for scholarship, university, and country card grids before the server response is fully hydrated on the client side.
3. THE Platform SHALL use CSS `content-visibility: auto` on page sections below the fold to defer rendering work.
4. THE Platform SHALL compress and serve images in WebP format with JPEG/PNG fallbacks where the browser does not support WebP.
5. THE Platform SHALL preload the hero section's primary font (Inter / Cairo) using `<link rel="preload">` in the `<head>`.
6. THE Platform SHALL bundle and minify all CSS and JavaScript through Vite with production build optimizations (`npm run build`).
7. WHEN paginating scholarship or university listings, THE Platform SHALL not reload the full page layout — only the results region SHALL be updated.

---

### Requirement 14: Micro-interactions & Animations

**User Story:** As a student, I want subtle animations and interactions, so that the platform feels alive, premium, and responsive to my actions.

#### Acceptance Criteria

1. THE Platform SHALL apply a `hover:-translate-y-2 transition-transform duration-300` (or equivalent) lift effect to all cards on hover.
2. THE Platform SHALL apply a scale-down `active:scale-95` effect to all primary buttons on press.
3. THE Platform SHALL animate the Navbar background transition using `transition-all duration-300`.
4. THE Platform SHALL implement a staggered fade-in-up entrance animation for above-the-fold content on initial page load using CSS animations with `animation-delay` increments.
5. THE Platform SHALL animate the country card overlay text and arrow icon with `translate-y` and `opacity` transitions triggered on parent hover.
6. THE Platform SHALL display a pulsing dot indicator (using `animate-ping`) on scholarship cards that are closing within 30 days.
7. THE Platform SHALL animate the statistics count-up on the home page hero using a JavaScript IntersectionObserver that triggers when the stats section enters the viewport.
8. WHEN a user toggles the bookmark on a scholarship card, THE Platform SHALL animate the bookmark icon with a scale bounce (scale 1 → 1.3 → 1) and color fill transition.
9. THE Platform SHALL respect the `prefers-reduced-motion` media query by disabling non-essential animations for users who have that preference enabled.

---

### Requirement 15: Dark Mode

**User Story:** As a student who prefers dark interfaces, I want a dark mode option, so that I can use the platform comfortably in low-light environments.

#### Acceptance Criteria

1. THE Platform SHALL implement Dark_Mode using the Tailwind CSS `darkMode: 'class'` strategy, adding/removing the `dark` class on the `<html>` element.
2. THE Platform SHALL provide a dark mode toggle button in the Navbar and in the Dashboard settings area.
3. WHEN dark mode is activated, THE Platform SHALL persist the preference in `localStorage` under the key `theme`.
4. WHEN the page loads, THE Platform SHALL read `localStorage.theme` and apply the `dark` class before the first paint to prevent a flash of incorrect theme.
5. IF `localStorage.theme` is not set, THEN THE Platform SHALL default to the user's OS preference via `prefers-color-scheme` media query.
6. WHEN dark mode is active, THE Platform SHALL render all card backgrounds as `slate-800/900`, text as `slate-100/200`, borders as `slate-700`, and the primary orange accent SHALL remain unchanged.
7. THE Platform SHALL ensure dark mode color contrast ratios meet WCAG 2.1 AA (minimum 4.5:1 for normal text, 3:1 for large text).

---

### Requirement 16: Accessibility (WCAG 2.1 AA)

**User Story:** As a student with a disability, I want the platform to be accessible, so that I can use it effectively with assistive technologies.

#### Acceptance Criteria

1. THE Platform SHALL ensure all interactive elements (buttons, links, inputs) have a visible `:focus-visible` ring using a 2px solid outline with a 2px offset.
2. THE Platform SHALL provide descriptive `alt` text for all `<img>` elements; purely decorative images SHALL use `alt=""` and `aria-hidden="true"`.
3. THE Platform SHALL use semantic HTML5 elements: `<nav>`, `<main>`, `<header>`, `<footer>`, `<section>`, `<article>` in appropriate contexts.
4. THE Platform SHALL ensure all form inputs have associated `<label>` elements or `aria-label` attributes.
5. THE Platform SHALL ensure color contrast ratios meet WCAG 2.1 AA: 4.5:1 for normal text and 3:1 for large text (18px+ or 14px bold).
6. THE Platform SHALL implement `aria-expanded`, `aria-controls`, and `aria-haspopup` attributes on Navbar dropdown and mobile menu toggle buttons.
7. THE Platform SHALL implement `role="dialog"` and `aria-modal="true"` on all modal and overlay components, with focus trapping.
8. WHEN a Skeleton_Screen is visible, THE Platform SHALL render it with `aria-busy="true"` on the parent container and `aria-label="Loading..."`.
9. THE Platform SHALL ensure the page reading order in HTML source is logical and follows visual top-to-bottom, start-to-end order.
10. WHERE the locale is `ar`, THE Platform SHALL set `lang="ar"` on the `<html>` element and ensure RTL reading order is correct for screen readers.

---

### Requirement 17: Subscription & Pricing Page

**User Story:** As a student considering an upgrade, I want a clear, compelling pricing page, so that I can understand plan differences and make a confident purchase decision.

#### Acceptance Criteria

1. THE Platform SHALL render the pricing page with a three-column plan comparison layout (Free, Pro, Elite) on desktop and a single-column stacked layout on mobile.
2. THE Platform SHALL visually highlight the "Pro" plan as recommended using a border, badge ("Most Popular"), and elevated card style.
3. THE Platform SHALL render each plan with: name, price, billing period, feature list with checkmarks/crosses, and a primary CTA button.
4. WHEN an authenticated Free_User views the pricing page, THE Platform SHALL pre-highlight the upgrade path from Free to Pro.
5. WHEN an authenticated Pro_User views the pricing page, THE Platform SHALL mark the Pro plan as "Current Plan" and offer Elite as an upgrade.
6. THE Platform SHALL render a feature comparison table below the plan cards listing all features and their availability per plan using ✓ and ✗ icons.
7. THE Platform SHALL render a FAQ section below the comparison table using an accordion component (Alpine.js `x-show`).

---

### Requirement 18: Footer

**User Story:** As a user at the bottom of any page, I want a well-organized footer, so that I can find secondary links, newsletter signup, and social media.

#### Acceptance Criteria

1. THE Footer SHALL render a 4-column grid layout on desktop and a 2-column grid on tablet, collapsing to single column on mobile.
2. THE Footer SHALL include columns for: Platform links, Company links, Social links, and a Newsletter signup form.
3. THE Newsletter signup form SHALL validate the email format client-side before submission.
4. IF an invalid email is entered in the newsletter form, THEN THE Footer SHALL display an inline validation error without submitting the form.
5. THE Footer SHALL render social media icons using Lucide icons (Twitter/X, LinkedIn, GitHub).
6. THE Footer SHALL display the copyright year dynamically using `{{ date('Y') }}`.

