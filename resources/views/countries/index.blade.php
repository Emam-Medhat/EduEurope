@extends('layouts.app')

@section('content')

{{-- ─────────────────────────────────────────────────────────────
     Countries Page — Modern SaaS Redesign
     Font: DM Sans (display) + DM Mono (stats)
     Aesthetic: Clean editorial grid, warm-neutral palette, crisp
────────────────────────────────────────────────────────────── --}}

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;1,9..40,400&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">

<style>
  /* ── Reset & Base ── */
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  .cp-root {
    --font-display: 'DM Sans', system-ui, sans-serif;
    --font-mono: 'DM Mono', monospace;

    --bg-page:   #F7F6F3;
    --bg-card:   #FFFFFF;
    --bg-hero:   #FDFCFA;
    --bg-badge:  #F0EDE7;
    --bg-input:  #FFFFFF;
    --bg-stat:   #F7F6F3;
    --bg-stat-hover: #F0EDE7;

    --text-primary:   #1A1916;
    --text-secondary: #6B6860;
    --text-tertiary:  #9A9890;
    --text-accent:    #C24E00;

    --border-subtle: rgba(26, 25, 22, 0.08);
    --border-card:   rgba(26, 25, 22, 0.10);
    --border-input:  rgba(26, 25, 22, 0.14);
    --border-focus:  #C24E00;

    --accent:        #C24E00;
    --accent-light:  #FFF0E8;
    --accent-mid:    #F5C9A8;

    --shadow-card:   0 1px 3px rgba(26,25,22,0.06), 0 4px 12px rgba(26,25,22,0.04);
    --shadow-hover:  0 4px 16px rgba(26,25,22,0.10), 0 12px 32px rgba(26,25,22,0.06);
    --shadow-input:  0 1px 2px rgba(26,25,22,0.04);

    --radius-sm:  6px;
    --radius-md:  10px;
    --radius-lg:  14px;
    --radius-xl:  20px;
    --radius-2xl: 28px;

    --transition: 200ms cubic-bezier(0.22, 1, 0.36, 1);

    font-family: var(--font-display);
    background: var(--bg-page);
    color: var(--text-primary);
    -webkit-font-smoothing: antialiased;
    min-height: 100vh;
  }

  /* ── Hero ── */
  .cp-hero {
    background: var(--bg-hero);
    border-bottom: 1px solid var(--border-subtle);
    padding: 72px 24px 64px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .cp-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
      radial-gradient(circle at 20% 50%, rgba(194, 78, 0, 0.06) 0%, transparent 50%),
      radial-gradient(circle at 80% 20%, rgba(194, 78, 0, 0.04) 0%, transparent 40%);
    pointer-events: none;
  }
  .cp-hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    background: var(--accent-light);
    color: var(--accent);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    border-radius: 100px;
    margin-bottom: 20px;
    border: 1px solid var(--accent-mid);
  }
  .cp-hero-eyebrow svg {
    width: 12px;
    height: 12px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.5;
    stroke-linecap: round;
    stroke-linejoin: round;
  }
  .cp-hero-title {
    font-size: clamp(36px, 6vw, 60px);
    font-weight: 700;
    line-height: 1.08;
    letter-spacing: -0.03em;
    color: var(--text-primary);
    max-width: 720px;
    margin: 0 auto 16px;
  }
  .cp-hero-title span {
    color: var(--accent);
  }
  .cp-hero-desc {
    font-size: 17px;
    font-weight: 400;
    color: var(--text-secondary);
    max-width: 480px;
    margin: 0 auto;
    line-height: 1.65;
  }

  /* ── Stats Bar ── */
  .cp-stats-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0;
    margin-top: 40px;
    background: var(--bg-card);
    border: 1px solid var(--border-card);
    border-radius: var(--radius-xl);
    padding: 0;
    max-width: 480px;
    margin-left: auto;
    margin-right: auto;
    overflow: hidden;
    box-shadow: var(--shadow-card);
  }
  .cp-stat-item {
    flex: 1;
    padding: 16px 20px;
    text-align: center;
    position: relative;
  }
  .cp-stat-item + .cp-stat-item::before {
    content: '';
    position: absolute;
    left: 0;
    top: 20%;
    bottom: 20%;
    width: 1px;
    background: var(--border-subtle);
  }
  .cp-stat-num {
    font-family: var(--font-mono);
    font-size: 22px;
    font-weight: 500;
    color: var(--text-primary);
    line-height: 1;
    margin-bottom: 4px;
  }
  .cp-stat-label {
    font-size: 11px;
    font-weight: 500;
    color: var(--text-tertiary);
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }

  /* ── Main Section ── */
  .cp-main {
    max-width: 1200px;
    margin: 0 auto;
    padding: 48px 24px 80px;
  }

  /* ── Toolbar ── */
  .cp-toolbar {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 32px;
    flex-wrap: wrap;
  }
  .cp-search-wrap {
    position: relative;
    flex: 1;
    min-width: 240px;
    max-width: 400px;
  }
  .cp-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 16px;
    height: 16px;
    stroke: var(--text-tertiary);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    pointer-events: none;
    transition: stroke var(--transition);
  }
  .cp-search-input {
    width: 100%;
    height: 42px;
    padding: 0 14px 0 40px;
    font-family: var(--font-display);
    font-size: 14px;
    font-weight: 400;
    color: var(--text-primary);
    background: var(--bg-input);
    border: 1px solid var(--border-input);
    border-radius: var(--radius-md);
    outline: none;
    transition: border-color var(--transition), box-shadow var(--transition);
    box-shadow: var(--shadow-input);
  }
  .cp-search-input::placeholder { color: var(--text-tertiary); }
  .cp-search-input:focus {
    border-color: var(--border-focus);
    box-shadow: 0 0 0 3px rgba(194, 78, 0, 0.12);
  }
  .cp-search-wrap:focus-within .cp-search-icon {
    stroke: var(--accent);
  }

  .cp-count-badge {
    font-family: var(--font-mono);
    font-size: 12px;
    font-weight: 500;
    color: var(--text-secondary);
    background: var(--bg-badge);
    border: 1px solid var(--border-subtle);
    border-radius: 100px;
    padding: 4px 10px;
    white-space: nowrap;
  }

  /* ── Section header ── */
  .cp-section-header {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border-subtle);
  }
  .cp-section-title {
    font-size: 13px;
    font-weight: 600;
    color: var(--text-secondary);
    letter-spacing: 0.06em;
    text-transform: uppercase;
  }
  .cp-section-count {
    font-family: var(--font-mono);
    font-size: 12px;
    color: var(--text-tertiary);
  }

  /* ── Cards Grid ── */
  .cp-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 16px;
  }

  /* ── Card ── */
  .cp-card {
    background: var(--bg-card);
    border: 1px solid var(--border-card);
    border-radius: var(--radius-xl);
    overflow: hidden;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    box-shadow: var(--shadow-card);
    transition: transform var(--transition), box-shadow var(--transition), border-color var(--transition);
    will-change: transform;
  }
  .cp-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-hover);
    border-color: var(--border-input);
  }

  /* Flag image area */
  .cp-card-flag {
    width: 100%;
    height: 130px;
    overflow: hidden;
    position: relative;
    background: var(--bg-stat);
  }
  .cp-card-flag img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 400ms cubic-bezier(0.22, 1, 0.36, 1);
  }
  .cp-card:hover .cp-card-flag img {
    transform: scale(1.06);
  }
  .cp-card-flag-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(26,25,22,0.45) 0%, transparent 55%);
  }
  .cp-card-flag-region {
    position: absolute;
    bottom: 10px;
    left: 12px;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: rgba(255,255,255,0.92);
    background: rgba(26,25,22,0.28);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    padding: 3px 8px;
    border-radius: 100px;
    border: 0.5px solid rgba(255,255,255,0.15);
  }

  /* Card body */
  .cp-card-body {
    padding: 16px;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .cp-card-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
  }
  .cp-card-name {
    font-size: 16px;
    font-weight: 600;
    color: var(--text-primary);
    line-height: 1.3;
    letter-spacing: -0.01em;
    transition: color var(--transition);
  }
  .cp-card:hover .cp-card-name {
    color: var(--accent);
  }
  .cp-card-arrow {
    flex-shrink: 0;
    width: 20px;
    height: 20px;
    margin-top: 2px;
    stroke: var(--text-tertiary);
    fill: none;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
    transition: stroke var(--transition), transform var(--transition);
  }
  .cp-card:hover .cp-card-arrow {
    stroke: var(--accent);
    transform: translate(2px, -2px);
  }

  /* Stats row */
  .cp-card-stats {
    display: flex;
    gap: 8px;
  }
  .cp-card-stat {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 3px;
    background: var(--bg-stat);
    border-radius: var(--radius-md);
    padding: 10px 12px;
    border: 1px solid var(--border-subtle);
    transition: background var(--transition);
  }
  .cp-card:hover .cp-card-stat {
    background: var(--bg-stat-hover);
  }
  .cp-card-stat-label {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    color: var(--text-tertiary);
  }
  .cp-card-stat-label svg {
    width: 11px;
    height: 11px;
    stroke: currentColor;
    fill: none;
    stroke-width: 2.2;
    stroke-linecap: round;
    stroke-linejoin: round;
  }
  .cp-card-stat-value {
    font-family: var(--font-mono);
    font-size: 18px;
    font-weight: 500;
    color: var(--text-primary);
    line-height: 1;
  }

  /* ── Empty State ── */
  .cp-empty {
    display: none;
    grid-column: 1 / -1;
    text-align: center;
    padding: 80px 24px;
  }
  .cp-empty.visible { display: block; }
  .cp-empty-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 20px;
    stroke: var(--text-tertiary);
    fill: none;
    stroke-width: 1.5;
    stroke-linecap: round;
    stroke-linejoin: round;
  }
  .cp-empty-title {
    font-size: 18px;
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 8px;
    letter-spacing: -0.01em;
  }
  .cp-empty-desc {
    font-size: 14px;
    color: var(--text-secondary);
    margin-bottom: 24px;
    line-height: 1.6;
  }
  .cp-empty-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 10px 20px;
    background: var(--accent);
    color: #FFFFFF;
    font-family: var(--font-display);
    font-size: 14px;
    font-weight: 500;
    border: none;
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: opacity var(--transition), transform var(--transition);
  }
  .cp-empty-btn:hover { opacity: 0.88; transform: translateY(-1px); }
  .cp-empty-btn:active { transform: translateY(0); }

  /* ── Responsive ── */
  @media (max-width: 640px) {
    .cp-hero { padding: 48px 20px 48px; }
    .cp-hero-title { font-size: 32px; letter-spacing: -0.02em; }
    .cp-hero-desc { font-size: 15px; }
    .cp-stats-bar { max-width: 100%; }
    .cp-main { padding: 32px 16px 60px; }
    .cp-toolbar { flex-direction: column; align-items: stretch; }
    .cp-search-wrap { max-width: 100%; }
    .cp-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
    .cp-card-flag { height: 100px; }
    .cp-card-body { padding: 12px; gap: 10px; }
    .cp-card-name { font-size: 14px; }
    .cp-card-stat { padding: 8px 10px; }
    .cp-card-stat-value { font-size: 16px; }
  }
  @media (max-width: 400px) {
    .cp-grid { grid-template-columns: 1fr; }
  }
</style>

<div class="cp-root">

  {{-- ── HERO ── --}}
  <section class="cp-hero">
    <div class="cp-hero-eyebrow">
      <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
      {{ \App\Helpers\TranslationHelper::translate('countries.subtitle') }}
    </div>

    <h1 class="cp-hero-title">
      {{ \App\Helpers\TranslationHelper::translate('countries.title') }}
    </h1>

    <p class="cp-hero-desc">
      {{ \App\Helpers\TranslationHelper::translate('countries.description') }}
    </p>

    {{-- Stats Bar --}}
    <div class="cp-stats-bar" style="margin-top: 40px;">
      <div class="cp-stat-item">
        <div class="cp-stat-num" id="heroTotalCountries">{{ $countries->count() }}</div>
        <div class="cp-stat-label">{{ \App\Helpers\TranslationHelper::translate('common.countries') ?? 'Countries' }}</div>
      </div>
      <div class="cp-stat-item">
        <div class="cp-stat-num">{{ $countries->sum('universities_count') }}</div>
        <div class="cp-stat-label">{{ \App\Helpers\TranslationHelper::translate('navbar.universities') }}</div>
      </div>
      <div class="cp-stat-item">
        <div class="cp-stat-num">{{ $countries->sum('scholarships_count') }}</div>
        <div class="cp-stat-label">{{ \App\Helpers\TranslationHelper::translate('navbar.scholarships') }}</div>
      </div>
    </div>
  </section>

  {{-- ── MAIN ── --}}
  <main class="cp-main">

    {{-- Toolbar --}}
    <div class="cp-toolbar">
      <div class="cp-search-wrap">
        <svg class="cp-search-icon" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"/>
          <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <input
          type="search"
          id="countrySearch"
          class="cp-search-input"
          placeholder="{{ \App\Helpers\TranslationHelper::translate('countries.search_placeholder') }}"
          autocomplete="off"
          spellcheck="false"
        />
      </div>
      <span class="cp-count-badge" id="resultCount">
        {{ $countries->count() }} {{ \App\Helpers\TranslationHelper::translate('common.results') ?? 'results' }}
      </span>
    </div>

    {{-- Section Header --}}
    <div class="cp-section-header">
      <span class="cp-section-title">
        {{ \App\Helpers\TranslationHelper::translate('common.all_countries') ?? 'All Countries' }}
      </span>
      <span class="cp-section-count" id="sectionCount">{{ $countries->count() }}</span>
    </div>

    {{-- Grid --}}
    <div class="cp-grid" id="countriesGrid">

      @foreach($countries as $country)
      <a href="/countries/{{ $country->slug }}" class="cp-card" data-name="{{ strtolower(app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en) }}">

        {{-- Flag --}}
        <div class="cp-card-flag">
          <img
            src="{{ $country->flag_url }}"
            alt="{{ $country->name_en }} flag"
            loading="lazy"
          />
          <div class="cp-card-flag-overlay"></div>
          @if($country->region)
          <span class="cp-card-flag-region">{{ $country->region }}</span>
          @endif
        </div>

        {{-- Body --}}
        <div class="cp-card-body">
          <div class="cp-card-head">
            <h3 class="cp-card-name">
              {{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }}
            </h3>
            <svg class="cp-card-arrow" viewBox="0 0 24 24">
              <line x1="7" y1="17" x2="17" y2="7"/>
              <polyline points="7 7 17 7 17 17"/>
            </svg>
          </div>

          <div class="cp-card-stats">
            {{-- Universities --}}
            <div class="cp-card-stat">
              <div class="cp-card-stat-label">
                <svg viewBox="0 0 24 24">
                  <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                  <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
                {{ \App\Helpers\TranslationHelper::translate('navbar.universities') }}
              </div>
              <div class="cp-card-stat-value">{{ $country->universities_count ?? 0 }}</div>
            </div>

            {{-- Scholarships --}}
            <div class="cp-card-stat">
              <div class="cp-card-stat-label">
                <svg viewBox="0 0 24 24">
                  <circle cx="12" cy="8" r="6"/>
                  <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>
                </svg>
                {{ \App\Helpers\TranslationHelper::translate('navbar.scholarships') }}
              </div>
              <div class="cp-card-stat-value">{{ $country->scholarships_count ?? 0 }}</div>
            </div>
          </div>
        </div>

      </a>
      @endforeach

      {{-- Empty State --}}
      <div class="cp-empty" id="emptyState">
        <svg class="cp-empty-icon" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8"/>
          <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <h3 class="cp-empty-title">{{ \App\Helpers\TranslationHelper::translate('countries.no_results') }}</h3>
        <p class="cp-empty-desc">{{ \App\Helpers\TranslationHelper::translate('countries.no_results_description') }}</p>
        <button class="cp-empty-btn" id="clearSearchBtn">
          {{ \App\Helpers\TranslationHelper::translate('countries.clear_search') }}
        </button>
      </div>

    </div>
  </main>

</div>

<script>
(function () {
  const input     = document.getElementById('countrySearch');
  const cards     = Array.from(document.querySelectorAll('#countriesGrid .cp-card'));
  const empty     = document.getElementById('emptyState');
  const countBadge = document.getElementById('resultCount');
  const sectionCount = document.getElementById('sectionCount');
  const clearBtn  = document.getElementById('clearSearchBtn');
  const suffix    = '{{ \App\Helpers\TranslationHelper::translate("common.results") ?? "results" }}';

  function updateCount(n) {
    if (countBadge)    countBadge.textContent   = n + ' ' + suffix;
    if (sectionCount)  sectionCount.textContent  = n;
  }

  function doSearch(term) {
    let visible = 0;
    cards.forEach(card => {
      const name = card.dataset.name || '';
      const show = name.includes(term.toLowerCase().trim());
      card.style.display = show ? '' : 'none';
      if (show) visible++;
    });
    if (empty) empty.classList.toggle('visible', visible === 0);
    updateCount(visible);
  }

  if (input) {
    input.addEventListener('input', e => doSearch(e.target.value));
  }

  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      if (input) { input.value = ''; input.focus(); }
      doSearch('');
    });
  }

  updateCount(cards.length);
})();
</script>

@endsection