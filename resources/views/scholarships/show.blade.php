@extends('layouts.app')

@section('content')

<!-- {{-- ─── Language Bar ─── --}}
@if(app()->getLocale() !== 'ar' && request()->get('locale') !== 'ar')
<div class="lang-bar lang-bar--en">
    <div class="lang-bar__inner">
        <span class="lang-bar__label">🇸🇦 عرض باللغة العربية</span>
        <a href="{{ request()->fullUrlWithQuery(['locale' => 'ar']) }}" class="lang-bar__btn">العربية</a>
    </div>
</div>
@else
<div class="lang-bar lang-bar--ar">
    <div class="lang-bar__inner">
        <span class="lang-bar__label">🇬🇧 View in English</span>
        <a href="{{ request()->fullUrlWithQuery(['locale' => 'en']) }}" class="lang-bar__btn">English</a>
    </div>
</div>
@endif -->

<div class="sd" {{ app()->getLocale() == 'ar' ? 'dir="rtl"' : '' }}>

    {{-- ═══════════════════════════════════ HERO ═══════════════════════════════════ --}}
    <header class="sd-hero">
        <div class="sd-hero__noise"></div>
        <div class="sd-hero__grid-lines"></div>

        {{-- Scholarship Image --}}
        @if($scholarship->image_url)
        <div class="sd-hero__image">
            <img src="{{ asset($scholarship->image_url) }}" alt="{{ app()->getLocale() == 'ar' && $scholarship->title_ar ? $scholarship->title_ar : $scholarship->title }}" />
        </div>
        @endif

        <div class="sd-container">
            {{-- Back --}}
            <a href="/scholarships{{ app()->getLocale() == 'ar' ? '?locale=ar' : '' }}" class="sd-back">
                <span class="sd-back__icon"><svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 12H5M5 12l7-7M5 12l7 7"/></svg></span>
                <span>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.back_to_all_scholarships') }}</span>
            </a>

            {{-- Badges --}}
            <div class="sd-badges">
                <span class="sd-badge sd-badge--accent">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.premium_opportunity') }}</span>

                <span class="sd-badge {{ $scholarship->funding_type == 'full' ? 'sd-badge--green' : ($scholarship->funding_type == 'partial' ? 'sd-badge--amber' : 'sd-badge--muted') }}">
                    @if($scholarship->funding_type == 'full')
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
                        {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.fully_funded') }}
                    @elseif($scholarship->funding_type == 'partial')
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.partially_funded') }}
                    @else
                        {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.self_funded') }}
                    @endif
                </span>

                @if($scholarship->is_verified)
                <span class="sd-badge sd-badge--blue">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 14.4l-4.8 2.5.9-5.4L4.2 7.7l5.4-.8z"/></svg>
                    {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.verified_scholarship') }}
                </span>
                @endif
            </div>

            {{-- Title --}}
            <h1 class="sd-hero__title">
                {{ app()->getLocale() == 'ar' && $scholarship->title_ar ? $scholarship->title_ar : $scholarship->title }}
            </h1>

            {{-- Meta row --}}
            <div class="sd-hero__meta">
                <div class="sd-meta-item">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 10h-9V3M3 10v11h7v-5h4v5h7V10M2 10l10-9 10 9"/></svg>
                    {{ $scholarship->university->name_en ?? $scholarship->provider_name }}
                </div>
                <div class="sd-meta-divider"></div>
                <div class="sd-meta-item">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="11" r="3"/><path d="M12 2C7.03 2 3 6.03 3 11c0 5.25 7.5 12 9 12s9-6.75 9-12c0-4.97-4.03-9-9-9z"/></svg>
                    {{ app()->getLocale() == 'ar' && $scholarship->country->name_ar ? $scholarship->country->name_ar : $scholarship->country->name_en }}
                </div>
                @if($scholarship->application_deadline)
                <div class="sd-meta-divider"></div>
                <div class="sd-meta-item {{ \Carbon\Carbon::parse($scholarship->application_deadline)->diffInDays(now()) <= 30 ? 'sd-meta-item--urgent' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    @if(\Carbon\Carbon::parse($scholarship->application_deadline)->diffInDays(now()) <= 30)
                        {{ \Carbon\Carbon::parse($scholarship->application_deadline)->diffInDays(now()) }} {{ \App\Helpers\TranslationHelper::translate('dates.days_left') }}
                    @else
                        {{ \Carbon\Carbon::parse($scholarship->application_deadline)->format('M d, Y') }}
                    @endif
                </div>
                @endif
            </div>
        </div>

        {{-- Hero bottom curve --}}
        <div class="sd-hero__curve">
            <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0,60 C360,0 1080,0 1440,60 L1440,60 L0,60 Z" fill="var(--sd-bg)"/>
            </svg>
        </div>
    </header>

    {{-- ═══════════════════════════════════ BODY ═══════════════════════════════════ --}}
    <main class="sd-container sd-layout" x-data="{ tab: 'overview' }">

        {{-- ─── Left column ─── --}}
        <div class="sd-content">

            {{-- Tab nav --}}
            <nav class="sd-tabs" role="tablist">
                @foreach([
                    ['id'=>'overview',     'label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.about_this_scholarship'), 'icon'=>'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ['id'=>'benefits',     'label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.financial_benefits'),      'icon'=>'M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7'],
                    ['id'=>'eligibility',  'label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.eligibility_criteria'),    'icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                    ['id'=>'process',      'label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.application_process'),     'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4'],
                ] as $t)
                <button
                    class="sd-tab"
                    :class="tab === '{{ $t['id'] }}' && 'sd-tab--active'"
                    @click="tab = '{{ $t['id'] }}'"
                    role="tab"
                    :aria-selected="tab === '{{ $t['id'] }}'"
                >
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="{{ $t['icon'] }}"/></svg>
                    <span>{{ $t['label'] }}</span>
                </button>
                @endforeach
            </nav>

            {{-- ── OVERVIEW ── --}}
            <div x-show="tab === 'overview'" x-transition:enter="sd-fade-in" class="sd-panel">
                <div class="sd-section-header">
                    <div class="sd-section-icon sd-section-icon--blue">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </div>
                    <h2>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.about_this_scholarship') }}</h2>
                </div>

                <div class="sd-prose">
                    {!! (app()->getLocale() == 'ar' && $scholarship->description_ar) ? $scholarship->description_ar : ($scholarship->description ?? \App\Helpers\TranslationHelper::translate('scholarship_detail.description_coming_soon')) !!}
                </div>

                <div class="sd-stats-grid">
                    @foreach([
                        ['label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.degree_level'), 'val'=> $scholarship->degree->name ?? 'Postgraduate', 'icon'=>'M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z', 'color'=>'blue'],
                        ['label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.location'),     'val'=> $scholarship->country->name_en ?? 'N/A', 'icon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'color'=>'green'],
                        ['label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.funding_type'), 'val'=> ucfirst($scholarship->funding_type), 'icon'=>'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z', 'color'=>'amber'],
                        ['label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.duration'),     'val'=> ($scholarship->duration_months ?? 'N/A').' Mo.', 'icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color'=>'purple'],
                    ] as $s)
                    <div class="sd-stat sd-stat--{{ $s['color'] }}">
                        <div class="sd-stat__icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="{{ $s['icon'] }}"/></svg>
                        </div>
                        <div class="sd-stat__label">{{ $s['label'] }}</div>
                        <div class="sd-stat__val">{{ $s['val'] }}</div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- ── BENEFITS ── --}}
            <div x-show="tab === 'benefits'" x-transition:enter="sd-fade-in" class="sd-panel">
                <div class="sd-section-header">
                    <div class="sd-section-icon sd-section-icon--green">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg>
                    </div>
                    <h2>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.financial_benefits') }}</h2>
                </div>

                <div class="sd-benefits-grid">
                    @if($scholarship->covers_tuition)
                    <div class="sd-benefit sd-benefit--green">
                        <div class="sd-benefit__icon">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h4>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.tuition_fees') }}</h4>
                            <p>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.tuition_covered') }}</p>
                        </div>
                    </div>
                    @endif

                    @if($scholarship->covers_living)
                    <div class="sd-benefit sd-benefit--blue">
                        <div class="sd-benefit__icon">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                        </div>
                        <div>
                            <h4>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.living_expenses') }}</h4>
                            <p>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.living_covered') }}</p>
                        </div>
                    </div>
                    @endif

                    @if($scholarship->covers_airfare)
                    <div class="sd-benefit sd-benefit--purple">
                        <div class="sd-benefit__icon">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M21 16v-2l-8-5V3.5A1.5 1.5 0 0011.5 2 1.5 1.5 0 0010 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                        </div>
                        <div>
                            <h4>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.travel_costs') }}</h4>
                            <p>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.airfare_covered') }}</p>
                        </div>
                    </div>
                    @endif

                    @if($scholarship->monthly_stipend)
                    <div class="sd-benefit sd-benefit--amber">
                        <div class="sd-benefit__icon">
                            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 00-4 0v2M12 12v4M10 14h4"/></svg>
                        </div>
                        <div>
                            <h4>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.monthly_stipend') }}</h4>
                            <p>€{{ number_format($scholarship->monthly_stipend) }} / {{ \App\Helpers\TranslationHelper::translate('dates.month') }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                @if($scholarship->total_value)
                <div class="sd-total-value">
                    <span class="sd-total-value__label">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.total_value') }}</span>
                    <span class="sd-total-value__amount">€{{ number_format($scholarship->total_value) }}</span>
                </div>
                @endif
            </div>

            {{-- ── ELIGIBILITY ── --}}
            <div x-show="tab === 'eligibility'" x-transition:enter="sd-fade-in" class="sd-panel">
                <div class="sd-section-header">
                    <div class="sd-section-icon sd-section-icon--orange">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
                    </div>
                    <h2>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.eligibility_criteria') }}</h2>
                </div>

                <div class="sd-req-list">
                    @foreach([
                        ['label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.age_requirement'),  'val'=> ($scholarship->age_min && $scholarship->age_max) ? $scholarship->age_min.' - '.$scholarship->age_max.' '.\App\Helpers\TranslationHelper::translate('dates.years') : \App\Helpers\TranslationHelper::translate('scholarship_detail.no_age_restriction'), 'icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'color'=>'blue'],
                        ['label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.education_level'),  'val'=> $scholarship->degree->name ?? 'Postgraduate', 'icon'=>'M12 14l9-5-9-5-9 5 9 5zm0 7v-7', 'color'=>'green'],
                        ['label'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.minimum_gpa'),     'val'=> $scholarship->gpa_minimum ? $scholarship->gpa_minimum.'/4.0' : 'N/A', 'icon'=>'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6', 'color'=>'purple'],
                    ] as $r)
                    <div class="sd-req sd-req--{{ $r['color'] }}">
                        <div class="sd-req__icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="{{ $r['icon'] }}"/></svg>
                        </div>
                        <div>
                            <div class="sd-req__label">{{ $r['label'] }}</div>
                            <div class="sd-req__val">{{ $r['val'] }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Language box --}}
                <div class="sd-lang-box">
                    <div class="sd-lang-box__header">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
                        <h4>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.language_requirements') }}</h4>
                    </div>
                    <div class="sd-lang-chips">
                        <div class="sd-lang-chip {{ $scholarship->english_required ? 'sd-lang-chip--on' : 'sd-lang-chip--off' }}">
                            <span class="sd-lang-chip__dot"></span>
                            English {{ $scholarship->english_required ? 'Required' : 'Not Required' }}
                        </div>
                        @if($scholarship->ielts_minimum)
                        <div class="sd-lang-chip sd-lang-chip--score">
                            IELTS &nbsp;<strong>{{ $scholarship->ielts_minimum }}</strong>
                        </div>
                        @endif
                        @if($scholarship->toefl_minimum)
                        <div class="sd-lang-chip sd-lang-chip--score">
                            TOEFL &nbsp;<strong>{{ $scholarship->toefl_minimum }}</strong>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ── PROCESS ── --}}
            <div x-show="tab === 'process'" x-transition:enter="sd-fade-in" class="sd-panel">
                <div class="sd-section-header">
                    <div class="sd-section-icon sd-section-icon--indigo">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                    <h2>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.application_process') }}</h2>
                </div>

                <ol class="sd-steps">
                    @foreach([
                        ['title'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.step_1'), 'desc'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.step_1_description')],
                        ['title'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.step_2'), 'desc'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.step_2_description')],
                        ['title'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.step_3'), 'desc'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.step_3_description')],
                        ['title'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.step_4'), 'desc'=> \App\Helpers\TranslationHelper::translate('scholarship_detail.step_4_description'), 'last'=>true],
                    ] as $i => $step)
                    <li class="sd-step {{ isset($step['last']) ? 'sd-step--last' : '' }}">
                        <div class="sd-step__num">{{ isset($step['last']) ? '✓' : $i+1 }}</div>
                        <div class="sd-step__body">
                            <h4>{{ $step['title'] }}</h4>
                            <p>{{ $step['desc'] }}</p>
                        </div>
                    </li>
                    @endforeach
                </ol>
            </div>
        </div>

        {{-- ─── Sidebar ─── --}}
        <aside class="sd-sidebar">

            {{-- Key Info Card --}}
            <div class="sd-card sd-card--key">
                <p class="sd-card__eyebrow">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.key_information') }}
                </p>

                <dl class="sd-info-list">
                    <div class="sd-info-row">
                        <dt>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.degree_level') }}</dt>
                        <dd>{{ $scholarship->degree->name ?? 'Postgraduate' }}</dd>
                    </div>
                    <div class="sd-info-row">
                        <dt>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.location') }}</dt>
                        <dd>{{ $scholarship->country->name_en ?? 'Global' }}</dd>
                    </div>
                    <div class="sd-info-row">
                        <dt>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.funding_type') }}</dt>
                        <dd class="{{ $scholarship->funding_type == 'full' ? 'sd-text--green' : 'sd-text--amber' }} sd-text--cap">{{ $scholarship->funding_type }}</dd>
                    </div>
                </dl>

                <a href="{{ $scholarship->application_link }}" target="_blank" class="sd-btn sd-btn--primary">
                    {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.apply_now') }}
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>

                <button onclick="toggleBookmark({{ $scholarship->id }})" class="sd-btn sd-btn--ghost">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/></svg>
                    {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.save_scholarship') }}
                </button>
            </div>

            {{-- Deadline Card --}}
            @if($scholarship->application_deadline)
            @php
                $daysLeft = \Carbon\Carbon::parse($scholarship->application_deadline)->diffInDays(now());
                $pct = max(0, min(100, ((90 - $daysLeft) / 90) * 100));
            @endphp
            <div class="sd-card sd-card--deadline">
                <div class="sd-deadline__icon">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h4>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.deadline_countdown') }}</h4>

                <div class="sd-deadline__track">
                    <div class="sd-deadline__labels">
                        <span>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.time_remaining') }}</span>
                        <span class="sd-deadline__days">{{ $daysLeft }} days</span>
                    </div>
                    <div class="sd-deadline__bar"><div class="sd-deadline__fill" style="width:{{ $pct }}%"></div></div>
                </div>

                <div class="sd-deadline__date">
                    <span class="sd-deadline__date-label">Closing</span>
                    <span class="sd-deadline__date-val">{{ \Carbon\Carbon::parse($scholarship->application_deadline)->format('F j, Y') }}</span>
                </div>
            </div>
            @endif

            {{-- Trust --}}
            <div class="sd-card sd-card--trust">
                <p class="sd-card__eyebrow">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.trust_indicators') }}</p>

                @if($scholarship->is_verified)
                <div class="sd-trust-item sd-trust-item--green">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <div>
                        <strong>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.verified_scholarship') }}</strong>
                        <p>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.verified_description') }}</p>
                    </div>
                </div>
                @endif

                <div class="sd-trust-item sd-trust-item--blue">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <div>
                        <strong>Official Portal</strong>
                        <p>Links to the university's official application page.</p>
                    </div>
                </div>
            </div>

        </aside>
    </main>
</div>

{{-- ═══════════════════════ STYLES ═══════════════════════ --}}
<style>
/* ─── Tokens ─── */
:root {
    --sd-bg:          #f8f7f4;
    --sd-surface:     #ffffff;
    --sd-border:      rgba(0,0,0,.08);
    --sd-text:        #1a1916;
    --sd-muted:       #6b6b65;
    --sd-hero-bg:     #0f0e0c;
    --sd-accent:      #d4522a;
    --sd-blue:        #2563eb;
    --sd-green:       #16a34a;
    --sd-amber:       #d97706;
    --sd-purple:      #7c3aed;
    --sd-indigo:      #4338ca;
    --sd-orange:      #ea580c;
    --sd-font:        'DM Sans', system-ui, sans-serif;
    --sd-font-display:'DM Serif Display', Georgia, serif;
    --sd-radius:      16px;
    --sd-radius-lg:   24px;
    --sd-radius-xl:   32px;
    --sd-shadow:      0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.06);
    --sd-shadow-md:   0 2px 8px rgba(0,0,0,.08), 0 12px 40px rgba(0,0,0,.08);
}

/* ─── Base ─── */
.sd { background: var(--sd-bg); font-family: var(--sd-font); color: var(--sd-text); min-height: 100vh; }
.sd *, .sd *::before, .sd *::after { box-sizing: border-box; }

/* ─── Lang bar ─── */
.lang-bar { border-bottom: 1px solid var(--sd-border); }
.lang-bar--en { background: #eff6ff; }
.lang-bar--ar { background: #f0fdf4; }
.lang-bar__inner { max-width: 1240px; margin: 0 auto; padding: 10px 24px; display: flex; align-items: center; gap: 12px; }
.lang-bar__label { font-size: 13px; color: var(--sd-muted); }
.lang-bar__btn { padding: 5px 16px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; color: #fff; }
.lang-bar--en .lang-bar__btn { background: #2563eb; }
.lang-bar--ar .lang-bar__btn { background: #16a34a; }

/* ─── Hero ─── */
.sd-hero {
    position: relative;
    background: var(--sd-hero-bg);
    color: #fff;
    padding: 56px 0 96px;
    overflow: hidden;
}
.sd-hero__noise {
    position: absolute; inset: 0; opacity: .035;
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    background-size: 256px 256px;
}
.sd-hero__grid-lines {
    position: absolute; inset: 0; opacity: .04;
    background-image: linear-gradient(#fff 1px,transparent 1px),linear-gradient(90deg,#fff 1px,transparent 1px);
    background-size: 60px 60px;
}
.sd-hero__curve { position: absolute; bottom: -1px; left: 0; right: 0; height: 60px; }
.sd-hero__curve svg { width: 100%; height: 100%; display: block; }

/* ─── Container ─── */
.sd-container { max-width: 1240px; margin: 0 auto; padding: 0 24px; }

/* ─── Back link ─── */
.sd-back {
    display: inline-flex; align-items: center; gap: 10px;
    color: rgba(255,255,255,.5); text-decoration: none;
    font-size: 11px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
    margin-bottom: 36px; transition: color .2s;
}
.sd-back:hover { color: #fff; }
.sd-back__icon {
    width: 32px; height: 32px; border-radius: 50%;
    border: 1px solid rgba(255,255,255,.12);
    display: flex; align-items: center; justify-content: center;
    transition: background .2s, border-color .2s;
}
.sd-back:hover .sd-back__icon { background: var(--sd-accent); border-color: var(--sd-accent); }

/* ─── Badges ─── */
.sd-badges { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px; }
.sd-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 12px; border-radius: 99px;
    font-size: 10px; font-weight: 800; letter-spacing: .1em; text-transform: uppercase;
    border: 1px solid transparent;
}
.sd-badge--accent  { background: rgba(212,82,42,.18); border-color: rgba(212,82,42,.3); color: #f87451; }
.sd-badge--green   { background: rgba(22,163,74,.15);  border-color: rgba(22,163,74,.25);  color: #4ade80; }
.sd-badge--amber   { background: rgba(217,119,6,.15);  border-color: rgba(217,119,6,.25);  color: #fbbf24; }
.sd-badge--muted   { background: rgba(255,255,255,.08); border-color: rgba(255,255,255,.12); color: rgba(255,255,255,.6); }
.sd-badge--blue    { background: rgba(37,99,235,.2);   border-color: rgba(37,99,235,.3);   color: #93c5fd; }

/* ─── Hero title ─── */
.sd-hero__title {
    font-family: var(--sd-font-display);
    font-size: clamp(2rem, 5vw, 3.5rem);
    font-weight: 400;
    line-height: 1.1;
    letter-spacing: -.02em;
    max-width: 840px;
    margin: 0 0 28px;
    color: #fff;
}

/* ─── Hero image ─── */
.sd-hero__image {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 0;
    overflow: hidden;
    background: linear-gradient(135deg, #1e293b, #0f172a);
}
.sd-hero__image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}
.sd-hero__noise, .sd-hero__grid-lines { z-index: 1; }
.sd-container { position: relative; z-index: 10; }

/* ─── Meta ─── */
.sd-hero__meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
.sd-meta-item { display: flex; align-items: center; gap: 7px; font-size: 14px; font-weight: 500; color: rgba(255,255,255,.55); }
.sd-meta-item--urgent { color: #f87171 !important; font-weight: 700; }
.sd-meta-divider { width: 1px; height: 14px; background: rgba(255,255,255,.15); margin: 0 4px; }

/* ─── Layout ─── */
.sd-layout { display: grid; grid-template-columns: 1fr 360px; gap: 32px; align-items: start; padding-top: 48px; padding-bottom: 80px; }
@media(max-width: 1024px) { .sd-layout { grid-template-columns: 1fr; } }

/* ─── Tabs ─── */
.sd-tabs {
    display: flex; gap: 4px; flex-wrap: wrap;
    background: var(--sd-surface); border: 1px solid var(--sd-border);
    border-radius: var(--sd-radius-lg); padding: 6px;
    margin-bottom: 24px;
    box-shadow: var(--sd-shadow);
}
.sd-tab {
    display: flex; align-items: center; gap: 7px;
    padding: 9px 16px; border-radius: 12px;
    font-size: 13px; font-weight: 600; color: var(--sd-muted);
    background: none; border: none; cursor: pointer;
    transition: background .15s, color .15s;
    white-space: nowrap;
}
.sd-tab:hover { background: var(--sd-bg); color: var(--sd-text); }
.sd-tab--active { background: #E8820C !important; color: #fff !important; }

/* ─── Panel ─── */
.sd-panel {
    background: var(--sd-surface);
    border: 1px solid var(--sd-border);
    border-radius: var(--sd-radius-xl);
    padding: 40px;
    box-shadow: var(--sd-shadow);
}
@media(max-width:640px){ .sd-panel { padding: 24px; } }
.sd-fade-in { animation: sdFade .25s ease; }
@keyframes sdFade { from { opacity:0; transform:translateY(6px); } to { opacity:1; transform:translateY(0); } }

/* ─── Section header ─── */
.sd-section-header { display: flex; align-items: center; gap: 14px; margin-bottom: 28px; }
.sd-section-header h2 { font-size: 1.35rem; font-weight: 700; color: var(--sd-text); margin: 0; }
.sd-section-icon {
    width: 42px; height: 42px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.sd-section-icon--blue   { background: #eff6ff; color: var(--sd-blue); }
.sd-section-icon--green  { background: #f0fdf4; color: var(--sd-green); }
.sd-section-icon--orange { background: #fff7ed; color: var(--sd-orange); }
.sd-section-icon--indigo { background: #eef2ff; color: var(--sd-indigo); }
.sd-section-icon--purple { background: #f5f3ff; color: var(--sd-purple); }

/* ─── Prose ─── */
.sd-prose { font-size: 15px; line-height: 1.8; color: var(--sd-muted); margin-bottom: 32px; }
.sd-prose p { margin: 0 0 1em; }

/* ─── Stats grid ─── */
.sd-stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px,1fr)); gap: 12px; margin-top: 32px; border-top: 1px solid var(--sd-border); padding-top: 28px; }
.sd-stat {
    padding: 18px; border-radius: var(--sd-radius);
    border: 1px solid var(--sd-border);
    background: var(--sd-bg);
    transition: box-shadow .2s;
    text-align: center;
}
.sd-stat:hover { box-shadow: var(--sd-shadow-md); }
.sd-stat__icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; }
.sd-stat--blue   .sd-stat__icon { background: #eff6ff; color: var(--sd-blue); }
.sd-stat--green  .sd-stat__icon { background: #f0fdf4; color: var(--sd-green); }
.sd-stat--amber  .sd-stat__icon { background: #fffbeb; color: var(--sd-amber); }
.sd-stat--purple .sd-stat__icon { background: #f5f3ff; color: var(--sd-purple); }
.sd-stat__label { font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #a8a8a0; margin-bottom: 4px; }
.sd-stat__val   { font-size: 14px; font-weight: 700; color: var(--sd-text); }

/* ─── Benefits ─── */
.sd-benefits-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px,1fr)); gap: 14px; }
.sd-benefit {
    display: flex; gap: 16px; align-items: flex-start;
    padding: 20px; border-radius: var(--sd-radius);
    border: 1px solid var(--sd-border);
    transition: box-shadow .2s;
}
.sd-benefit:hover { box-shadow: var(--sd-shadow-md); background: var(--sd-surface); }
.sd-benefit h4 { font-size: 14px; font-weight: 700; margin: 0 0 4px; color: var(--sd-text); }
.sd-benefit p  { font-size: 13px; color: var(--sd-muted); margin: 0; line-height: 1.6; }
.sd-benefit__icon { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.sd-benefit--green  { background: #f0fdf4; } .sd-benefit--green  .sd-benefit__icon { background: #dcfce7; color: var(--sd-green); }
.sd-benefit--blue   { background: #eff6ff; } .sd-benefit--blue   .sd-benefit__icon { background: #dbeafe; color: var(--sd-blue); }
.sd-benefit--purple { background: #f5f3ff; } .sd-benefit--purple .sd-benefit__icon { background: #ede9fe; color: var(--sd-purple); }
.sd-benefit--amber  { background: #fffbeb; } .sd-benefit--amber  .sd-benefit__icon { background: #fef3c7; color: var(--sd-amber); }

/* ─── Total value ─── */
.sd-total-value {
    margin-top: 28px; border-radius: var(--sd-radius-lg);
    background: var(--sd-text); color: #fff;
    padding: 28px 32px; display: flex; align-items: center; justify-content: space-between;
    gap: 16px; flex-wrap: wrap;
}
.sd-total-value__label { font-size: 11px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: rgba(255,255,255,.5); }
.sd-total-value__amount { font-family: var(--sd-font-display); font-size: 2.5rem; color: #fff; }

/* ─── Requirements ─── */
.sd-req-list { display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px; }
.sd-req {
    display: flex; gap: 16px; align-items: center;
    padding: 16px 20px; border-radius: var(--sd-radius);
    border: 1px solid var(--sd-border); background: var(--sd-bg);
}
.sd-req__icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.sd-req--blue   .sd-req__icon { background: #eff6ff; color: var(--sd-blue); }
.sd-req--green  .sd-req__icon { background: #f0fdf4; color: var(--sd-green); }
.sd-req--purple .sd-req__icon { background: #f5f3ff; color: var(--sd-purple); }
.sd-req__label { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #a8a8a0; margin-bottom: 2px; }
.sd-req__val   { font-size: 16px; font-weight: 700; color: var(--sd-text); }

/* ─── Language box ─── */
.sd-lang-box { border: 1px solid var(--sd-border); border-radius: var(--sd-radius); padding: 20px; background: var(--sd-bg); }
.sd-lang-box__header { display: flex; align-items: center; gap: 8px; margin-bottom: 14px; }
.sd-lang-box__header h4 { font-size: 14px; font-weight: 700; margin: 0; }
.sd-lang-chips { display: flex; flex-wrap: wrap; gap: 8px; }
.sd-lang-chip {
    padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 600;
    border: 1px solid var(--sd-border);
    display: flex; align-items: center; gap: 6px;
}
.sd-lang-chip--on  { background: #f0fdf4; color: var(--sd-green); border-color: #bbf7d0; }
.sd-lang-chip--off { background: var(--sd-bg); color: var(--sd-muted); }
.sd-lang-chip--score { background: #eff6ff; color: var(--sd-blue); border-color: #bfdbfe; }
.sd-lang-chip__dot { width: 8px; height: 8px; border-radius: 50%; background: currentColor; }

/* ─── Steps ─── */
.sd-steps { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0; }
.sd-step { display: flex; gap: 20px; position: relative; padding-bottom: 32px; }
.sd-step:not(.sd-step--last)::before {
    content: ''; position: absolute;
    left: 20px; top: 48px; bottom: 0;
    width: 2px; background: var(--sd-border);
}
.sd-step--last { padding-bottom: 0; }
.sd-step__num {
    width: 40px; height: 40px; border-radius: 12px;
    background: var(--sd-bg); border: 1px solid var(--sd-border);
    display: flex; align-items: center; justify-content: center;
    font-size: 15px; font-weight: 800; color: var(--sd-muted);
    flex-shrink: 0; transition: background .2s, color .2s, border-color .2s;
    z-index: 1;
}
.sd-step:hover .sd-step__num { background: var(--sd-text); color: #fff; border-color: var(--sd-text); }
.sd-step--last .sd-step__num { background: #f0fdf4; border-color: #bbf7d0; color: var(--sd-green); }
.sd-step__body { padding-top: 8px; }
.sd-step__body h4 { font-size: 15px; font-weight: 700; margin: 0 0 6px; transition: color .2s; }
.sd-step:hover .sd-step__body h4 { color: var(--sd-accent); }
.sd-step__body p  { font-size: 14px; color: var(--sd-muted); margin: 0; line-height: 1.7; }

/* ─── Sidebar cards ─── */
.sd-sidebar { display: flex; flex-direction: column; gap: 16px; position: sticky; top: 24px; }
.sd-card {
    background: var(--sd-surface); border: 1px solid var(--sd-border);
    border-radius: var(--sd-radius-xl); padding: 28px;
    box-shadow: var(--sd-shadow);
}
.sd-card__eyebrow {
    font-size: 10px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase;
    color: #a8a8a0; margin: 0 0 20px; display: flex; align-items: center; gap: 6px;
}

/* ─── Info list ─── */
.sd-info-list { display: flex; flex-direction: column; gap: 0; margin-bottom: 20px; }
.sd-info-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 11px 0; border-bottom: 1px solid var(--sd-border);
}
.sd-info-row:last-child { border-bottom: none; }
.sd-info-row dt { font-size: 12px; font-weight: 600; color: var(--sd-muted); text-transform: uppercase; letter-spacing: .06em; }
.sd-info-row dd { font-size: 13px; font-weight: 700; color: var(--sd-text); margin: 0; }
.sd-text--green { color: var(--sd-green) !important; }
.sd-text--amber { color: var(--sd-amber) !important; }
.sd-text--cap   { text-transform: capitalize; }

/* ─── Buttons ─── */
.sd-btn {
    display: flex; align-items: center; justify-content: center; gap: 8px;
    width: 100%; padding: 14px 20px; border-radius: 14px;
    font-size: 14px; font-weight: 700;
    text-decoration: none; border: none; cursor: pointer;
    transition: transform .15s, box-shadow .15s, opacity .15s;
}
.sd-btn:active { transform: scale(.98); }
.sd-btn--primary { background: #E8820C; color: #fff; border-radius: 10px; padding: 14px 24px; font-size: 16px; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 12px; transition: all .2s ease; box-shadow: 0 4px 14px rgba(232,130,12,.25); }
.sd-btn--primary:hover { opacity: .88; box-shadow: 0 6px 20px rgba(232,130,12,.3); background: #D4720A; }
.sd-btn--ghost {
    background: var(--sd-bg); color: var(--sd-muted);
    border: 1px solid var(--sd-border);
    margin-top: 10px;
}
.sd-btn--ghost:hover { background: #f1f0ec; color: var(--sd-text); }

/* ─── Deadline card ─── */
.sd-card--deadline { background: #E5E5EA; color: #1A1208; }
.sd-deadline__icon { color: #E8820C; margin-bottom: 12px; }
.sd-card--deadline h4 { font-size: 15px; font-weight: 700; margin: 0 0 20px; }
.sd-deadline__track { margin-bottom: 16px; }
.sd-deadline__labels { display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: rgba(26,18,8,.4); margin-bottom: 8px; }
.sd-deadline__days { color: #E8820C !important; }
.sd-deadline__bar { background: rgba(232,130,12,.08); border-radius: 99px; height: 6px; overflow: hidden; }
.sd-deadline__fill { height: 100%; background: linear-gradient(90deg, #E8820C, #D4720A); border-radius: 99px; transition: width 1s ease; }
.sd-deadline__date { background: rgba(232,130,12,.06); border: 1px solid rgba(232,130,12,.08); border-radius: 10px; padding: 12px 16px; display: flex; align-items: center; justify-content: space-between; }
.sd-deadline__date-label { font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; color: rgba(26,18,8,.4); margin-bottom: 8px; }
.sd-deadline__date-val { font-size: 14px; font-weight: 700; color: #1A1208; }

/* ─── Trust items ─── */
.sd-card--trust { padding: 22px; }
.sd-trust-item { display: flex; gap: 12px; align-items: flex-start; padding: 14px; border-radius: 12px; margin-bottom: 8px; }
.sd-trust-item:last-child { margin-bottom: 0; }
.sd-trust-item strong { display: block; font-size: 12px; font-weight: 700; margin-bottom: 3px; }
.sd-trust-item p { font-size: 11px; line-height: 1.5; margin: 0; }
.sd-trust-item--green { background: #f0fdf4; color: var(--sd-green); } .sd-trust-item--green p, .sd-trust-item--green strong { color: #15803d; }
.sd-trust-item--blue  { background: #eff6ff; color: var(--sd-blue);  } .sd-trust-item--blue  p, .sd-trust-item--blue  strong { color: #1d4ed8; }

/* ─── Google Fonts ─── */
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap');

/* ─── Responsive ─── */
@media(max-width: 768px){
    .sd-hero { padding: 40px 0 72px; }
    .sd-hero__title { font-size: 2rem; }
    .sd-sidebar { position: static; }
    .sd-benefits-grid { grid-template-columns: 1fr; }
    .sd-tabs { overflow-x: auto; flex-wrap: nowrap; }
    .sd-tab span { display: none; }
    .sd-tab { padding: 10px 14px; }
}
</style>

@push('scripts')
<script>
function toggleBookmark(id) {
    const btn = event.currentTarget;
    btn.classList.toggle('sd-btn--saved');
    console.log('Bookmarking scholarship:', id);
}
</script>
@endpush

@endsection