@extends('layouts.app')

@section('title', \App\Helpers\TranslationHelper::translate('seo.home_title'))
@section('meta_description', \App\Helpers\TranslationHelper::translate('seo.home_description'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

{{-- ────────────────────────────────────────────────────────────
     1. HERO SECTION
──────────────────────────────────────────────────────────────── --}}
<section class="relative min-h-screen flex items-center pt-20 pb-24 overflow-hidden bg-[#FBFBFC]" aria-label="{{ $isAr ? 'القسم الرئيسي' : 'Hero section' }}">
    {{-- Background blobs + dot grid --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -top-40 start-1/4 h-[700px] w-[700px] rounded-full bg-gradient-to-br from-primary-100/60 to-amber-100/30 blur-3xl"></div>
        <div class="absolute bottom-0 end-0 h-[500px] w-[500px] translate-x-1/4 translate-y-1/4 rounded-full bg-gradient-to-tl from-blue-100/30 to-indigo-100/10 blur-3xl"></div>
        <div class="absolute inset-0 bg-dot-grid opacity-40"></div>
    </div>

    <div class="container-app section-padding relative z-10 w-full">
        <div class="mx-auto max-w-4xl text-center">

            {{-- Animated badge --}}
            <div class="mb-8 inline-flex animate-fade-in-up items-center gap-2 rounded-full border border-secondary-100 bg-white px-5 py-2.5 shadow-xl">
                <span class="relative flex h-2.5 w-2.5">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-primary-400 opacity-75"></span>
                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-primary-500"></span>
                </span>
                <span class="text-xs font-black uppercase tracking-widest text-secondary-600">
                    {{ \App\Helpers\TranslationHelper::translate('home.hero.badge') }}
                </span>
            </div>

            {{-- Headline --}}
            <h1 class="animate-fade-in-up mb-6 text-5xl font-black leading-[1.1] tracking-tight text-secondary-900 sm:text-6xl lg:text-8xl text-balance"
                style="animation-delay:50ms">
                {{ \App\Helpers\TranslationHelper::translate('home.hero.title_line1') }}
                <span class="block bg-gradient-to-r from-primary-600 via-amber-500 to-primary-600 bg-clip-text text-transparent"
                      style="background-size:200% auto; animation: gradientFlow 4s linear infinite;">
                    {{ \App\Helpers\TranslationHelper::translate('home.hero.title_line2') }}
                </span>
            </h1>

            <p class="animate-fade-in-up mx-auto mb-12 max-w-2xl text-lg font-medium leading-relaxed text-secondary-500 sm:text-xl text-balance"
               style="animation-delay:100ms">
                {{ \App\Helpers\TranslationHelper::translate('home.hero.description') }}
            </p>

            {{-- Smart Search Bar --}}
            <div class="animate-fade-in-up relative mx-auto max-w-5xl" style="animation-delay:180ms"
                 x-data="{
                    query: '',
                    suggestions: [],
                    showDropdown: false,
                    loading: false,
                    async fetchSuggestions() {
                        if (this.query.length < 3) { this.suggestions = []; this.showDropdown = false; return; }
                        this.loading = true;
                        try {
                            const r = await fetch('/api/v1/search?q=' + encodeURIComponent(this.query) + '&limit=5');
                            const d = await r.json();
                            this.suggestions = d.data ?? d.results ?? [];
                            this.showDropdown = this.suggestions.length > 0;
                        } catch(e) { this.suggestions = []; }
                        finally { this.loading = false; }
                    }
                 }"
                 @click.away="showDropdown = false"
            >
                <div class="absolute -inset-3 -z-10 rounded-[2.5rem] border border-white/60 bg-white/40 shadow-2xl backdrop-blur-xl"></div>
                <form action="{{ route('scholarships.index') }}" method="GET"
                      class="flex flex-col items-stretch gap-2 rounded-[2rem] border border-secondary-100 bg-white p-2 shadow-2xl lg:flex-row lg:items-center">

                    {{-- Search input --}}
                    <div class="group relative flex flex-1 items-center border-b border-secondary-100 px-5 py-3.5 lg:border-b-0 lg:border-e">
                        <i data-lucide="search" class="h-5 w-5 shrink-0 text-secondary-400 transition-colors group-focus-within:text-primary-600" aria-hidden="true"></i>
                        <label for="hero-search" class="sr-only">{{ \App\Helpers\TranslationHelper::translate('home.hero.search.placeholder') }}</label>
                        <input id="hero-search" type="text" name="q"
                            x-model="query"
                            @input.debounce.300ms="fetchSuggestions"
                            @focus="if(query.length >= 3) showDropdown = true"
                            placeholder="{{ \App\Helpers\TranslationHelper::translate('home.hero.search.placeholder') }}"
                            autocomplete="off"
                            class="ms-3 w-full bg-transparent text-sm font-bold text-secondary-800 placeholder:text-secondary-400 focus:outline-none" />
                        <i x-show="loading" data-lucide="loader-2" class="h-4 w-4 animate-spin text-primary-500" x-cloak aria-hidden="true"></i>

                        {{-- Suggestions dropdown --}}
                        <div x-show="showDropdown" x-cloak x-transition
                             class="absolute start-0 end-0 top-full z-50 mt-2 max-h-72 overflow-y-auto rounded-2xl border border-secondary-100 bg-white shadow-2xl">
                            <template x-for="s in suggestions" :key="s.id + s.type">
                                <a :href="'/' + s.type + 's/' + s.slug"
                                   class="flex items-center gap-3 px-5 py-3 text-sm font-semibold text-secondary-700 hover:bg-primary-50 hover:text-primary-700 transition-colors">
                                    <i class="h-4 w-4 shrink-0 text-secondary-400"
                                       :data-lucide="s.type === 'scholarship' ? 'award' : s.type === 'university' ? 'building-2' : 'globe'"></i>
                                    <span x-text="s.title || s.name_en"></span>
                                    <span class="ms-auto text-[10px] font-black uppercase tracking-widest text-secondary-300" x-text="s.type"></span>
                                </a>
                            </template>
                        </div>
                    </div>

                    {{-- Country select --}}
                    <div class="flex items-center border-b border-secondary-100 px-5 py-2.5 lg:w-52 lg:border-b-0 lg:border-e">
                        <i data-lucide="map-pin" class="h-5 w-5 shrink-0 text-secondary-400" aria-hidden="true"></i>
                        <label for="hero-country" class="sr-only">{{ \App\Helpers\TranslationHelper::translate('common.any_country') }}</label>
                        <select id="hero-country" name="country"
                            class="ms-2 w-full bg-transparent text-sm font-bold text-secondary-600 focus:outline-none appearance-none cursor-pointer">
                            <option value="">{{ \App\Helpers\TranslationHelper::translate('common.any_country') }}</option>
                            @foreach($featuredCountries as $c)
                                <option value="{{ $c->slug }}">{{ $isAr && $c->name_ar ? $c->name_ar : $c->name_en }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Field select --}}
                    <div class="flex items-center px-5 py-2.5 lg:w-52">
                        <i data-lucide="graduation-cap" class="h-5 w-5 shrink-0 text-secondary-400" aria-hidden="true"></i>
                        <label for="hero-field" class="sr-only">{{ \App\Helpers\TranslationHelper::translate('common.any_field') }}</label>
                        <select id="hero-field" name="field"
                            class="ms-2 w-full bg-transparent text-sm font-bold text-secondary-600 focus:outline-none appearance-none cursor-pointer">
                            <option value="">{{ \App\Helpers\TranslationHelper::translate('common.any_field') }}</option>
                            <option value="it">{{ \App\Helpers\TranslationHelper::translate('fields.it') }}</option>
                            <option value="engineering">{{ \App\Helpers\TranslationHelper::translate('fields.engineering') }}</option>
                            <option value="business">{{ \App\Helpers\TranslationHelper::translate('fields.business') }}</option>
                            <option value="medicine">{{ \App\Helpers\TranslationHelper::translate('fields.medicine') }}</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="btn-primary w-full rounded-[1.5rem] px-10 py-5 text-base lg:w-auto active:scale-95">
                        <span>{{ \App\Helpers\TranslationHelper::translate('home.search.button') }}</span>
                        <i data-lucide="arrow-right" class="h-5 w-5" aria-hidden="true"></i>
                    </button>
                </form>
            </div>

            {{-- Trust logos --}}
            <div class="animate-fade-in-up mt-20 border-t border-secondary-100 pt-16" style="animation-delay:300ms">
                <p class="mb-10 text-center text-[10px] font-black uppercase tracking-[0.3em] text-secondary-400">
                    {{ \App\Helpers\TranslationHelper::translate('home.cta.trusted_by') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-12 opacity-30 grayscale transition-all duration-700 hover:opacity-70 hover:grayscale-0 lg:gap-20">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d1/Logo_of_the_European_Union.svg"
                         class="h-10 w-auto" alt="European Union" loading="lazy" decoding="async">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/e/e0/UNESCO_logo.svg"
                         class="h-10 w-auto" alt="UNESCO" loading="lazy" decoding="async">
                    <img src="https://upload.wikimedia.org/wikipedia/en/thumb/f/f3/DAAD_logo.svg/1200px-DAAD_logo.svg.png"
                         class="h-8 w-auto" alt="DAAD" loading="lazy" decoding="async">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/8/84/EIT_logo.svg"
                         class="h-8 w-auto" alt="EIT" loading="lazy" decoding="async">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ────────────────────────────────────────────────────────────
     2. STATS WITH COUNT-UP
──────────────────────────────────────────────────────────────── --}}
<section class="relative -mt-16 z-20 py-8" aria-label="{{ $isAr ? 'إحصائيات المنصة' : 'Platform statistics' }}">
    <div class="container-app px-4 sm:px-6">
        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4 lg:gap-6">
            @foreach($stats as $i => $stat)
            <div class="group card-interactive stagger-{{ $i + 1 }} animate-fade-in-up p-6 text-center lg:p-8">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-secondary-50 text-primary-600 shadow-inner transition-all group-hover:bg-primary-600 group-hover:text-white">
                    <i data-lucide="{{ $stat['icon'] }}" class="h-7 w-7" aria-hidden="true"></i>
                </div>
                <div class="text-4xl font-black text-secondary-900" x-data="countUp({{ (int) $stat['value'] }})" x-init="init()">
                    <span x-text="value.toLocaleString()">{{ number_format($stat['value']) }}</span>+
                </div>
                <div class="mt-1 text-xs font-black uppercase tracking-widest text-secondary-400">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ────────────────────────────────────────────────────────────
     3. HOW IT WORKS
──────────────────────────────────────────────────────────────── --}}
<section class="section-padding bg-white" aria-labelledby="how-it-works-heading">
    <div class="container-app">
        <div class="mb-16 text-center">
            <span class="mb-4 inline-block rounded-full bg-primary-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-primary-700">
                {{ \App\Helpers\TranslationHelper::translate('home.simple_process') }}
            </span>
            <h2 id="how-it-works-heading" class="text-4xl font-black tracking-tight text-secondary-900 lg:text-5xl">
                {{ \App\Helpers\TranslationHelper::translate('home.how_it_works') }}
            </h2>
            <p class="mt-4 text-lg text-secondary-500">{{ \App\Helpers\TranslationHelper::translate('home.three_steps') }}</p>
        </div>

        <div class="grid gap-8 md:grid-cols-3">
            @foreach([
                ['step' => '01', 'icon' => 'search', 'title' => \App\Helpers\TranslationHelper::translate('home.step1.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.step1.description')],
                ['step' => '02', 'icon' => 'sliders-horizontal', 'title' => \App\Helpers\TranslationHelper::translate('home.step2.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.step2.description')],
                ['step' => '03', 'icon' => 'check-circle', 'title' => \App\Helpers\TranslationHelper::translate('home.step3.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.step3.description')],
            ] as $i => $step)
            <div x-data="revealOnScroll()" x-init="init()"
                 :class="shown ? 'stagger-{{ $i+1 }} animate-fade-in-up' : 'opacity-0'"
                 class="group relative rounded-3xl border border-secondary-100 bg-secondary-50 p-10 transition-all duration-500 hover:border-primary-200 hover:bg-white hover:shadow-2xl">
                <span class="absolute end-8 top-8 text-6xl font-black text-secondary-100 transition-colors group-hover:text-primary-100">{{ $step['step'] }}</span>
                <div class="relative z-10">
                    <div class="mb-8 flex h-16 w-16 items-center justify-center rounded-2xl bg-white text-primary-600 shadow-md transition-transform group-hover:scale-110">
                        <i data-lucide="{{ $step['icon'] }}" class="h-8 w-8" aria-hidden="true"></i>
                    </div>
                    <h3 class="mb-3 text-2xl font-black text-secondary-900">{{ $step['title'] }}</h3>
                    <p class="font-medium leading-relaxed text-secondary-500">{{ $step['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ────────────────────────────────────────────────────────────
     4. FEATURED SCHOLARSHIPS (Dark)
──────────────────────────────────────────────────────────────── --}}
<section class="relative mx-3 my-4 overflow-hidden rounded-[3rem] bg-secondary-900 py-24 text-white lg:mx-6 lg:rounded-[4rem] lg:py-32"
         aria-labelledby="featured-scholarships-heading">
    <div class="pointer-events-none absolute end-0 top-0 h-96 w-96 rounded-full bg-primary-600/20 blur-[120px]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute bottom-0 start-0 h-96 w-96 rounded-full bg-amber-600/10 blur-[120px]" aria-hidden="true"></div>

    <div class="container-app relative z-10 px-4 sm:px-6">
        <div class="mb-16 flex flex-col items-center gap-6 lg:flex-row lg:justify-between">
            <div>
                <span class="mb-4 inline-block rounded-full bg-white/10 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-primary-400">
                    {{ \App\Helpers\TranslationHelper::translate('scholarships.featured_scholarships') }}
                </span>
                <h2 id="featured-scholarships-heading" class="text-4xl font-black tracking-tight lg:text-5xl">
                    {{ \App\Helpers\TranslationHelper::translate('scholarships.hot_opportunities') }}
                </h2>
            </div>
            <a href="{{ route('scholarships.index') }}"
               class="group btn-primary flex shrink-0 items-center gap-3 rounded-2xl">
                <span>{{ \App\Helpers\TranslationHelper::translate('common.view_all') }}</span>
                <i data-lucide="arrow-right" class="h-5 w-5 transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
            </a>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($featuredScholarships->take(6) as $i => $schol)
            @php
                $scholTitle = $isAr && $schol->title_ar ? $schol->title_ar : $schol->title;
                $scholProvider = $schol->university->name_en ?? $schol->provider_name ?? '—';
                $deadline = $schol->application_deadline;
                $daysLeft = $deadline ? now()->diffInDays(\Carbon\Carbon::parse($deadline), false) : null;
                $isUrgent = $daysLeft !== null && $daysLeft >= 0 && $daysLeft < 30;
            @endphp
            <a href="{{ route('scholarships.show', $schol->slug) }}"
               x-data="revealOnScroll()" x-init="init()"
               :class="shown ? 'stagger-{{ $i+1 }} animate-fade-in-up' : 'opacity-0'"
               class="group flex flex-col rounded-[2.5rem] border border-white/10 bg-white/5 p-8 shadow-2xl backdrop-blur-md transition-all duration-500 hover:-translate-y-4 hover:border-white hover:bg-white">

                <div class="mb-8 flex items-start justify-between">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 text-primary-400 shadow-inner transition-all group-hover:bg-primary-600 group-hover:text-white">
                        <i data-lucide="award" class="h-8 w-8" aria-hidden="true"></i>
                    </div>
                    @if($schol->funding_type === 'full')
                        <span class="rounded-full bg-success-500/20 px-4 py-1.5 text-[10px] font-black uppercase tracking-widest text-emerald-400 transition-all group-hover:bg-success-500 group-hover:text-white">
                            {{ \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') }}
                        </span>
                    @else
                        <span class="rounded-full bg-warning-500/20 px-4 py-1.5 text-[10px] font-black uppercase tracking-widest text-amber-400 transition-all group-hover:bg-warning-500 group-hover:text-white">
                            {{ \App\Helpers\TranslationHelper::translate('scholarships.partial') }}
                        </span>
                    @endif
                </div>

                <h3 class="mb-2 line-clamp-2 flex-1 text-xl font-black leading-snug transition-colors group-hover:text-secondary-900">
                    {{ $scholTitle }}
                </h3>
                <p class="mb-8 line-clamp-1 font-medium text-secondary-400 transition-colors group-hover:text-secondary-500">
                    {{ $scholProvider }}
                </p>

                <div class="flex items-center justify-between border-t border-white/10 pt-6 transition-colors group-hover:border-secondary-100">
                    <div class="flex items-center gap-2 text-xs font-black uppercase tracking-widest text-secondary-400 transition-colors group-hover:text-secondary-500">
                        <i data-lucide="calendar" class="h-4 w-4" aria-hidden="true"></i>
                        @if($schol->is_rolling_deadline)
                            {{ \App\Helpers\TranslationHelper::translate('dates.rolling') }}
                        @elseif($deadline)
                            @if($isUrgent)
                                <span class="text-danger-400 group-hover:text-danger-600">{{ (int)$daysLeft }} {{ $isAr ? 'يوم' : 'days left' }}</span>
                            @else
                                {{ \Carbon\Carbon::parse($deadline)->format('M Y') }}
                            @endif
                        @else
                            {{ \App\Helpers\TranslationHelper::translate('dates.rolling') }}
                        @endif
                    </div>
                    <i data-lucide="arrow-up-right"
                       class="h-6 w-6 translate-x-0 translate-y-0 text-primary-500 opacity-0 transition-all group-hover:translate-x-1 group-hover:-translate-y-1 group-hover:opacity-100"
                       aria-hidden="true"></i>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ────────────────────────────────────────────────────────────
     5. TOP UNIVERSITIES
──────────────────────────────────────────────────────────────── --}}
<section class="section-padding bg-white" aria-labelledby="top-universities-heading">
    <div class="container-app">
        <div class="mb-16 text-center">
            <span class="mb-4 inline-block rounded-full bg-primary-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-primary-700">
                {{ \App\Helpers\TranslationHelper::translate('home.universities.title') }}
            </span>
            <h2 id="top-universities-heading" class="text-4xl font-black tracking-tight text-secondary-900 lg:text-5xl">
                {{ \App\Helpers\TranslationHelper::translate('home.universities.subtitle') }}
            </h2>
            <p class="mt-4 text-lg text-secondary-500">{{ \App\Helpers\TranslationHelper::translate('home.universities.description') }}</p>
        </div>

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($latestUniversities->take(8) as $i => $uni)
            @php
                $uniName = $isAr && $uni->name_ar ? $uni->name_ar : $uni->name_en;
                $uniCover = $uni->cover_image ?: 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&q=80&w=800';
            @endphp
            <a href="{{ route('universities.show', $uni->slug) }}"
               x-data="revealOnScroll()" x-init="init()"
               :class="shown ? 'stagger-{{ ($i % 4) + 1 }} animate-fade-in-up' : 'opacity-0'"
               class="group overflow-hidden rounded-[2rem] border border-secondary-100 bg-white shadow-xl shadow-secondary-200/30 transition-all duration-500 hover:-translate-y-3">

                <div class="relative h-40 overflow-hidden bg-secondary-100">
                    <img src="{{ $uniCover }}"
                         alt="{{ $uniName }}"
                         class="h-full w-full object-cover grayscale transition-all duration-700 group-hover:grayscale-0 group-hover:scale-105"
                         loading="lazy" decoding="async">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                    @if($uni->qs_ranking)
                    <div class="absolute bottom-3 start-4 rounded-lg bg-primary-600 px-3 py-1 text-[9px] font-black uppercase tracking-widest text-white shadow-lg">
                        QS #{{ $uni->qs_ranking }}
                    </div>
                    @endif
                </div>

                <div class="p-6">
                    @if($uni->logo_url)
                    <div class="relative -mt-12 mb-4 flex h-14 w-14 items-center justify-center overflow-hidden rounded-xl border-2 border-white bg-white p-2 shadow-2xl transition-transform group-hover:scale-110">
                        <img src="{{ $uni->logo_url }}" alt="" role="presentation"
                             class="max-h-full max-w-full object-contain" loading="lazy">
                    </div>
                    @endif
                    <h4 class="mb-1 line-clamp-1 text-base font-black text-secondary-900 transition-colors group-hover:text-primary-600">
                        {{ $uniName }}
                    </h4>
                    <p class="flex items-center gap-1.5 text-xs font-black uppercase tracking-widest text-secondary-400">
                        <i data-lucide="map-pin" class="h-3.5 w-3.5" aria-hidden="true"></i>
                        {{ $isAr && isset($uni->city_ar) && $uni->city_ar ? $uni->city_ar : $uni->city }}
                    </p>
                    <div class="mt-4 flex items-center text-xs font-black uppercase tracking-widest text-primary-600 opacity-0 transition-opacity group-hover:opacity-100">
                        {{ \App\Helpers\TranslationHelper::translate('common.view_details') }}
                        <i data-lucide="chevron-right" class="ms-1 h-4 w-4" aria-hidden="true"></i>
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('universities.index') }}" class="btn-secondary inline-flex items-center gap-2">
                {{ \App\Helpers\TranslationHelper::translate('common.view_all') }}
                <i data-lucide="arrow-right" class="h-4 w-4" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

{{-- ────────────────────────────────────────────────────────────
     6. EXPLORE BY COUNTRY
──────────────────────────────────────────────────────────────── --}}
<section class="section-padding relative overflow-hidden bg-secondary-50" aria-labelledby="explore-countries-heading">
    <div class="container-app">
        <div class="mb-16 flex flex-col items-end gap-6 lg:flex-row lg:justify-between">
            <div>
                <span class="mb-4 inline-block rounded-full bg-primary-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-primary-700">
                    {{ \App\Helpers\TranslationHelper::translate('home.destinations.title') }}
                </span>
                <h2 id="explore-countries-heading" class="text-4xl font-black tracking-tight text-secondary-900 lg:text-5xl">
                    {{ \App\Helpers\TranslationHelper::translate('home.destinations.subtitle') }}
                </h2>
            </div>
            <a href="{{ route('countries.index') }}"
               class="shrink-0 text-sm font-black uppercase tracking-widest text-secondary-400 transition-colors hover:text-primary-600">
                {{ \App\Helpers\TranslationHelper::translate('common.view_all') }} →
            </a>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach($featuredCountries as $i => $country)
            @php
                $countryName = $isAr && $country->name_ar ? $country->name_ar : $country->name_en;
                $cover = $country->cover_image ?: $country->flag_url ?: 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&h=600&fit=crop';
            @endphp
            <a href="{{ route('countries.show', $country->slug) }}"
               x-data="revealOnScroll()" x-init="init()"
               :class="shown ? 'stagger-{{ $i+1 }} animate-fade-in-up' : 'opacity-0'"
               class="group relative h-[420px] overflow-hidden rounded-[3rem] shadow-2xl transition-all duration-700 hover:-translate-y-4 hover:shadow-primary-600/20">
                <img src="{{ $cover }}"
                     alt="{{ $countryName }}"
                     class="absolute inset-0 h-full w-full object-cover transition-transform duration-1000 group-hover:scale-110"
                     loading="lazy" decoding="async">
                <div class="absolute inset-0 bg-gradient-to-t from-secondary-950 via-secondary-900/30 to-transparent"></div>

                <div class="absolute bottom-8 start-8 end-8 text-white">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 backdrop-blur-md">
                        @if($country->flag_url)
                        <img src="{{ $country->flag_url }}" alt="" role="presentation"
                             class="h-4 w-5 rounded-sm object-cover" loading="lazy">
                        @endif
                        <span class="text-[10px] font-black uppercase tracking-widest text-white/90">
                            {{ $country->universities_count ?? 0 }} {{ $isAr ? 'جامعة' : 'universities' }}
                        </span>
                    </div>
                    <h3 class="mb-3 text-3xl font-black lg:text-4xl">{{ $countryName }}</h3>
                    <p class="mb-6 translate-y-4 font-medium text-secondary-300 opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
                        {{ \App\Helpers\TranslationHelper::translate('home.destinations.description') }}
                    </p>
                    <div class="flex h-12 w-12 translate-y-10 items-center justify-center rounded-2xl bg-white text-primary-600 opacity-0 shadow-xl transition-all delay-100 duration-500 group-hover:translate-y-0 group-hover:opacity-100">
                        <i data-lucide="arrow-right" class="h-6 w-6" aria-hidden="true"></i>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ────────────────────────────────────────────────────────────
     7. WHY CHOOSE US (Bento + Copy)
──────────────────────────────────────────────────────────────── --}}
<section class="section-padding bg-white" aria-labelledby="why-choose-heading">
    <div class="container-app">
        <div class="grid items-center gap-20 lg:grid-cols-2">

            {{-- Bento grid --}}
            <div class="relative" aria-hidden="true">
                <div class="pointer-events-none absolute -inset-10 rounded-full bg-primary-100/50 blur-3xl"></div>
                <div class="relative grid grid-cols-2 gap-5">
                    <div class="space-y-5 pt-10">
                        <div class="group rounded-[2.5rem] border border-secondary-100 bg-white p-8 shadow-2xl transition-all hover:border-primary-200">
                            <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-50 text-primary-600 shadow-inner">
                                <i data-lucide="shield-check" class="h-7 w-7" aria-hidden="true"></i>
                            </div>
                            <h4 class="mb-2 text-lg font-black text-secondary-900">{{ \App\Helpers\TranslationHelper::translate('home.verified_data.title') }}</h4>
                            <p class="text-sm font-medium leading-relaxed text-secondary-500">{{ \App\Helpers\TranslationHelper::translate('home.verified_data.description') }}</p>
                        </div>
                        <div class="group rounded-[2.5rem] bg-secondary-900 p-8 text-white shadow-2xl transition-all hover:bg-primary-600">
                            <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 text-primary-400 shadow-inner">
                                <i data-lucide="zap" class="h-7 w-7" aria-hidden="true"></i>
                            </div>
                            <h4 class="mb-2 text-lg font-black">{{ \App\Helpers\TranslationHelper::translate('home.advanced_filtering.title') }}</h4>
                            <p class="text-sm font-medium leading-relaxed text-secondary-300">{{ \App\Helpers\TranslationHelper::translate('home.advanced_filtering.description') }}</p>
                        </div>
                    </div>
                    <div class="space-y-5">
                        <div class="group rounded-[2.5rem] border border-secondary-100 bg-secondary-50 p-8 shadow-2xl transition-all hover:border-primary-200 hover:bg-white">
                            <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-50 text-primary-600 shadow-inner">
                                <i data-lucide="globe" class="h-7 w-7" aria-hidden="true"></i>
                            </div>
                            <h4 class="mb-2 text-lg font-black text-secondary-900">{{ $isAr ? 'شبكة عالمية' : 'Global Network' }}</h4>
                            <p class="text-sm font-medium leading-relaxed text-secondary-500">{{ $isAr ? 'وصول لفرص حول العالم.' : 'Access opportunities worldwide.' }}</p>
                        </div>
                        <div class="group rounded-[2.5rem] border border-secondary-100 bg-white p-8 shadow-2xl transition-all hover:border-primary-200">
                            <div class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-50 text-primary-600 shadow-inner">
                                <i data-lucide="heart" class="h-7 w-7" aria-hidden="true"></i>
                            </div>
                            <h4 class="mb-2 text-lg font-black text-secondary-900">{{ \App\Helpers\TranslationHelper::translate('home.completely_free.title') }}</h4>
                            <p class="text-sm font-medium leading-relaxed text-secondary-500">{{ \App\Helpers\TranslationHelper::translate('home.completely_free.description') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Copy --}}
            <div>
                <span class="mb-4 inline-block rounded-full bg-primary-50 px-4 py-1.5 text-[10px] font-black uppercase tracking-[0.2em] text-primary-700">
                    {{ \App\Helpers\TranslationHelper::translate('home.why_choose.title') }}
                </span>
                <h2 id="why-choose-heading" class="mb-6 text-4xl font-black tracking-tight text-secondary-900 lg:text-6xl">
                    {{ \App\Helpers\TranslationHelper::translate('home.cta.title') }}
                    <span class="text-primary-600"> {{ \App\Helpers\TranslationHelper::translate('home.cta.subtitle2') }}</span>
                </h2>
                <p class="mb-10 text-xl font-medium leading-relaxed text-secondary-500">
                    {{ \App\Helpers\TranslationHelper::translate('home.cta.description') }}
                </p>
                <div class="flex items-center gap-5">
                    <div class="flex -space-x-3 rtl:space-x-reverse">
                        @for($i = 1; $i <= 5; $i++)
                        <img src="https://i.pravatar.cc/100?img={{ $i + 10 }}"
                             class="h-12 w-12 rounded-full border-4 border-white shadow-lg"
                             alt="Student avatar" loading="lazy">
                        @endfor
                        <div class="flex h-12 w-12 items-center justify-center rounded-full border-4 border-white bg-primary-600 text-xs font-black text-white shadow-lg">
                            {{ \App\Helpers\TranslationHelper::translate('home.trust.count') }}
                        </div>
                    </div>
                    <p class="text-sm font-black tracking-tight text-secondary-900">
                        {{ \App\Helpers\TranslationHelper::translate('home.trust.title') }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ────────────────────────────────────────────────────────────
     8. TESTIMONIALS
──────────────────────────────────────────────────────────────── --}}
<section class="section-padding bg-secondary-50" aria-labelledby="testimonials-heading">
    <div class="container-app">
        <div class="mb-16 text-center">
            <h2 id="testimonials-heading" class="text-4xl font-black tracking-tight text-secondary-900 lg:text-5xl">
                {{ $isAr ? 'ماذا يقول طلابنا' : 'What Our Students Say' }}
            </h2>
        </div>
        <div class="grid gap-6 md:grid-cols-3">
            @foreach([
                ['name' => 'Ahmed Al-Rashidi', 'country' => $isAr ? 'السعودية' : 'Saudi Arabia', 'scholarship' => 'DAAD Scholarship', 'quote' => $isAr ? 'وجدت منحة أحلامي في ألمانيا بفضل EduGate. العملية كانت سلسة وسريعة جداً.' : 'I found my dream scholarship in Germany through EduGate. The process was incredibly smooth and fast.', 'avatar' => 'https://i.pravatar.cc/100?img=15'],
                ['name' => 'Fatima Hassan', 'country' => $isAr ? 'مصر' : 'Egypt', 'scholarship' => 'Erasmus Mundus', 'quote' => $isAr ? 'المنصة أعطتني نظرة شاملة على كل الفرص المتاحة. أنصح كل طالب باستخدامها.' : 'The platform gave me a comprehensive view of all available opportunities. I recommend it to every student.', 'avatar' => 'https://i.pravatar.cc/100?img=25'],
                ['name' => 'Omar Benali', 'country' => $isAr ? 'المغرب' : 'Morocco', 'scholarship' => 'Eiffel Excellence', 'quote' => $isAr ? 'فلاتر البحث المتقدم وفرت عليّ ساعات من البحث. وجدت المنحة المناسبة في دقائق.' : 'The advanced search filters saved me hours of research. I found the right scholarship in minutes.', 'avatar' => 'https://i.pravatar.cc/100?img=35'],
            ] as $i => $t)
            <div x-data="revealOnScroll()" x-init="init()"
                 :class="shown ? 'stagger-{{ $i+1 }} animate-fade-in-up' : 'opacity-0'"
                 class="card rounded-3xl p-8 transition-all duration-300 hover:-translate-y-2 hover:shadow-xl">
                <div class="mb-6 flex items-center gap-4">
                    <img src="{{ $t['avatar'] }}" alt="{{ $t['name'] }}"
                         class="h-14 w-14 rounded-full object-cover shadow-md" loading="lazy">
                    <div>
                        <p class="font-black text-secondary-900">{{ $t['name'] }}</p>
                        <p class="text-xs text-secondary-500">{{ $t['country'] }} · {{ $t['scholarship'] }}</p>
                    </div>
                </div>
                <blockquote>
                    <p class="font-medium leading-relaxed text-secondary-600 before:content-['"'] after:content-['"']">{{ $t['quote'] }}</p>
                </blockquote>
                <div class="mt-4 flex gap-0.5" aria-label="5 out of 5 stars">
                    @for($s = 0; $s < 5; $s++)
                    <i data-lucide="star" class="h-4 w-4 fill-amber-400 text-amber-400" aria-hidden="true"></i>
                    @endfor
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ────────────────────────────────────────────────────────────
     9. CTA SECTION
──────────────────────────────────────────────────────────────── --}}
<section class="section-padding" aria-labelledby="cta-heading">
    <div class="container-app">
        <div class="relative overflow-hidden rounded-[3rem] bg-cta-brand p-12 text-center text-white shadow-[0_40px_100px_-20px_rgba(234,88,12,0.4)] lg:rounded-[4rem] lg:p-24">
            <div class="pointer-events-none absolute end-0 top-0 h-96 w-96 rounded-full bg-white/10 blur-[100px]" aria-hidden="true"></div>
            <div class="pointer-events-none absolute bottom-0 start-0 h-96 w-96 rounded-full bg-black/10 blur-[100px]" aria-hidden="true"></div>

            <div class="relative z-10 mx-auto max-w-3xl">
                <h2 id="cta-heading" class="mb-8 text-5xl font-black tracking-tight leading-tight lg:text-8xl">
                    {{ \App\Helpers\TranslationHelper::translate('home.cta.title') }}
                    <span class="text-amber-300 underline decoration-amber-300 underline-offset-8">
                        {{ \App\Helpers\TranslationHelper::translate('home.cta.subtitle2') }}
                    </span>
                </h2>
                <p class="mb-12 text-xl font-medium leading-relaxed text-primary-100 opacity-90 lg:text-2xl">
                    {{ \App\Helpers\TranslationHelper::translate('home.cta.description') }}
                </p>
                <div class="flex flex-col items-center justify-center gap-4 sm:flex-row sm:gap-6">
                    <a href="{{ route('register') }}"
                       class="btn w-full rounded-2xl bg-white px-12 py-5 text-lg font-black text-primary-600 shadow-2xl hover:bg-primary-50 sm:w-auto active:scale-95">
                        {{ \App\Helpers\TranslationHelper::translate('home.cta.get_started') }}
                    </a>
                    <a href="{{ route('scholarships.index') }}"
                       class="btn w-full rounded-2xl border-2 border-white/30 bg-primary-700/30 px-12 py-5 text-lg font-black text-white backdrop-blur-md hover:bg-white/20 sm:w-auto active:scale-95">
                        {{ \App\Helpers\TranslationHelper::translate('scholarships.view_scholarships') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('head')
<style>
@keyframes gradientFlow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
</style>
@endpush
@endsection
