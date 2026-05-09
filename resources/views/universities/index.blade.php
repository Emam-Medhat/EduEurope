@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-orange-50/30">

    <!-- ====== HERO ====== -->
    <section class="relative pt-16 pb-24 lg:pt-24 lg:pb-32 overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-full" style="background-image: radial-gradient(circle at 2px 2px, rgb(226 232 240) 1px, transparent 0); background-size: 40px 40px; opacity: 0.4;"></div>
        <div class="absolute top-10 right-0 w-1/3 h-80 bg-orange-300/20 rounded-full blur-[100px]"></div>
        <div class="absolute bottom-0 left-0 w-1/2 h-80 bg-amber-300/20 rounded-full blur-[100px]"></div>

        <div class="px-2.5 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 bg-orange-100 text-orange-700 rounded-full text-xs font-bold uppercase tracking-wider mb-6 shadow-sm">
                <i data-lucide="trophy" class="w-4 h-4"></i>
                {{ \App\Helpers\TranslationHelper::translate('universities.hero.badge') }}
            </div>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold bg-gradient-to-r from-orange-600 via-amber-600 to-yellow-600 bg-clip-text text-transparent mb-6 leading-tight">
                {{ \App\Helpers\TranslationHelper::translate('universities.hero.title') }}
            </h1>
            <p class="text-lg md:text-xl text-slate-600 max-w-2xl mx-auto leading-relaxed">
                {{ \App\Helpers\TranslationHelper::translate('universities.hero.description') }}
            </p>
        </div>
    </section>

    <!-- ====== MAIN LAYOUT (Sidebar + Content) ====== -->
    <div class="px-2.5 pb-24 -mt-8 relative z-20" style="margin:20px">
        <div class="flex flex-col lg:flex-row gap-8">

            <!-- ====== SIDEBAR FILTERS ====== -->
            <!-- Mobile drawer overlay -->
            <div id="filterOverlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden lg:hidden" onclick="toggleMobileFilters()"></div>

            <aside id="filterSidebar"
                class="fixed inset-y-0 left-0 w-80 bg-white border-r border-slate-200 shadow-2xl transform -translate-x-full transition-transform duration-300 lg:translate-x-0 lg:static lg:w-72 lg:bg-white/80 lg:backdrop-blur-xl lg:rounded-3xl lg:border lg:border-slate-200/60 lg:shadow-xl lg:h-fit lg:sticky lg:top-24 z-50 overflow-y-auto">
                <div class="p-6 space-y-8">
                    <!-- Mobile header + close -->
                    <div class="flex items-center justify-between lg:hidden">
                        <h3 class="text-lg font-bold text-slate-900">Filters</h3>
                        <button onclick="toggleMobileFilters()" class="p-2 rounded-xl hover:bg-slate-100 transition">
                            <i data-lucide="x" class="w-5 h-5 text-slate-600"></i>
                        </button>
                    </div>

                    <form action="{{ route('universities.index') }}" method="GET" id="filterForm" class="space-y-8">

                        <!-- Search -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-900 mb-3">
                                <i data-lucide="search" class="w-4 h-4 text-orange-500"></i>
                                {{ \App\Helpers\TranslationHelper::translate('common.search') }}
                            </label>
                            <div class="relative">
                                <input type="text" name="q" value="{{ request('q') }}"
                                    placeholder="University name, city..."
                                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" />
                                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                            </div>
                        </div>

                        <!-- Sort -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-900 mb-3">
                                <i data-lucide="arrow-up-down" class="w-4 h-4 text-orange-500"></i>
                                {{ \App\Helpers\TranslationHelper::translate('common.sort') }}
                            </label>
                            <select name="sort" onchange="document.getElementById('filterForm').submit()"
                                class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all appearance-none cursor-pointer">
                                <option value="ranking" {{ request('sort') == 'ranking' ? 'selected' : '' }}>Top Ranked</option>
                                <option value="cheapest" {{ request('sort') == 'cheapest' ? 'selected' : '' }}>Cheapest Tuition</option>
                                <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Added</option>
                            </select>
                        </div>

                        <!-- Country -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-900 mb-3">
                                <i data-lucide="globe" class="w-4 h-4 text-orange-500"></i>
                                {{ \App\Helpers\TranslationHelper::translate('scholarships.country') }}
                            </label>
                            <select name="country" onchange="document.getElementById('filterForm').submit()"
                                class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all appearance-none cursor-pointer">
                                <option value="">All Countries</option>
                                @foreach($countries as $c)
                                <option value="{{ $c->slug }}" {{ request('country') == $c->slug ? 'selected' : '' }}>
                                    {{ app()->getLocale() == 'ar' && $c->name_ar ? $c->name_ar : $c->name_en }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Tuition Range -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-900 mb-3">
                                <i data-lucide="banknote" class="w-4 h-4 text-orange-500"></i>
                                Tuition Fee (EUR / year)
                            </label>
                            <div class="px-1">
                                <div class="relative h-2 bg-slate-200 rounded-full mb-4">
                                    <div id="rangeTrack" class="absolute h-full bg-gradient-to-r from-orange-500 to-amber-500 rounded-full" style="left: 0%; right: 0%;"></div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <input type="number" name="tuition_min" value="{{ request('tuition_min') }}"
                                        placeholder="Min" min="0" max="100000"
                                        class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-center focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all"
                                        onchange="updateRangeTrack(); document.getElementById('filterForm').submit();" />
                                    <span class="text-slate-400 font-medium">-</span>
                                    <input type="number" name="tuition_max" value="{{ request('tuition_max') }}"
                                        placeholder="Max" min="0" max="100000"
                                        class="w-full py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-center focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all"
                                        onchange="updateRangeTrack(); document.getElementById('filterForm').submit();" />
                                </div>
                            </div>
                        </div>

                        <!-- Field of Study -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-900 mb-3">
                                <i data-lucide="book-open" class="w-4 h-4 text-orange-500"></i>
                                Field of Study
                            </label>
                            <select name="field" onchange="document.getElementById('filterForm').submit()"
                                class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all appearance-none cursor-pointer">
                                <option value="">All Fields</option>
                                @foreach($fields as $f)
                                <option value="{{ $f->slug }}" {{ request('field') == $f->slug ? 'selected' : '' }}>
                                    {{ $f->name_en }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Scholarships -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-900 mb-3">
                                <i data-lucide="award" class="w-4 h-4 text-orange-500"></i>
                                Scholarships
                            </label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-orange-300 cursor-pointer transition-all bg-white">
                                    <input type="radio" name="scholarships" value="" {{ !request('scholarships') ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()"
                                        class="w-4 h-4 text-orange-600 border-slate-300 focus:ring-orange-500" />
                                    <span class="text-sm font-medium text-slate-700">Any</span>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-orange-300 cursor-pointer transition-all bg-white">
                                    <input type="radio" name="scholarships" value="yes" {{ request('scholarships') == 'yes' ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()"
                                        class="w-4 h-4 text-orange-600 border-slate-300 focus:ring-orange-500" />
                                    <span class="text-sm font-medium text-slate-700">Available</span>
                                </label>
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-orange-300 cursor-pointer transition-all bg-white">
                                    <input type="radio" name="scholarships" value="fully_funded" {{ request('scholarships') == 'fully_funded' ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()"
                                        class="w-4 h-4 text-orange-600 border-slate-300 focus:ring-orange-500" />
                                    <span class="text-sm font-medium text-slate-700">Fully Funded</span>
                                </label>
                            </div>
                        </div>

                        <!-- Institution Type -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-900 mb-3">
                                <i data-lucide="building-2" class="w-4 h-4 text-orange-500"></i>
                                Institution Type
                            </label>
                            <div class="space-y-2">
                                @foreach(['public' => 'Public University', 'private' => 'Private University', 'technical' => 'Technical Institute', 'research' => 'Research University'] as $val => $label)
                                <label class="flex items-center gap-3 p-3 rounded-xl border border-slate-200 hover:border-orange-300 cursor-pointer transition-all bg-white">
                                    <input type="checkbox" name="type[]" value="{{ $val }}"
                                        {{ in_array($val, (array) request('type', [])) ? 'checked' : '' }}
                                        onchange="document.getElementById('filterForm').submit()"
                                        class="w-4 h-4 text-orange-600 rounded border-slate-300 focus:ring-orange-500" />
                                    <span class="text-sm font-medium text-slate-700">{{ $label }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Reset -->
                        <a href="{{ route('universities.index') }}"
                            class="flex items-center justify-center gap-2 w-full py-3.5 text-sm font-bold text-rose-600 bg-rose-50 border border-rose-200 rounded-xl hover:bg-rose-100 transition-all">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                            Reset All Filters
                        </a>
                    </form>
                </div>
            </aside>

            <!-- ====== CONTENT AREA ====== -->
            <main class="flex-1 min-w-0">
                <!-- Top Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                    <div class="flex items-center gap-3">
                        <span class="text-3xl font-black text-orange-600">{{ $universities->total() }}</span>
                        <span class="text-slate-600 font-medium">{{ \App\Helpers\TranslationHelper::translate('universities.stats.universities') }}</span>
                        @if(request()->anyFilled(['q','country','type','tuition_min','tuition_max','field','scholarships','sort']))
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 bg-orange-50 text-orange-700 rounded-full text-xs font-bold border border-orange-100">
                            <span class="w-1.5 h-1.5 bg-orange-500 rounded-full animate-pulse"></span>
                            Filters Active
                        </span>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- Mobile filter toggle -->
                        <button onclick="toggleMobileFilters()"
                            class="lg:hidden flex items-center gap-2 px-5 py-3 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 shadow-sm hover:border-orange-300 transition-all">
                            <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                            Filters
                            @if(request()->anyFilled(['q','country','type','tuition_min','tuition_max','field','scholarships']))
                            <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                            @endif
                        </button>

                        <!-- Quick sort (mobile/desktop) -->
                        <select name="sort" form="filterForm"
                            onchange="document.getElementById('filterForm').submit()"
                            class="lg:hidden py-3 px-4 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none appearance-none">
                            <option value="ranking" {{ request('sort') == 'ranking' ? 'selected' : '' }}>Top Ranked</option>
                            <option value="cheapest" {{ request('sort') == 'cheapest' ? 'selected' : '' }}>Cheapest</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Popular</option>
                        </select>
                    </div>
                </div>

                <!-- Active Filter Chips -->
                @php
                $activeFilters = [];
                if(request('q')) $activeFilters[] = ['key'=>'q','label'=>'Search: '.request('q')];
                if(request('country')) { $c = $countries->firstWhere('slug', request('country')); $activeFilters[] = ['key'=>'country','label'=>$c?->name_en ?? request('country')]; }
                if(request('field')) { $f = $fields->firstWhere('slug', request('field')); $activeFilters[] = ['key'=>'field','label'=>$f?->name_en ?? request('field')]; }
                if(request('tuition_min') || request('tuition_max')) $activeFilters[] = ['key'=>'tuition','label'=>'€'.request('tuition_min','0').'-€'.request('tuition_max','∞')];
                if(request('scholarships')) $activeFilters[] = ['key'=>'scholarships','label'=>ucfirst(str_replace('_',' ',request('scholarships')))];
                @endphp
                @if(count($activeFilters))
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach($activeFilters as $filter)
                    <a href="{{ route('universities.index', request()->except($filter['key'] == 'tuition' ? ['tuition_min','tuition_max'] : $filter['key'])) }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-orange-50 text-orange-700 rounded-lg text-xs font-bold border border-orange-100 hover:bg-orange-100 transition-all">
                        {{ $filter['label'] }}
                        <i data-lucide="x" class="w-3 h-3"></i>
                    </a>
                    @endforeach
                </div>
                @endif

                @if($universities->count() > 0)
                    <!-- Skeleton (shown briefly, hidden by JS when images loaded) -->
                    <div id="skeletonGrid" class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-16">
                        @for($i = 0; $i < min(6, $universities->count()); $i++)
                        <div class="bg-white rounded-3xl border border-slate-100 shadow-lg overflow-hidden">
                            <div class="h-48 bg-slate-200 shimmer"></div>
                            <div class="p-6 space-y-4">
                                <div class="h-5 bg-slate-200 rounded-lg shimmer w-3/4"></div>
                                <div class="h-4 bg-slate-200 rounded-lg shimmer w-1/2"></div>
                                <div class="flex gap-3">
                                    <div class="h-8 bg-slate-200 rounded-xl shimmer flex-1"></div>
                                    <div class="h-8 bg-slate-200 rounded-xl shimmer flex-1"></div>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <!-- Real Grid -->
                    <div id="realGrid" class="grid md:grid-cols-2 xl:grid-cols-4 gap-6 mb-16">
                        @foreach($universities as $uni)
                        <article class="group bg-white rounded-3xl border border-slate-100 hover:border-orange-200 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden flex flex-col">
                            <!-- Image Header -->
                            <div class="relative h-52 overflow-hidden">
                                <img
                                    src="{{ $uni->cover_image ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&q=80&w=800' }}"
                                    alt="{{ $uni->name_en }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                    loading="lazy"
                                    onerror="this.src='https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&q=80&w=800'"
                                    onload="hideSkeleton()"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-slate-900/10 to-transparent"></div>

                                <!-- QS Badge -->
                                <div class="absolute top-4 left-4">
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-white/90 backdrop-blur-sm rounded-lg text-xs font-black text-slate-900 shadow-lg border border-white/50">
                                        <i data-lucide="trophy" class="w-3 h-3 text-orange-500"></i>
                                        QS #{{ $uni->qs_ranking ?: 'N/A' }}
                                    </span>
                                </div>

                                <!-- Scholarships indicator -->
                                @if($uni->scholarships_count > 0 || $uni->scholarships()->exists())
                                <div class="absolute top-4 right-4">
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-gradient-to-r from-emerald-500 to-teal-500 text-white rounded-lg text-xs font-bold shadow-lg">
                                        <i data-lucide="award" class="w-3 h-3"></i>
                                        Scholarships
                                    </span>
                                </div>
                                @endif
                            </div>

                            <!-- Body -->
                            <div class="p-6 flex flex-col flex-1">
                                <!-- Name -->
                                <a href="/universities/{{ $uni->slug }}" class="block mb-2">
                                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-orange-600 transition-colors leading-snug line-clamp-2">
                                        {{ app()->getLocale() == 'ar' && $uni->name_ar ? $uni->name_ar : $uni->name_en }}
                                    </h3>
                                </a>

                                <!-- Location -->
                                <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
                                    <img src="{{ $uni->country->flag_url }}" class="w-5 h-3.5 rounded object-cover shadow-sm" onerror="this.style.display='none'" />
                                    <span>{{ $uni->city }}, {{ $uni->country->name_en }}</span>
                                </div>

                                <!-- Program Tags -->
                                @if(isset($uni->programs) && $uni->programs->count() > 0)
                                <div class="flex flex-wrap gap-2 mb-5">
                                    @foreach($uni->programs->take(3) as $program)
                                    <span class="px-2.5 py-1 bg-slate-50 text-slate-600 text-xs font-semibold rounded-lg border border-slate-100">
                                        {{ $program->name_en }}
                                    </span>
                                    @endforeach
                                    @if($uni->programs->count() > 3)
                                    <span class="px-2.5 py-1 bg-orange-50 text-orange-600 text-xs font-bold rounded-lg border border-orange-100">+{{ $uni->programs->count() - 3 }}</span>
                                    @endif
                                </div>
                                @endif

                                <!-- Stats Row -->
                                <div class="grid grid-cols-2 gap-3 mb-5">
                                    <div class="p-3 bg-slate-50 rounded-xl text-center group-hover:bg-orange-50 transition-colors border border-slate-100">
                                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Tuition</div>
                                        <div class="text-sm font-bold text-slate-900">{{ $uni->tuition_min ? '€'.number_format($uni->tuition_min) : 'Varies' }}</div>
                                    </div>
                                    <div class="p-3 bg-slate-50 rounded-xl text-center group-hover:bg-amber-50 transition-colors border border-slate-100">
                                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Type</div>
                                        <div class="text-sm font-bold text-slate-900 capitalize">{{ $uni->type ?: 'Public' }}</div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-3 mt-auto">
                                    <a href="/universities/{{ $uni->slug }}"
                                        class="flex-1 py-3 bg-gradient-to-r from-slate-800 to-slate-900 text-white rounded-xl font-bold text-sm hover:from-orange-600 hover:to-amber-600 transition-all text-center shadow-md flex items-center justify-center gap-2 group/btn">
                                        <span>{{ \App\Helpers\TranslationHelper::translate('scholarships.view_details') }}</span>
                                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform"></i>
                                    </a>
                                    <a href="/compare?add={{ $uni->id }}"
                                        class="px-4 py-3 bg-slate-50 text-slate-600 rounded-xl hover:bg-orange-50 hover:text-orange-600 transition-all flex items-center justify-center border border-slate-200"
                                        title="Compare">
                                        <i data-lucide="scale" class="w-5 h-5"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center">
                        {{ $universities->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="py-24 text-center bg-white rounded-[40px] border-2 border-dashed border-slate-200 shadow-sm">
                        <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border border-slate-100">
                            <i data-lucide="search-x" class="w-10 h-10 text-slate-300"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">No Universities Found</h3>
                        <p class="text-slate-500 max-w-md mx-auto mb-8 leading-relaxed">
                            We couldn't find any institutions matching your filters. Try widening your search or clearing some filters.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-3 justify-center">
                            <a href="{{ route('universities.index') }}"
                                class="px-8 py-3.5 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-bold text-sm shadow-lg hover:shadow-xl hover:-translate-y-0.5 transition-all inline-flex items-center justify-center gap-2">
                                <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                                Clear All Filters
                            </a>
                        </div>
                    </div>
                @endif
            </main>
        </div>
    </div>
</div>

<!-- ====== STYLES ====== -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=DM+Sans:wght@400;500;600;700&display=swap');

    /* Skeleton shimmer */
    .shimmer {
        background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
    }
    @keyframes shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }

    /* Hide skeleton after content loads */
    #skeletonGrid.hidden-skeleton {
        display: none;
    }

    /* Custom scrollbar for sidebar */
    #filterSidebar::-webkit-scrollbar {
        width: 6px;
    }
    #filterSidebar::-webkit-scrollbar-track {
        background: transparent;
    }
    #filterSidebar::-webkit-scrollbar-thumb {
        background-color: #cbd5e1;
        border-radius: 20px;
    }

    /* Pagination styling override */
    .pagination {
        display: flex;
        gap: 0.5rem;
    }
    .pagination li a, .pagination li span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 2.5rem;
        height: 2.5rem;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 0.875rem;
    }
    .pagination li a {
        background: white;
        border: 1px solid #e2e8f0;
        color: #475569;
    }
    .pagination li a:hover {
        background: #fff7ed;
        border-color: #fdba74;
        color: #ea580c;
    }
    .pagination li.active span {
        background: linear-gradient(to right, #ea580c, #d97706);
        color: white;
        border: none;
    }
    .pagination li.disabled span {
        color: #cbd5e1;
        background: #f8fafc;
    }
</style>

<!-- ====== SCRIPTS ====== -->
<script>
    // Mobile sidebar toggle
    function toggleMobileFilters() {
        const sidebar = document.getElementById('filterSidebar');
        const overlay = document.getElementById('filterOverlay');
        const isOpen = !sidebar.classList.contains('-translate-x-full');

        if (isOpen) {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            document.body.style.overflow = '';
        } else {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    // Skeleton hide
    let loadedImages = 0;
    function hideSkeleton() {
        loadedImages++;
        const skeleton = document.getElementById('skeletonGrid');
        const realGrid = document.getElementById('realGrid');
        const totalCards = realGrid.querySelectorAll('article').length;

        if (loadedImages >= Math.min(totalCards, 3)) {
            skeleton.style.display = 'none';
            realGrid.style.opacity = '1';
        }
    }

    // Range track visual update
    function updateRangeTrack() {
        const min = parseFloat(document.querySelector('input[name="tuition_min"]').value) || 0;
        const max = parseFloat(document.querySelector('input[name="tuition_max"]').value) || 100000;
        const track = document.getElementById('rangeTrack');
        if (track) {
            const left = (min / 100000) * 100;
            const right = 100 - ((max / 100000) * 100);
            track.style.left = left + '%';
            track.style.right = right + '%';
        }
    }
    document.addEventListener('DOMContentLoaded', function() {
        updateRangeTrack();
        // Initially dim real grid
        const realGrid = document.getElementById('realGrid');
        if (realGrid) realGrid.style.opacity = '0.3';
        // Auto-hide skeleton after 1.5s max
        setTimeout(function() {
            const skeleton = document.getElementById('skeletonGrid');
            if (skeleton) skeleton.style.display = 'none';
            if (realGrid) realGrid.style.opacity = '1';
        }, 1200);
    });
</script>
@endsection