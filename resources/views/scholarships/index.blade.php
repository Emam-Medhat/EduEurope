@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-amber-50">

    <!-- ====== HERO ====== -->
    <!-- ====== HERO ====== -->
    <section class="relative min-h-[600px] flex items-center pt-24 pb-32 overflow-hidden bg-slate-900 text-white">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0">
            <img src="{{ asset('images/scholarship-hero.png') }}" class="w-full h-full object-cover opacity-40 scale-105" alt="Background">
            <div class="absolute inset-0 bg-gradient-to-br from-orange-600/40 via-slate-900/90 to-slate-900"></div>
        </div>
        
        <!-- Decorative Elements -->
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-l from-orange-500/10 to-transparent"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-orange-500/20 rounded-full blur-[120px]"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="text-left">
                    <!-- Hero Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-md text-orange-400 rounded-full text-xs font-bold uppercase tracking-widest mb-6 border border-white/10">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                        </span>
                        {{ \App\Helpers\TranslationHelper::translate('scholarships.hero.badge') }}
                    </div>
                    
                    <!-- Scholarship Title -->
                    <h1 class="text-5xl md:text-7xl font-black mb-6 leading-[1.1]">
                        {{ \App\Helpers\TranslationHelper::translate('scholarships.title') }}
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-400 to-amber-300">
                            2026
                        </span>
                    </h1>
                    
                    <!-- Subtitle -->
                    <p class="text-xl text-slate-300 max-w-xl leading-relaxed mb-10">
                        {{ \App\Helpers\TranslationHelper::translate('scholarships.description') }}
                    </p>

                    <!-- Stats in Hero -->
                    <div class="flex flex-wrap gap-8 items-center">
                        <div class="flex flex-col">
                            <span class="text-3xl font-black text-white">€500M+</span>
                            <span class="text-sm text-slate-400 uppercase tracking-wider font-bold">Total Funding</span>
                        </div>
                        <div class="w-px h-12 bg-white/10 hidden md:block"></div>
                        <div class="flex flex-col">
                            <span class="text-3xl font-black text-white">{{ App\Models\Scholarship::count() }}+</span>
                            <span class="text-sm text-slate-400 uppercase tracking-wider font-bold">Scholarships</span>
                        </div>
                        <div class="w-px h-12 bg-white/10 hidden md:block"></div>
                        <div class="flex flex-col">
                            <span class="text-3xl font-black text-white">50+</span>
                            <span class="text-sm text-slate-400 uppercase tracking-wider font-bold">Countries</span>
                        </div>
                    </div>
                </div>

                <!-- Floating Search Card -->
                <div class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-orange-600 to-amber-600 rounded-[2.5rem] blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative bg-white/10 backdrop-blur-2xl border border-white/20 p-8 md:p-10 rounded-[2.5rem] shadow-2xl">
                        <h3 class="text-2xl font-bold mb-6 flex items-center gap-3">
                            <i data-lucide="search" class="text-orange-500"></i>
                            Quick Search
                        </h3>
                        <form action="{{ route('scholarships.index') }}" method="GET" class="space-y-4">
                            <div class="relative">
                                <input type="text" name="q" value="{{ request('q') }}" 
                                    placeholder="Keyword, Field, or University..." 
                                    class="w-full pl-12 pr-4 py-4 bg-white/5 border border-white/10 rounded-2xl text-white placeholder-white/40 focus:bg-white/10 focus:border-orange-500/50 focus:ring-4 focus:ring-orange-500/10 outline-none transition-all">
                                <i data-lucide="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-white/40"></i>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <select name="country" class="w-full px-4 py-4 bg-white/5 border border-white/10 rounded-2xl text-white/80 focus:bg-white/10 focus:border-orange-500/50 outline-none transition-all appearance-none cursor-pointer">
                                    <option value="" class="text-slate-900">All Countries</option>
                                    @foreach($countries as $c)
                                        <option value="{{ $c }}" {{ request('country') == $c ? 'selected' : '' }} class="text-slate-900">{{ $c }}</option>
                                    @endforeach
                                </select>
                                <select name="degree" class="w-full px-4 py-4 bg-white/5 border border-white/10 rounded-2xl text-white/80 focus:bg-white/10 focus:border-orange-500/50 outline-none transition-all appearance-none cursor-pointer">
                                    <option value="" class="text-slate-900">All Degrees</option>
                                    @foreach($degrees as $d)
                                        <option value="{{ $d }}" {{ request('degree') == $d ? 'selected' : '' }} class="text-slate-900">{{ $d }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-black text-lg hover:shadow-[0_0_30px_rgba(234,88,12,0.4)] hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                                Find Scholarships
                                <i data-lucide="arrow-right" class="w-5 h-5"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== MAIN CONTENT (Sidebar + Grid) ====== -->
    <div class="container mx-auto px-6 py-12 relative z-20 -mt-16">
        <div class="flex flex-col lg:flex-row gap-10">

            <!-- ====== SIDEBAR FILTERS ====== -->
            <!-- Mobile drawer overlay -->
            <div id="filterOverlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-40 hidden lg:hidden" onclick="toggleMobileFilters()"></div>

            <aside id="filterSidebar"
                class="fixed inset-y-0 left-0 w-80 bg-white border-r border-slate-200 shadow-2xl transform -translate-x-full transition-transform duration-300 lg:translate-x-0 lg:static lg:w-80 lg:bg-white/90 lg:backdrop-blur-2xl lg:rounded-[2rem] lg:border lg:border-white/20 lg:shadow-2xl lg:h-fit lg:sticky lg:top-28 z-50 overflow-y-auto">
                <div class="p-6 space-y-8">
                    <!-- Mobile header + close -->
                    <div class="flex items-center justify-between lg:hidden">
                        <h3 class="text-lg font-bold text-slate-900">Filters</h3>
                        <button onclick="toggleMobileFilters()" class="p-2 rounded-xl hover:bg-slate-100 transition">
                            <i data-lucide="x" class="w-5 h-5 text-slate-600"></i>
                        </button>
                    </div>

                    <form action="{{ route('scholarships.index') }}" method="GET" id="filterForm" class="space-y-8">

                        <!-- Search -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-semibold text-gray-900 mb-3">
                                <i data-lucide="search" class="w-4 h-4 text-indigo-600"></i>
                                Search Scholarships
                            </label>
                            <div class="relative">
                                <input type="text" name="q" value="{{ request('q') }}"
                                    placeholder="Scholarship name, field..."
                                    class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all" />
                                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                            </div>
                        </div>

                        <!-- Sort -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-900 mb-3">
                                <i data-lucide="arrow-up-down" class="w-4 h-4 text-orange-500"></i>
                                Sort By
                            </label>
                            <select name="sort" onchange="document.getElementById('filterForm').submit()"
                                class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all appearance-none cursor-pointer">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Added</option>
                                <option value="deadline" {{ request('sort') == 'deadline' ? 'selected' : '' }}>Deadline Soon</option>
                                <option value="funding_amount" {{ request('sort') == 'funding_amount' ? 'selected' : '' }}>Highest Value</option>
                                <option value="popularity" {{ request('sort') == 'popularity' ? 'selected' : '' }}>Most Popular</option>
                            </select>
                        </div>

                        <!-- Country -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-semibold text-gray-900 mb-3">
                                <i data-lucide="globe" class="w-4 h-4 text-indigo-600"></i>
                                Country
                            </label>
                            <select name="country" class="w-full pl-10 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all appearance-none cursor-pointer">
                                <option value="">All Countries</option>
                                @foreach($countries as $c)
                                    <option value="{{ $c }}" {{ request('country') == $c ? 'selected' : '' }}>{{ $c }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Degree Level -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-semibold text-gray-900 mb-3">
                                <i data-lucide="graduation-cap" class="w-4 h-4 text-indigo-600"></i>
                                Degree Level
                            </label>
                            <select name="degree" class="w-full pl-10 pr-4 py-3 bg-white border border-gray-200 rounded-xl text-sm font-medium text-gray-700 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition-all appearance-none cursor-pointer">
                                <option value="">All Degrees</option>
                                @foreach($degrees as $d)
                                    <option value="{{ $d }}" {{ request('degree') == $d ? 'selected' : '' }}>{{ $d }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Funding Type -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-semibold text-gray-900 mb-3">
                                <i data-lucide="banknote" class="w-4 h-4 text-indigo-600"></i>
                                Funding Type
                            </label>
                            <div class="space-y-2">
                                <label class="flex items-center gap-3 cursor-pointer hover:bg-indigo-50 p-3 rounded-xl transition-colors">
                                    <input type="radio" name="funding" value="" {{ !request('funding') ? 'checked' : '' }} class="text-indigo-600 focus:ring-indigo-500" />
                                    <span class="text-sm font-medium">All Types</span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer hover:bg-emerald-50 p-3 rounded-xl transition-colors">
                                    <input type="radio" name="funding" value="full" {{ request('funding') == 'full' ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500" />
                                    <span class="text-sm font-medium flex items-center gap-2">
                                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                                        Fully Funded
                                    </span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer hover:bg-amber-50 p-3 rounded-xl transition-colors">
                                    <input type="radio" name="funding" value="partial" {{ request('funding') == 'partial' ? 'checked' : '' }} class="text-amber-600 focus:ring-amber-500" />
                                    <span class="text-sm font-medium flex items-center gap-2">
                                        <span class="w-2 h-2 bg-amber-500 rounded-full"></span>
                                        Partial Funding
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Deadline Filter -->
                        <div>
                            <label class="flex items-center gap-2 text-sm font-bold text-slate-900 mb-3">
                                <i data-lucide="calendar" class="w-4 h-4 text-orange-500"></i>
                                Deadline
                            </label>
                            <select name="deadline" onchange="document.getElementById('filterForm').submit()"
                                class="w-full pl-4 pr-10 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none transition-all appearance-none cursor-pointer">
                                <option value="">All Deadlines</option>
                                <option value="upcoming" {{ request('deadline') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                                <option value="urgent" {{ request('deadline') == 'urgent' ? 'selected' : '' }}>Urgent (≤ 30 days)</option>
                                <option value="this_month" {{ request('deadline') == 'this_month' ? 'selected' : '' }}>This Month</option>
                            </select>
                        </div>

                        <!-- Reset -->
                        <a href="{{ route('scholarships.index') }}"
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
                        <span class="text-3xl font-black text-orange-600">{{ $scholarships->total() }}</span>
                        <span class="text-slate-600 font-medium">Scholarships Found</span>
                        @if(request()->anyFilled(['q','country','funding','degree','deadline','sort']))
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
                            @if(request()->anyFilled(['q','country','funding','degree','deadline']))
                            <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                            @endif
                        </button>

                        <!-- Quick sort (mobile) -->
                        <select name="sort" form="filterForm"
                            onchange="document.getElementById('filterForm').submit()"
                            class="lg:hidden py-3 px-4 bg-white border border-slate-200 rounded-xl text-sm font-bold text-slate-700 focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 outline-none appearance-none">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="deadline" {{ request('sort') == 'deadline' ? 'selected' : '' }}>Deadline</option>
                            <option value="funding_amount" {{ request('sort') == 'funding_amount' ? 'selected' : '' }}>Value</option>
                        </select>
                    </div>
                </div>

                <!-- Active Filter Chips -->
                @php
                $activeFilters = [];
                if(request('q')) $activeFilters[] = ['key'=>'q','label'=>'Search: '.request('q')];
                if(request('country')) $activeFilters[] = ['key'=>'country','label'=>request('country')];
                if(request('degree')) $activeFilters[] = ['key'=>'degree','label'=>request('degree')];
                if(request('funding')) $activeFilters[] = ['key'=>'funding','label'=>ucfirst(request('funding')).' Funding'];
                if(request('deadline')) $activeFilters[] = ['key'=>'deadline','label'=>ucfirst(str_replace('_',' ',request('deadline')))];
                @endphp
                @if(count($activeFilters))
                <div class="flex flex-wrap gap-2 mb-6">
                    @foreach($activeFilters as $filter)
                    <a href="{{ route('scholarships.index', request()->except($filter['key'])) }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-orange-50 text-orange-700 rounded-lg text-xs font-bold border border-orange-100 hover:bg-orange-100 transition-all">
                        {{ $filter['label'] }}
                        <i data-lucide="x" class="w-3 h-3"></i>
                    </a>
                    @endforeach
                </div>
                @endif

                @if($scholarships->count() > 0)
                    <!-- Skeleton -->
                    <div id="skeletonGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mx-8 mb-16">
                        @for($i = 0; $i < min(6, $scholarships->count()); $i++)
                        <div class="bg-white rounded-3xl border border-slate-100 shadow-lg overflow-hidden">
                            <div class="h-48 bg-slate-200 shimmer"></div>
                            <div class="p-6 space-y-4">
                                <div class="h-5 bg-slate-200 rounded-lg shimmer w-3/4"></div>
                                <div class="h-4 bg-slate-200 rounded-lg shimmer w-1/2"></div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="h-12 bg-slate-100 rounded-xl shimmer"></div>
                                    <div class="h-12 bg-slate-100 rounded-xl shimmer"></div>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>

                    <!-- Real Grid -->
                    <div id="realGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mx-8" style="opacity: 0.3;">
                        @foreach($scholarships as $sc)
                        <article class="group bg-white rounded-3xl border border-slate-100 hover:border-orange-200 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden flex flex-col">
                            <!-- Image Header -->
                            <div class="relative h-48 overflow-hidden bg-slate-100">
                                @php
                                    $imageUrl = null;
                                    if($sc->image_url) $imageUrl = $sc->image_url;
                                    elseif($sc->image) $imageUrl = $sc->image;
                                    elseif($sc->banner_image) $imageUrl = $sc->banner_image;
                                    elseif($sc->featured_image) $imageUrl = $sc->featured_image;
                                @endphp
                                @if($imageUrl)
                                    <img
                                        src="{{ asset($imageUrl) }}"
                                        alt="{{ $sc->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                        loading="lazy"
                                        onerror="this.parentElement.innerHTML='<div class=\\'w-full h-full bg-gradient-to-br from-indigo-100 to-blue-50 flex items-center justify-center\\'><i data-lucide=\\'graduation-cap\\' class=\\'w-12 h-12 text-indigo-300\\'></i></div>'"
                                        onload="hideSkeleton()"
                                    />
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-indigo-100 to-blue-50 flex items-center justify-center">
                                        <i data-lucide="graduation-cap" class="w-12 h-12 text-indigo-300"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-slate-900/10 to-transparent"></div>

                                <!-- Funding Badge -->
                                <div class="absolute top-4 left-4">
                                    @php
                                        $badgeClass = match($sc->funding_type) {
                                            'full' => 'from-emerald-500 to-teal-500',
                                            'partial' => 'from-orange-500 to-amber-500',
                                            default => 'from-slate-500 to-slate-600'
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-gradient-to-r {{ $badgeClass }} text-white rounded-lg text-xs font-bold shadow-lg">
                                        <i data-lucide="banknote" class="w-3 h-3"></i>
                                        {{ ucfirst($sc->funding_type) }} Funded
                                    </span>
                                </div>

                                <!-- Urgent Badge -->
                                @if($sc->deadline && \Carbon\Carbon::parse($sc->deadline)->diffInDays(now()) <= 30)
                                <div class="absolute top-4 right-4">
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 bg-rose-500 text-white rounded-lg text-xs font-bold shadow-lg animate-pulse">
                                        <i data-lucide="clock" class="w-3 h-3"></i>
                                        Urgent
                                    </span>
                                </div>
                                @endif
                            </div>

                            <!-- Body -->
                            <div class="p-6 flex flex-col flex-1">
                                <!-- Title -->
                                <a href="{{ route('scholarships.show', $sc->slug) }}" class="block mb-2">
                                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-orange-600 transition-colors leading-snug line-clamp-2">
                                        {{ app()->getLocale() == 'ar' && $sc->title_ar ? $sc->title_ar : $sc->title }}
                                    </h3>
                                </a>

                                <!-- Provider -->
                                <div class="flex items-center gap-2 text-sm text-slate-500 mb-4">
                                    <i data-lucide="building-2" class="w-4 h-4 text-orange-400"></i>
                                    <span class="line-clamp-1">{{ $sc->provider_name ?: ($sc->university->name_en ?? 'Organization') }}</span>
                                </div>

                                <!-- Stats Hub -->
                                <div class="grid grid-cols-2 gap-3 mb-5">
                                    <div class="p-3 bg-slate-50 rounded-xl text-center group-hover:bg-orange-50 transition-colors border border-slate-100">
                                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Country</div>
                                        <div class="text-sm font-bold text-slate-900 line-clamp-1">
                                            {{ app()->getLocale() == 'ar' && $sc->country->name_ar ? $sc->country->name_ar : ($sc->country->name_en ?? 'Europe') }}
                                        </div>
                                    </div>
                                    <div class="p-3 bg-slate-50 rounded-xl text-center group-hover:bg-amber-50 transition-colors border border-slate-100">
                                        <div class="text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Value</div>
                                        <div class="text-sm font-bold text-slate-900">{{ $sc->total_value ? '€'.number_format($sc->total_value) : 'Varies' }}</div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-3 mt-auto">
                                    <a href="{{ route('scholarships.show', $sc->slug) }}"
                                        class="flex-1 py-3 bg-gradient-to-r from-slate-800 to-slate-900 text-white rounded-xl font-bold text-sm hover:from-orange-600 hover:to-amber-600 transition-all text-center shadow-md flex items-center justify-center gap-2 group/btn">
                                        <span>View Details</span>
                                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover/btn:translate-x-1 transition-transform"></i>
                                    </a>
                                    @if($sc->application_link)
                                    <a href="{{ $sc->application_link }}" target="_blank"
                                        class="px-4 py-3 bg-slate-50 text-slate-600 rounded-xl hover:bg-orange-50 hover:text-orange-600 transition-all flex items-center justify-center border border-slate-200"
                                        title="External Link">
                                        <i data-lucide="external-link" class="w-5 h-5"></i>
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="flex justify-center">
                        {{ $scholarships->links() }}
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="py-24 text-center bg-white rounded-[40px] border-2 border-dashed border-slate-200 shadow-sm">
                        <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 shadow-inner border border-slate-100">
                            <i data-lucide="search-x" class="w-10 h-10 text-slate-300"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-slate-900 mb-3">No Scholarships Found</h3>
                        <p class="text-slate-500 max-w-md mx-auto mb-8 leading-relaxed">
                            We couldn't find any opportunities matching your filters. Try widening your search or clearing some filters.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-3 justify-center">
                            <a href="{{ route('scholarships.index') }}"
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
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&display=swap');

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
            if (skeleton) skeleton.style.display = 'none';
            if (realGrid) realGrid.style.opacity = '1';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Initially dim real grid
        const realGrid = document.getElementById('realGrid');
        if (realGrid) realGrid.style.opacity = '0.3';
        // Auto-hide skeleton after 1.5s max
        setTimeout(function() {
            const skeleton = document.getElementById('skeletonGrid');
            if (skeleton) skeleton.style.display = 'none';
            if (realGrid) realGrid.style.opacity = '1';
        }, 1200);

        // Initialize Lucide icons
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endsection

