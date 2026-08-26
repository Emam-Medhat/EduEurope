@extends('layouts.app')

@section('title', \App\Helpers\TranslationHelper::translate('scholarships.title') . ' | EduGate')
@section('meta_description', \App\Helpers\TranslationHelper::translate('scholarships.description'))

@section('content')
@php
$isAr = app()->getLocale() === 'ar';
$activeFilters = array_filter([
    'q'              => request('q'),
    'country'        => request('country'),
    'degree'         => request('degree'),
    'field'          => request('field'),
    'funding_type'   => request('funding_type', request('funding')),
    'covers_tuition' => request('covers_tuition'),
    'covers_living'  => request('covers_living'),
    'covers_airfare' => request('covers_airfare'),
    'deadline'       => request('deadline'),
]);
$hasFilters = count($activeFilters) > 0;
@endphp

<div class="min-h-screen bg-secondary-50"
     x-data="{
        view: localStorage.getItem('scholarships_view') || 'grid',
        filterOpen: false,
        setView(v) {
            this.view = v;
            localStorage.setItem('scholarships_view', v);
        }
     }">

    {{-- ── PAGE HEADER ── --}}
    <div class="border-b border-secondary-200 bg-white">
        <div class="container-app px-4 py-8 sm:px-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-black text-secondary-900">
                        {{ \App\Helpers\TranslationHelper::translate('scholarships.title') }}
                    </h1>
                    <p class="mt-1 text-secondary-500">
                        <span class="font-black text-primary-600 text-xl">{{ $scholarships->total() }}</span>
                        {{ $isAr ? ' منحة متاحة' : ' scholarships available' }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    {{-- View toggle --}}
                    <div class="hidden items-center rounded-xl border border-secondary-200 bg-white p-1 sm:flex" role="group" aria-label="{{ $isAr ? 'طريقة العرض' : 'View mode' }}">
                        <button @click="setView('grid')"
                            :class="view === 'grid' ? 'bg-primary-600 text-white shadow-sm' : 'text-secondary-500 hover:text-secondary-700'"
                            class="rounded-lg p-2 transition-all"
                            :aria-pressed="view === 'grid'"
                            aria-label="{{ $isAr ? 'عرض شبكي' : 'Grid view' }}">
                            <i data-lucide="grid-3x3" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                        <button @click="setView('list')"
                            :class="view === 'list' ? 'bg-primary-600 text-white shadow-sm' : 'text-secondary-500 hover:text-secondary-700'"
                            class="rounded-lg p-2 transition-all"
                            :aria-pressed="view === 'list'"
                            aria-label="{{ $isAr ? 'عرض قائمة' : 'List view' }}">
                            <i data-lucide="list" class="h-4 w-4" aria-hidden="true"></i>
                        </button>
                    </div>
                    {{-- Sort --}}
                    <form method="GET" action="{{ route('scholarships.index') }}" id="sort-form">
                        @foreach(request()->except('sort') as $k => $v)
                            @if(is_array($v))
                                @foreach($v as $item)
                                <input type="hidden" name="{{ $k }}[]" value="{{ $item }}">
                                @endforeach
                            @else
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <label for="sort-select" class="sr-only">{{ \App\Helpers\TranslationHelper::translate('common.sort') }}</label>
                        <select id="sort-select" name="sort" onchange="this.form.submit()"
                            class="input-field !py-2 !text-sm appearance-none pr-8 cursor-pointer">
                            <option value="latest" {{ request('sort','latest') === 'latest' ? 'selected' : '' }}>{{ $isAr ? 'الأحدث' : 'Newest' }}</option>
                            <option value="deadline" {{ request('sort') === 'deadline' ? 'selected' : '' }}>{{ $isAr ? 'أقرب موعد' : 'Deadline Soon' }}</option>
                            <option value="views" {{ request('sort') === 'views' ? 'selected' : '' }}>{{ $isAr ? 'الأكثر مشاهدة' : 'Most Viewed' }}</option>
                            <option value="saves" {{ request('sort') === 'saves' ? 'selected' : '' }}>{{ $isAr ? 'الأكثر حفظاً' : 'Most Saved' }}</option>
                        </select>
                    </form>
                    {{-- Mobile filter button --}}
                    <button @click="filterOpen = true"
                        class="btn-secondary flex items-center gap-2 !py-2 !px-4 !text-sm lg:hidden">
                        <i data-lucide="sliders-horizontal" class="h-4 w-4" aria-hidden="true"></i>
                        {{ \App\Helpers\TranslationHelper::translate('common.filter') }}
                        @if($hasFilters)
                            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-primary-600 text-[10px] font-black text-white">{{ count($activeFilters) }}</span>
                        @endif
                    </button>
                </div>
            </div>

            {{-- Active filter chips --}}
            @if($hasFilters)
            <div class="mt-4 flex flex-wrap gap-2" aria-label="{{ $isAr ? 'الفلاتر النشطة' : 'Active filters' }}">
                @if(request('q'))
                <a href="{{ route('scholarships.index', request()->except('q')) }}"
                   class="badge-primary inline-flex items-center gap-1.5 cursor-pointer hover:bg-primary-100">
                    <i data-lucide="search" class="h-3 w-3" aria-hidden="true"></i>
                    {{ request('q') }}
                    <i data-lucide="x" class="h-3 w-3" aria-hidden="true"></i>
                </a>
                @endif
                @if(request('funding_type') || request('funding'))
                <a href="{{ route('scholarships.index', request()->except(['funding_type','funding'])) }}"
                   class="badge-success inline-flex items-center gap-1.5 cursor-pointer hover:bg-success-100">
                    {{ request('funding_type', request('funding')) }}
                    <i data-lucide="x" class="h-3 w-3" aria-hidden="true"></i>
                </a>
                @endif
                @if(count($activeFilters) > 0)
                <a href="{{ route('scholarships.index') }}" class="badge-danger inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="rotate-ccw" class="h-3 w-3" aria-hidden="true"></i>
                    {{ $isAr ? 'مسح الكل' : 'Clear all' }}
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- ── MAIN LAYOUT ── --}}
    <div class="container-app px-4 py-8 sm:px-6">
        <div class="flex flex-col gap-8 lg:flex-row">

            {{-- ── SIDEBAR FILTER (desktop) ── --}}
            <aside class="hidden w-72 shrink-0 lg:block" aria-label="{{ $isAr ? 'لوحة الفلاتر' : 'Filter panel' }}">
                <div class="sticky top-24 overflow-hidden rounded-2xl border border-secondary-200 bg-white shadow-sm">
                    <div class="border-b border-secondary-100 px-5 py-4">
                        <div class="flex items-center justify-between">
                            <h2 class="font-bold text-secondary-900">{{ $isAr ? 'الفلاتر' : 'Filters' }}</h2>
                            @if($hasFilters)
                            <a href="{{ route('scholarships.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">
                                {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                            </a>
                            @endif
                        </div>
                    </div>
                    <form method="GET" action="{{ route('scholarships.index') }}" id="filter-form" class="divide-y divide-secondary-100">

                        {{-- Search --}}
                        <div class="px-5 py-4">
                            <label for="filter-q" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">
                                {{ \App\Helpers\TranslationHelper::translate('common.search') }}
                            </label>
                            <div class="relative">
                                <i data-lucide="search" class="absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-secondary-400" aria-hidden="true"></i>
                                <input id="filter-q" type="text" name="q" value="{{ request('q') }}"
                                    placeholder="{{ $isAr ? 'اسم المنحة، الجهة...' : 'Scholarship name, provider...' }}"
                                    class="input-field !ps-9 !text-sm" />
                            </div>
                        </div>

                        {{-- Country --}}
                        <div class="px-5 py-4">
                            <label for="filter-country" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">
                                {{ \App\Helpers\TranslationHelper::translate('scholarships.country') }}
                            </label>
                            <select id="filter-country" name="country"
                                class="input-field !text-sm appearance-none cursor-pointer">
                                <option value="">{{ $isAr ? 'جميع الدول' : 'All Countries' }}</option>
                                @foreach($countries as $c)
                                <option value="{{ $c->slug }}" {{ request('country') === $c->slug ? 'selected' : '' }}>
                                    {{ $isAr && $c->name_ar ? $c->name_ar : $c->name_en }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Degree --}}
                        <div class="px-5 py-4">
                            <label for="filter-degree" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">
                                {{ $isAr ? 'الدرجة العلمية' : 'Degree Level' }}
                            </label>
                            <select id="filter-degree" name="degree"
                                class="input-field !text-sm appearance-none cursor-pointer">
                                <option value="">{{ $isAr ? 'جميع المستويات' : 'All Levels' }}</option>
                                @foreach($degrees as $d)
                                <option value="{{ $d->slug }}" {{ request('degree') === $d->slug ? 'selected' : '' }}>
                                    {{ $isAr && $d->name_ar ? $d->name_ar : $d->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Funding type --}}
                        <div class="px-5 py-4">
                            <fieldset>
                                <legend class="mb-3 text-xs font-bold uppercase tracking-wider text-secondary-500">
                                    {{ \App\Helpers\TranslationHelper::translate('scholarships.funding_type') }}
                                </legend>
                                <div class="space-y-2">
                                    @foreach([
                                        ['', $isAr ? 'الكل' : 'All Types'],
                                        ['full', $isAr ? 'ممول بالكامل' : 'Fully Funded'],
                                        ['partial', $isAr ? 'ممول جزئياً' : 'Partial Funding'],
                                    ] as [$val, $label])
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl p-2.5 hover:bg-secondary-50 transition-colors">
                                        <input type="radio" name="funding_type" value="{{ $val }}"
                                            {{ (request('funding_type', request('funding', '')) === $val) ? 'checked' : '' }}
                                            class="text-primary-600 focus:ring-primary-500"
                                            onchange="this.form.submit()">
                                        <span class="text-sm font-semibold text-secondary-700">{{ $label }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        </div>

                        {{-- Coverage --}}
                        <div class="px-5 py-4">
                            <fieldset>
                                <legend class="mb-3 text-xs font-bold uppercase tracking-wider text-secondary-500">
                                    {{ $isAr ? 'التغطية' : 'Coverage' }}
                                </legend>
                                <div class="space-y-2">
                                    @foreach([
                                        ['covers_tuition', $isAr ? 'رسوم دراسية' : 'Tuition Fees'],
                                        ['covers_living', $isAr ? 'معيشة' : 'Living Allowance'],
                                        ['covers_airfare', $isAr ? 'تذكرة طيران' : 'Airfare'],
                                        ['covers_insurance', $isAr ? 'تأمين صحي' : 'Health Insurance'],
                                    ] as [$name, $label])
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl p-2.5 hover:bg-secondary-50 transition-colors">
                                        <input type="checkbox" name="{{ $name }}" value="1"
                                            {{ request($name) ? 'checked' : '' }}
                                            class="rounded text-primary-600 focus:ring-primary-500"
                                            onchange="this.form.submit()">
                                        <span class="text-sm font-semibold text-secondary-700">{{ $label }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        </div>

                        {{-- Deadline --}}
                        <div class="px-5 py-4">
                            <label for="filter-deadline" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">
                                {{ \App\Helpers\TranslationHelper::translate('scholarships.deadline') }}
                            </label>
                            <select id="filter-deadline" name="deadline"
                                class="input-field !text-sm appearance-none cursor-pointer"
                                onchange="this.form.submit()">
                                <option value="">{{ $isAr ? 'أي وقت' : 'Any Time' }}</option>
                                <option value="urgent" {{ request('deadline') === 'urgent' ? 'selected' : '' }}>{{ $isAr ? 'عاجل (≤ 30 يوم)' : 'Urgent (≤30 days)' }}</option>
                                <option value="this_month" {{ request('deadline') === 'this_month' ? 'selected' : '' }}>{{ $isAr ? 'هذا الشهر' : 'This Month' }}</option>
                                <option value="next_3_months" {{ request('deadline') === 'next_3_months' ? 'selected' : '' }}>{{ $isAr ? 'الثلاثة أشهر القادمة' : 'Next 3 Months' }}</option>
                                <option value="upcoming" {{ request('deadline') === 'upcoming' ? 'selected' : '' }}>{{ $isAr ? 'القادمة فقط' : 'Upcoming Only' }}</option>
                            </select>
                        </div>

                        {{-- Submit --}}
                        <div class="px-5 py-4">
                            <button type="submit" class="btn-primary w-full">
                                <i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i>
                                {{ $isAr ? 'تطبيق الفلاتر' : 'Apply Filters' }}
                            </button>
                        </div>
                    </form>
                </div>
            </aside>

            {{-- ── RESULTS ── --}}
            <main id="main-results" class="flex-1 min-w-0" aria-live="polite">

                @if($scholarships->count() > 0)
                    {{-- Grid view --}}
                    <div x-show="view === 'grid'"
                         class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach($scholarships as $i => $sc)
                        @php
                            $scTitle = $isAr && $sc->title_ar ? $sc->title_ar : $sc->title;
                            $deadline = $sc->application_deadline;
                            $daysLeft = $deadline ? now()->diffInDays(\Carbon\Carbon::parse($deadline), false) : null;
                            $isUrgent = $daysLeft !== null && $daysLeft >= 0 && $daysLeft < 30;
                            $isExpired = $daysLeft !== null && $daysLeft < 0;
                            $fundingVariant = match(strtolower($sc->funding_type ?? 'partial')) {
                                'full', 'fully_funded' => 'success',
                                'partial' => 'warning',
                                default => 'neutral',
                            };
                            $image = $sc->image_url ?: ($sc->university->cover_image ?? 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&h=400&fit=crop');
                        @endphp
                        <article class="card-interactive stagger-{{ ($i % 6) + 1 }} animate-fade-in-up group relative flex flex-col overflow-hidden"
                                 aria-label="{{ $scTitle }}">
                            <a href="{{ route('scholarships.show', $sc->slug) }}" class="block">
                                <div class="relative aspect-[16/10] overflow-hidden">
                                    <img src="{{ $image }}" alt="{{ $scTitle }}"
                                         class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                         loading="lazy" decoding="async">
                                    <div class="absolute inset-0 bg-gradient-to-t from-secondary-900/60 via-transparent to-transparent"></div>
                                    <div class="absolute start-3 top-3 flex flex-wrap gap-2">
                                        <x-badge :variant="$fundingVariant">{{ ucfirst(str_replace('_', ' ', $sc->funding_type ?? 'partial')) }}</x-badge>
                                        @if($isUrgent)
                                        <x-badge variant="danger" icon="clock">{{ $isAr ? 'ينتهي قريباً' : 'Closing soon' }}</x-badge>
                                        @elseif($isExpired)
                                        <x-badge variant="danger">{{ $isAr ? 'منتهي' : 'Expired' }}</x-badge>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex flex-1 flex-col space-y-3 p-5">
                                    <div>
                                        <h3 class="line-clamp-2 text-base font-bold text-secondary-900 transition-colors group-hover:text-primary-600">{{ $scTitle }}</h3>
                                        <p class="mt-1 text-sm text-secondary-500">{{ $sc->provider_name ?? $sc->university?->name_en ?? '—' }}</p>
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @if($sc->covers_tuition) <span class="badge-neutral">{{ $isAr ? 'رسوم' : 'Tuition' }}</span> @endif
                                        @if($sc->covers_living) <span class="badge-neutral">{{ $isAr ? 'معيشة' : 'Living' }}</span> @endif
                                        @if($sc->covers_airfare) <span class="badge-neutral">{{ $isAr ? 'طيران' : 'Airfare' }}</span> @endif
                                        @if($sc->covers_health_insurance) <span class="badge-neutral">{{ $isAr ? 'تأمين' : 'Insurance' }}</span> @endif
                                    </div>
                                    @if($deadline)
                                    <div class="flex items-center gap-2 text-xs font-medium {{ $isUrgent ? 'text-danger-600' : ($isExpired ? 'text-secondary-400 line-through' : 'text-secondary-500') }}">
                                        <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        <span>{{ \Carbon\Carbon::parse($deadline)->format('M d, Y') }}</span>
                                        @if($daysLeft !== null && $daysLeft >= 0)
                                        <span>· {{ (int) $daysLeft }} {{ $isAr ? 'يوم' : 'days left' }}</span>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </a>
                            @auth
                            <button type="button"
                                x-data="{ saved: {{ auth()->user()->hasSavedScholarship($sc->id) ? 'true' : 'false' }}, loading: false }"
                                @click.prevent="
                                    loading = true;
                                    const was = saved;
                                    saved = !saved;
                                    $el.querySelector('i').classList.add('animate-bookmark-pop');
                                    fetch('{{ route('dashboard.scholarships.toggle-save', $sc->id) }}', {
                                        method: 'POST',
                                        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
                                    }).then(r => r.json()).then(d => {
                                        saved = d.saved ?? saved;
                                        $store.toast.show(saved ? '{{ $isAr ? 'تم الحفظ' : 'Saved!' }}' : '{{ $isAr ? 'تم الإلغاء' : 'Removed' }}');
                                    }).catch(() => { saved = was; $store.toast.show('{{ $isAr ? 'حدث خطأ' : 'Error occurred' }}', 'error'); })
                                    .finally(() => { loading = false; });
                                "
                                :disabled="loading"
                                :aria-label="saved ? '{{ $isAr ? 'إلغاء الحفظ' : 'Unsave' }}' : '{{ $isAr ? 'حفظ المنحة' : 'Save scholarship' }}'"
                                class="absolute end-3 top-3 z-10 flex h-10 w-10 items-center justify-center rounded-xl bg-white/90 shadow-md backdrop-blur transition hover:bg-white">
                                <i data-lucide="bookmark" class="h-4 w-4 transition-colors"
                                   :class="saved ? 'fill-primary-600 text-primary-600' : 'text-secondary-400'" aria-hidden="true"></i>
                            </button>
                            @endauth
                        </article>
                        @endforeach
                    </div>

                    {{-- List view --}}
                    <div x-show="view === 'list'" x-cloak class="space-y-4">
                        @foreach($scholarships as $sc)
                        @php
                            $scTitle = $isAr && $sc->title_ar ? $sc->title_ar : $sc->title;
                            $deadline = $sc->application_deadline;
                            $daysLeft = $deadline ? now()->diffInDays(\Carbon\Carbon::parse($deadline), false) : null;
                            $isUrgent = $daysLeft !== null && $daysLeft >= 0 && $daysLeft < 30;
                        @endphp
                        <article class="card group flex items-center gap-5 p-5 hover:-translate-y-1 hover:shadow-lg" aria-label="{{ $scTitle }}">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-secondary-100 text-primary-600">
                                <i data-lucide="award" class="h-8 w-8" aria-hidden="true"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('scholarships.show', $sc->slug) }}">
                                    <h3 class="font-bold text-secondary-900 group-hover:text-primary-600 truncate">{{ $scTitle }}</h3>
                                </a>
                                <p class="text-sm text-secondary-500">{{ $sc->provider_name ?? $sc->university?->name_en ?? '—' }}</p>
                            </div>
                            @if($sc->funding_type === 'full')
                            <x-badge variant="success">{{ $isAr ? 'كاملة' : 'Full' }}</x-badge>
                            @else
                            <x-badge variant="warning">{{ $isAr ? 'جزئية' : 'Partial' }}</x-badge>
                            @endif
                            @if($deadline)
                            <div class="hidden text-xs font-medium text-secondary-500 sm:block {{ $isUrgent ? 'text-danger-600 font-bold' : '' }}">
                                {{ \Carbon\Carbon::parse($deadline)->format('M d, Y') }}
                            </div>
                            @endif
                            <a href="{{ route('scholarships.show', $sc->slug) }}" class="btn-primary !px-4 !py-2 !text-sm shrink-0">
                                {{ $isAr ? 'تفاصيل' : 'Details' }}
                            </a>
                        </article>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-10 flex justify-center">
                        {{ $scholarships->withQueryString()->links() }}
                    </div>

                @else
                    {{-- Empty state --}}
                    <div class="flex flex-col items-center justify-center py-24 text-center">
                        <div class="mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-secondary-100">
                            <i data-lucide="search-x" class="h-10 w-10 text-secondary-300" aria-hidden="true"></i>
                        </div>
                        <h3 class="mb-3 text-2xl font-black text-secondary-900">
                            {{ \App\Helpers\TranslationHelper::translate('scholarships.no_results') }}
                        </h3>
                        <p class="mb-8 max-w-md text-secondary-500">
                            {{ \App\Helpers\TranslationHelper::translate('scholarships.no_results_description') }}
                        </p>
                        <div class="flex flex-col items-center gap-3 sm:flex-row">
                            <a href="{{ route('scholarships.index') }}" class="btn-primary">
                                <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                                {{ $isAr ? 'إعادة ضبط الفلاتر' : 'Reset filters' }}
                            </a>
                            <a href="{{ route('search') }}" class="btn-secondary">
                                {{ $isAr ? 'البحث المتقدم' : 'Advanced search' }}
                            </a>
                        </div>
                    </div>
                @endif
            </main>
        </div>
    </div>

    {{-- ── MOBILE BOTTOM SHEET FILTER ── --}}
    <div x-show="filterOpen" x-cloak
         class="fixed inset-0 z-[80] lg:hidden"
         role="dialog" aria-modal="true"
         aria-label="{{ $isAr ? 'الفلاتر' : 'Filters' }}">
        <div class="absolute inset-0 bg-secondary-900/60 backdrop-blur-sm" @click="filterOpen = false" aria-hidden="true"></div>
        <div x-show="filterOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="translate-y-0"
             x-transition:leave-end="translate-y-full"
             class="absolute inset-x-0 bottom-0 max-h-[85vh] overflow-y-auto rounded-t-3xl bg-white shadow-2xl">
            <div class="flex items-center justify-between border-b border-secondary-100 px-5 py-4">
                <h2 class="font-bold text-secondary-900">{{ $isAr ? 'الفلاتر' : 'Filters' }}</h2>
                <button @click="filterOpen = false" class="btn-ghost !p-2" aria-label="{{ $isAr ? 'إغلاق' : 'Close' }}">
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>
            </div>
            <div class="p-5">
                <form method="GET" action="{{ route('scholarships.index') }}">
                    <div class="space-y-5">
                        <div>
                            <label for="m-filter-q" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">{{ $isAr ? 'بحث' : 'Search' }}</label>
                            <input id="m-filter-q" type="text" name="q" value="{{ request('q') }}" class="input-field !text-sm" placeholder="{{ $isAr ? 'اسم المنحة...' : 'Scholarship name...' }}">
                        </div>
                        <div>
                            <label for="m-filter-country" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">{{ $isAr ? 'الدولة' : 'Country' }}</label>
                            <select id="m-filter-country" name="country" class="input-field !text-sm appearance-none cursor-pointer">
                                <option value="">{{ $isAr ? 'جميع الدول' : 'All Countries' }}</option>
                                @foreach($countries as $c)
                                <option value="{{ $c->slug }}" {{ request('country') === $c->slug ? 'selected' : '' }}>
                                    {{ $isAr && $c->name_ar ? $c->name_ar : $c->name_en }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="m-filter-funding" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">{{ $isAr ? 'نوع التمويل' : 'Funding Type' }}</label>
                            <select id="m-filter-funding" name="funding_type" class="input-field !text-sm appearance-none cursor-pointer">
                                <option value="">{{ $isAr ? 'الكل' : 'All Types' }}</option>
                                <option value="full" {{ request('funding_type') === 'full' ? 'selected' : '' }}>{{ $isAr ? 'ممول بالكامل' : 'Fully Funded' }}</option>
                                <option value="partial" {{ request('funding_type') === 'partial' ? 'selected' : '' }}>{{ $isAr ? 'جزئي' : 'Partial' }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-6 flex gap-3">
                        <button type="submit" class="btn-primary flex-1">{{ $isAr ? 'تطبيق' : 'Apply' }}</button>
                        <a href="{{ route('scholarships.index') }}" class="btn-secondary flex-1 text-center">{{ $isAr ? 'إعادة ضبط' : 'Reset' }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Mobile sticky filter FAB --}}
    <div class="fixed bottom-20 end-4 z-[70] lg:hidden" x-show="!filterOpen">
        <button @click="filterOpen = true"
            class="flex items-center gap-2 rounded-full bg-primary-600 px-5 py-3 font-bold text-white shadow-xl shadow-primary-600/30 active:scale-95 transition-transform"
            aria-label="{{ $isAr ? 'فتح الفلاتر' : 'Open filters' }}">
            <i data-lucide="sliders-horizontal" class="h-4 w-4" aria-hidden="true"></i>
            <span class="text-sm">{{ $isAr ? 'فلتر' : 'Filter' }}</span>
            @if($hasFilters)
            <span class="flex h-5 w-5 items-center justify-center rounded-full bg-white text-[10px] font-black text-primary-600">{{ count($activeFilters) }}</span>
            @endif
        </button>
    </div>
</div>
@endsection
