@extends('layouts.app')

@section('title', \App\Helpers\TranslationHelper::translate('universities.title') . ' | EduGate')
@section('meta_description', \App\Helpers\TranslationHelper::translate('universities.description'))

@section('content')
@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="min-h-screen bg-secondary-50"
     x-data="{
        view: localStorage.getItem('universities_view') || 'grid',
        filterOpen: false,
        setView(v) {
            this.view = v;
            localStorage.setItem('universities_view', v);
        }
     }">

    {{-- ── PAGE HEADER ── --}}
    <div class="border-b border-secondary-200 bg-white">
        <div class="container-app px-4 py-8 sm:px-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-black text-secondary-900">{{ \App\Helpers\TranslationHelper::translate('universities.title') }}</h1>
                    <p class="mt-1 text-secondary-500">
                        <span class="text-xl font-black text-primary-600">{{ $universities->total() }}</span>
                        {{ $isAr ? ' جامعة' : ' universities' }}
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
                    <form method="GET" action="{{ route('universities.index') }}" id="sort-form">
                        @foreach(request()->except('sort') as $k => $v)
                            @if(is_array($v))
                                @foreach($v as $item)
                                <input type="hidden" name="{{ $k }}[]" value="{{ $item }}">
                                @endforeach
                            @else
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <label for="uni-sort" class="sr-only">{{ \App\Helpers\TranslationHelper::translate('common.sort') }}</label>
                        <select id="uni-sort" name="sort" onchange="this.form.submit()"
                            class="input-field !py-2 !text-sm appearance-none cursor-pointer">
                            <option value="qs" {{ request('sort','qs') === 'qs' ? 'selected' : '' }}>{{ $isAr ? 'تصنيف QS' : 'QS Ranking' }}</option>
                            <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>{{ $isAr ? 'الأحدث' : 'Newest' }}</option>
                            <option value="most_scholarships" {{ request('sort') === 'most_scholarships' ? 'selected' : '' }}>{{ $isAr ? 'الأكثر منحاً' : 'Most Scholarships' }}</option>
                        </select>
                    </form>
                    {{-- Mobile filter --}}
                    <button @click="filterOpen = true"
                        class="btn-secondary flex items-center gap-2 !py-2 !px-4 !text-sm lg:hidden">
                        <i data-lucide="sliders-horizontal" class="h-4 w-4" aria-hidden="true"></i>
                        {{ \App\Helpers\TranslationHelper::translate('common.filter') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ── MAIN LAYOUT ── --}}
    <div class="container-app px-4 py-8 sm:px-6">
        <div class="flex flex-col gap-8 lg:flex-row">

            {{-- ── SIDEBAR ── --}}
            <aside class="hidden w-72 shrink-0 lg:block" aria-label="{{ $isAr ? 'فلاتر الجامعات' : 'University filters' }}">
                <div class="sticky top-24 overflow-hidden rounded-2xl border border-secondary-200 bg-white shadow-sm">
                    <div class="border-b border-secondary-100 px-5 py-4">
                        <div class="flex items-center justify-between">
                            <h2 class="font-bold text-secondary-900">{{ $isAr ? 'الفلاتر' : 'Filters' }}</h2>
                            @if(request()->anyFilled(['q','country','type','tuition_min','tuition_max','qs_min','qs_max','has_scholarships']))
                            <a href="{{ route('universities.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">
                                {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                            </a>
                            @endif
                        </div>
                    </div>
                    <form method="GET" action="{{ route('universities.index') }}" id="uni-filter-form" class="divide-y divide-secondary-100">

                        {{-- Search --}}
                        <div class="px-5 py-4">
                            <label for="uni-q" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">{{ \App\Helpers\TranslationHelper::translate('common.search') }}</label>
                            <div class="relative">
                                <i data-lucide="search" class="absolute start-3 top-1/2 h-4 w-4 -translate-y-1/2 text-secondary-400" aria-hidden="true"></i>
                                <input id="uni-q" type="text" name="q" value="{{ request('q') }}"
                                    placeholder="{{ $isAr ? 'اسم الجامعة، المدينة...' : 'University name, city...' }}"
                                    class="input-field !ps-9 !text-sm" />
                            </div>
                        </div>

                        {{-- Country --}}
                        <div class="px-5 py-4">
                            <label for="uni-country" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">{{ $isAr ? 'الدولة' : 'Country' }}</label>
                            <select id="uni-country" name="country"
                                class="input-field !text-sm appearance-none cursor-pointer"
                                onchange="this.form.submit()">
                                <option value="">{{ $isAr ? 'جميع الدول' : 'All Countries' }}</option>
                                @foreach($countries as $c)
                                <option value="{{ $c->slug }}" {{ request('country') === $c->slug ? 'selected' : '' }}>
                                    {{ $isAr && $c->name_ar ? $c->name_ar : $c->name_en }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Type --}}
                        <div class="px-5 py-4">
                            <fieldset>
                                <legend class="mb-3 text-xs font-bold uppercase tracking-wider text-secondary-500">{{ $isAr ? 'نوع الجامعة' : 'Institution Type' }}</legend>
                                <div class="space-y-2">
                                    @foreach([
                                        ['public', $isAr ? 'حكومية' : 'Public'],
                                        ['private', $isAr ? 'خاصة' : 'Private'],
                                        ['technical', $isAr ? 'تقنية' : 'Technical'],
                                        ['research', $isAr ? 'بحثية' : 'Research'],
                                    ] as [$val, $label])
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl p-2.5 hover:bg-secondary-50 transition-colors">
                                        <input type="checkbox" name="type[]" value="{{ $val }}"
                                            {{ in_array($val, (array) request('type', [])) ? 'checked' : '' }}
                                            class="rounded text-primary-600 focus:ring-primary-500"
                                            onchange="this.form.submit()">
                                        <span class="text-sm font-semibold text-secondary-700">{{ $label }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        </div>

                        {{-- Has scholarships --}}
                        <div class="px-5 py-4">
                            <label class="flex cursor-pointer items-center gap-3">
                                <input type="checkbox" name="has_scholarships" value="1"
                                    {{ request('has_scholarships') ? 'checked' : '' }}
                                    class="rounded text-primary-600 focus:ring-primary-500"
                                    onchange="this.form.submit()">
                                <span class="text-sm font-semibold text-secondary-700">{{ $isAr ? 'تقدم منحاً فقط' : 'Has Scholarships Only' }}</span>
                            </label>
                        </div>

                        {{-- Submit --}}
                        <div class="px-5 py-4">
                            <button type="submit" class="btn-primary w-full">
                                <i data-lucide="search" class="h-4 w-4" aria-hidden="true"></i>
                                {{ $isAr ? 'تطبيق' : 'Apply Filters' }}
                            </button>
                        </div>
                    </form>
                </div>
            </aside>

            {{-- ── RESULTS ── --}}
            <main class="flex-1 min-w-0" aria-live="polite">
                @if($universities->count() > 0)
                    {{-- Grid view --}}
                    <div x-show="view === 'grid'" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach($universities as $i => $uni)
                        @php
                            $uniName = $isAr && $uni->name_ar ? $uni->name_ar : $uni->name_en;
                            $cover = $uni->cover_image ?: 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&q=80&w=800';
                            $logo = $uni->logo_url;
                        @endphp
                        <article class="card-interactive stagger-{{ ($i % 6) + 1 }} animate-fade-in-up group relative overflow-hidden"
                                 aria-label="{{ $uniName }}">
                            <a href="{{ route('universities.show', $uni->slug) }}" class="block">
                                <div class="relative aspect-[16/10] overflow-hidden">
                                    <img src="{{ $cover }}" alt="{{ $uniName }}"
                                         class="h-full w-full object-cover transition-all duration-500 group-hover:scale-105"
                                         loading="lazy" decoding="async">
                                    <div class="absolute inset-0 bg-gradient-to-t from-secondary-900/70 via-secondary-900/20 to-transparent"></div>

                                    @if($logo)
                                    <div class="absolute -bottom-5 start-4 flex h-12 w-12 items-center justify-center overflow-hidden rounded-xl border-2 border-white bg-white shadow-lg">
                                        <img src="{{ $logo }}" alt="" role="presentation"
                                             class="max-h-full max-w-full object-contain p-1" loading="lazy">
                                    </div>
                                    @endif

                                    @if($uni->qs_ranking)
                                    <div class="absolute end-3 top-3">
                                        <x-badge variant="primary">QS #{{ $uni->qs_ranking }}</x-badge>
                                    </div>
                                    @endif
                                </div>

                                <div class="space-y-2 p-5 {{ $logo ? 'pt-8' : '' }}">
                                    <h3 class="line-clamp-2 text-base font-bold text-secondary-900 transition-colors group-hover:text-primary-600">{{ $uniName }}</h3>
                                    <p class="flex items-center gap-1.5 text-sm text-secondary-500">
                                        @if($uni->country?->flag_url)
                                        <img src="{{ $uni->country->flag_url }}" alt="" role="presentation"
                                             class="h-4 w-5 rounded-sm object-cover" loading="lazy">
                                        @endif
                                        {{ $uni->city }}{{ $uni->country ? ', '.($isAr && $uni->country->name_ar ? $uni->country->name_ar : $uni->country->name_en) : '' }}
                                    </p>
                                    <div class="flex flex-wrap items-center gap-2 pt-1">
                                        @if($uni->type)
                                        <x-badge variant="neutral">{{ ucfirst($uni->type) }}</x-badge>
                                        @endif
                                        @php $schCount = $uni->scholarships_count ?? 0; @endphp
                                        @if($schCount > 0)
                                        <span class="text-xs font-semibold text-success-600">{{ $schCount }} {{ $isAr ? 'منحة' : 'scholarships' }}</span>
                                        @endif
                                    </div>
                                </div>
                            </a>

                            {{-- Compare checkbox --}}
                            <label class="absolute end-3 bottom-3 z-10 flex cursor-pointer items-center gap-2 rounded-xl bg-white/95 px-3 py-2 text-xs font-semibold text-secondary-700 shadow-md backdrop-blur transition hover:bg-primary-50 hover:text-primary-700">
                                <input type="checkbox"
                                    x-data
                                    :checked="$store.compare.has({{ $uni->id }})"
                                    @change="
                                        if ($event.target.checked) {
                                            $store.compare.add({ id: {{ $uni->id }}, name: @js($uniName), slug: @js($uni->slug), image: @js($cover) }, 'universities');
                                        } else {
                                            $store.compare.remove({{ $uni->id }});
                                        }
                                    "
                                    class="rounded border-secondary-300 text-primary-600 focus:ring-primary-500">
                                {{ $isAr ? 'قارن' : 'Compare' }}
                            </label>
                        </article>
                        @endforeach
                    </div>

                    {{-- List view --}}
                    <div x-show="view === 'list'" x-cloak class="space-y-4">
                        @foreach($universities as $uni)
                        @php $uniName = $isAr && $uni->name_ar ? $uni->name_ar : $uni->name_en; @endphp
                        <article class="card group flex items-center gap-5 p-5 hover:-translate-y-1 hover:shadow-lg">
                            @if($uni->logo_url)
                            <img src="{{ $uni->logo_url }}" alt="{{ $uniName }}"
                                 class="h-14 w-14 shrink-0 rounded-xl border border-secondary-100 object-contain p-1" loading="lazy">
                            @else
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl bg-secondary-100 text-secondary-400">
                                <i data-lucide="building-2" class="h-7 w-7" aria-hidden="true"></i>
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <a href="{{ route('universities.show', $uni->slug) }}">
                                    <h3 class="font-bold text-secondary-900 group-hover:text-primary-600 truncate">{{ $uniName }}</h3>
                                </a>
                                <p class="text-sm text-secondary-500">{{ $uni->city }}{{ $uni->country ? ', '.($isAr && $uni->country->name_ar ? $uni->country->name_ar : $uni->country->name_en) : '' }}</p>
                            </div>
                            @if($uni->qs_ranking)
                            <x-badge variant="primary" class="hidden sm:flex">QS #{{ $uni->qs_ranking }}</x-badge>
                            @endif
                            <a href="{{ route('universities.show', $uni->slug) }}" class="btn-primary !px-4 !py-2 !text-sm shrink-0">
                                {{ $isAr ? 'تفاصيل' : 'Details' }}
                            </a>
                        </article>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-10 flex justify-center">
                        {{ $universities->withQueryString()->links() }}
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-24 text-center">
                        <div class="mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-secondary-100">
                            <i data-lucide="building-2" class="h-10 w-10 text-secondary-300" aria-hidden="true"></i>
                        </div>
                        <h3 class="mb-3 text-2xl font-black text-secondary-900">{{ \App\Helpers\TranslationHelper::translate('universities.no_results') }}</h3>
                        <p class="mb-8 max-w-md text-secondary-500">{{ \App\Helpers\TranslationHelper::translate('universities.no_results_description') }}</p>
                        <a href="{{ route('universities.index') }}" class="btn-primary">
                            <i data-lucide="rotate-ccw" class="h-4 w-4" aria-hidden="true"></i>
                            {{ $isAr ? 'إعادة ضبط الفلاتر' : 'Reset filters' }}
                        </a>
                    </div>
                @endif
            </main>
        </div>
    </div>

    {{-- Mobile filter bottom sheet --}}
    <div x-show="filterOpen" x-cloak class="fixed inset-0 z-[80] lg:hidden"
         role="dialog" aria-modal="true" aria-label="{{ $isAr ? 'الفلاتر' : 'Filters' }}">
        <div class="absolute inset-0 bg-secondary-900/60 backdrop-blur-sm" @click="filterOpen = false" aria-hidden="true"></div>
        <div x-show="filterOpen"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="translate-y-full"
             x-transition:enter-end="translate-y-0"
             class="absolute inset-x-0 bottom-0 max-h-[85vh] overflow-y-auto rounded-t-3xl bg-white shadow-2xl p-5">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-bold text-secondary-900">{{ $isAr ? 'الفلاتر' : 'Filters' }}</h2>
                <button @click="filterOpen = false" class="btn-ghost !p-2" aria-label="{{ $isAr ? 'إغلاق' : 'Close' }}">
                    <i data-lucide="x" class="h-5 w-5" aria-hidden="true"></i>
                </button>
            </div>
            <form method="GET" action="{{ route('universities.index') }}" class="space-y-4">
                <div>
                    <label for="m-uni-q" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">{{ $isAr ? 'بحث' : 'Search' }}</label>
                    <input id="m-uni-q" type="text" name="q" value="{{ request('q') }}" class="input-field !text-sm" placeholder="{{ $isAr ? 'اسم الجامعة...' : 'University name...' }}">
                </div>
                <div>
                    <label for="m-uni-country" class="mb-2 block text-xs font-bold uppercase tracking-wider text-secondary-500">{{ $isAr ? 'الدولة' : 'Country' }}</label>
                    <select id="m-uni-country" name="country" class="input-field !text-sm appearance-none cursor-pointer">
                        <option value="">{{ $isAr ? 'جميع الدول' : 'All Countries' }}</option>
                        @foreach($countries as $c)
                        <option value="{{ $c->slug }}" {{ request('country') === $c->slug ? 'selected' : '' }}>
                            {{ $isAr && $c->name_ar ? $c->name_ar : $c->name_en }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="submit" class="btn-primary flex-1">{{ $isAr ? 'تطبيق' : 'Apply' }}</button>
                    <a href="{{ route('universities.index') }}" class="btn-secondary flex-1 text-center">{{ $isAr ? 'إعادة ضبط' : 'Reset' }}</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Mobile FAB --}}
    <div class="fixed bottom-20 end-4 z-[70] lg:hidden" x-show="!filterOpen">
        <button @click="filterOpen = true"
            class="flex items-center gap-2 rounded-full bg-primary-600 px-5 py-3 font-bold text-white shadow-xl shadow-primary-600/30 active:scale-95"
            aria-label="{{ $isAr ? 'فتح الفلاتر' : 'Open filters' }}">
            <i data-lucide="sliders-horizontal" class="h-4 w-4" aria-hidden="true"></i>
            <span class="text-sm">{{ $isAr ? 'فلتر' : 'Filter' }}</span>
        </button>
    </div>
</div>
@endsection
