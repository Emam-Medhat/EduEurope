@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-amber-50">
    
    <!-- Hero Section - Asymmetric Design -->
    <section class="relative pt-32 pb-24 overflow-hidden">
        <!-- Sophisticated Background -->
        <div class="absolute inset-0 opacity-40">
            <div class="absolute top-0 left-0 w-full h-full" style="background-image: radial-gradient(circle at 2px 2px, rgb(148, 163, 184) 1px, transparent 0); background-size: 40px 40px;"></div>
        </div>
        <div class="absolute top-20 right-0 w-1/3 h-96 bg-gradient-to-br from-orange-400/20 to-amber-500/20 blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-1/2 h-96 bg-gradient-to-tr from-amber-400/20 to-yellow-500/20 blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <!-- Left: Content -->
                <div class="space-y-8 fade-in-up">
                    <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-white/80 backdrop-blur-md rounded-full border border-slate-200 shadow-sm">
                        <div class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></div>
                        <span class="text-sm font-semibold text-slate-700 tracking-wide">{{ \App\Helpers\TranslationHelper::translate('home.hero.subtitle') }}</span>
                    </div>

                    <h1 class="text-6xl lg:text-7xl xl:text-8xl font-bold leading-tight tracking-tight">
                        <span class="block text-slate-900" style="font-family: 'Playfair Display', serif;">{{ \App\Helpers\TranslationHelper::translate('home.hero.title_line1') }}</span>
                        <span class="block bg-gradient-to-r from-orange-600 via-amber-600 to-yellow-600 bg-clip-text text-transparent" style="font-family: 'Playfair Display', serif;">{{ \App\Helpers\TranslationHelper::translate('home.hero.title_line2') }}</span>
                    </h1>
                    
                    <p class="text-xl text-slate-600 leading-relaxed max-w-xl" style="font-family: 'DM Sans', sans-serif;">
                        {{ \App\Helpers\TranslationHelper::translate('home.hero.description') }}
                    </p>

                    <!-- Premium Search -->
                    <div class="relative max-w-xl">
                        <div class="absolute -inset-1 bg-gradient-to-r from-orange-500 to-amber-500 rounded-2xl opacity-20 blur-lg"></div>
                        <form action="/search" method="GET" class="relative">
                            <div class="flex items-center bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden transition-all hover:shadow-3xl">
                                <div class="flex-1 flex items-center px-6">
                                    <svg class="w-5 h-5 text-slate-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                    <input 
                                        type="text" 
                                        name="q"
                                        placeholder="{{ \App\Helpers\TranslationHelper::translate('home.hero.search.placeholder') }}" 
                                        class="w-full py-5 text-base text-slate-700 placeholder-slate-400 focus:outline-none"
                                        style="font-family: 'DM Sans', sans-serif;"
                                    />
                                </div>
                                <button type="submit" class="px-8 py-5 bg-gradient-to-r from-orange-600 to-amber-600 text-white font-semibold hover:from-orange-700 hover:to-amber-700 transition-all shadow-lg hover:shadow-xl">
                                    {{ \App\Helpers\TranslationHelper::translate('home.search.button') }}
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Trust Indicators -->
                    <div class="flex items-center gap-8 pt-4">
                        <div class="flex -space-x-3">
                            @for($i = 1; $i <= 5; $i++)
                            <div class="w-10 h-10 rounded-full border-2 border-white bg-gradient-to-br from-orange-400 to-amber-500 shadow-md"></div>
                            @endfor
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-slate-900" style="font-family: 'DM Sans', sans-serif;">{{ \App\Helpers\TranslationHelper::translate('home.trust.title') }}</p>
                            <div class="flex items-center gap-1 mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                @endfor
                                <span class="text-xs text-slate-500 ml-1">(4.9/5)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Stats Grid -->
                <div class="grid grid-cols-2 gap-6 fade-in-right">
                    @foreach($stats as $index => $stat)
                    <div class="group relative bg-white/60 backdrop-blur-lg rounded-3xl p-8 border border-white shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2" style="animation-delay: {{ $index * 100 }}ms;">
                        <div class="absolute inset-0 bg-gradient-to-br from-orange-500/5 to-amber-500/5 rounded-3xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                        <div class="relative">
                            <div class="text-5xl font-bold bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent mb-3" style="font-family: 'Playfair Display', serif;">
                                {{ $stat['value'] }}
                            </div>
                            <div class="text-sm font-medium text-slate-600 uppercase tracking-wider" style="font-family: 'DM Sans', sans-serif;">
                                {{ $stat['label'] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Value Proposition - Magazine Style -->
    <section class="py-32 bg-gradient-to-b from-white to-slate-50 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-amber-400/10 to-orange-500/10 rounded-full blur-3xl"></div>
        
        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative">
            <!-- Section Header -->
            <div class="max-w-3xl mb-20">
                <div class="inline-block px-4 py-1.5 bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider rounded-full mb-6">
                    {{ \App\Helpers\TranslationHelper::translate('home.why_choose.title') }}
                </div>
                <h2 class="text-5xl lg:text-6xl font-bold text-slate-900 mb-6 leading-tight" style="font-family: 'Playfair Display', serif;">
                    {{ \App\Helpers\TranslationHelper::translate('home.why_choose.subtitle') }}
                </h2>
                <p class="text-xl text-slate-600 leading-relaxed" style="font-family: 'DM Sans', sans-serif;">
                    {{ \App\Helpers\TranslationHelper::translate('home.why_choose.description') }}
                </p>
            </div>
            
            <!-- Benefits Grid - Asymmetric -->
            <div class="grid lg:grid-cols-12 gap-8">
                @foreach([
                    ['title' => \App\Helpers\TranslationHelper::translate('home.features.verified_data.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.features.verified_data.description'), 'icon' => 'shield-check', 'gradient' => 'from-emerald-500 to-teal-600', 'cols' => 'lg:col-span-5'],
                    ['title' => \App\Helpers\TranslationHelper::translate('home.features.real_time_alerts.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.features.real_time_alerts.description'), 'icon' => 'zap', 'gradient' => 'from-amber-500 to-orange-600', 'cols' => 'lg:col-span-7'],
                    ['title' => \App\Helpers\TranslationHelper::translate('home.features.global_network.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.features.global_network.description'), 'icon' => 'globe', 'gradient' => 'from-blue-500 to-cyan-600', 'cols' => 'lg:col-span-7'],
                    ['title' => \App\Helpers\TranslationHelper::translate('home.features.expert_support.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.features.expert_support.description'), 'icon' => 'users', 'gradient' => 'from-purple-500 to-pink-600', 'cols' => 'lg:col-span-5']
                ] as $value)
                <div class="group {{ $value['cols'] }} relative bg-white rounded-3xl p-10 border border-slate-200 shadow-lg hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 overflow-hidden">
                    <!-- Decorative Element -->
                    <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br {{ $value['gradient'] }} opacity-5 rounded-full blur-3xl group-hover:opacity-10 transition-opacity"></div>
                    
                    <div class="relative">
                        <!-- Icon -->
                        <div class="w-16 h-16 bg-gradient-to-br {{ $value['gradient'] }} rounded-2xl flex items-center justify-center mb-8 shadow-lg transform group-hover:scale-110 group-hover:rotate-3 transition-all">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                @if($value['icon'] === 'shield-check')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                @elseif($value['icon'] === 'zap')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                @elseif($value['icon'] === 'globe')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                @endif
                            </svg>
                        </div>
                        
                        <h3 class="text-2xl font-bold text-slate-900 mb-4" style="font-family: 'Playfair Display', serif;">
                            {{ $value['title'] }}
                        </h3>
                        <p class="text-slate-600 leading-relaxed" style="font-family: 'DM Sans', sans-serif;">
                            {{ $value['desc'] }}
                        </p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Countries - Editorial Layout -->
    <section class="py-32 bg-gradient-to-b from-white to-orange-50/40 relative overflow-hidden">
        <!-- Decorative soft blobs -->
        <div class="absolute top-20 right-0 w-96 h-96 bg-orange-200/30 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 left-0 w-96 h-96 bg-amber-200/30 rounded-full blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative">
            <!-- Section Header -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-8 mb-16">
                <div class="max-w-2xl">
                    <div class="inline-block px-4 py-1.5 bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider rounded-full mb-6">
                        {{ \App\Helpers\TranslationHelper::translate('home.destinations.title') }}
                    </div>
                    <h2 class="text-5xl lg:text-6xl font-bold text-slate-900 mb-6" style="font-family: 'Playfair Display', serif;">
                        {{ \App\Helpers\TranslationHelper::translate('home.destinations.subtitle') }}
                    </h2>
                    <p class="text-xl text-slate-600 leading-relaxed" style="font-family: 'DM Sans', sans-serif;">
                        {{ \App\Helpers\TranslationHelper::translate('home.destinations.description') }}
                    </p>
                </div>
                <a href="/countries" class="group inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-semibold hover:from-orange-700 hover:to-amber-700 transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1">
                    <span>{{ \App\Helpers\TranslationHelper::translate('home.destinations.explore_all') }}</span>
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>

            <!-- Countries Grid -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredCountries as $country)
                <a href="/countries/{{ $country->slug }}" class="group relative bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-3xl transition-all duration-700 hover:-translate-y-4 border border-slate-100">
                    <!-- Top: Official Flag as Cover -->
                    <div class="relative h-56 overflow-hidden bg-slate-100">
                        <img
                            src="{{ $country->flag_url }}"
                            alt="{{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }} flag"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000"
                            onerror="this.src='https://flagcdn.com/w640/{{ strtolower(substr($country->code ?? 'US', 0, 2)) }}.png'"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/30 to-transparent"></div>

                        <!-- Region badge on image -->
                        <span class="absolute top-4 right-4 px-3 py-1 bg-white/90 backdrop-blur-sm rounded-full text-slate-700 text-xs font-semibold border border-white/50 shadow-sm">
                            {{ $country->region }}
                        </span>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <!-- Country Name -->
                        <h3 class="text-2xl font-bold text-slate-900 mb-5 group-hover:text-orange-600 transition-colors" style="font-family: 'Playfair Display', serif;">
                            {{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }}
                        </h3>

                        <!-- Stats -->
                        <div class="flex gap-4">
                            <div class="flex-1 px-4 py-3 bg-orange-50 rounded-xl border border-orange-100">
                                <div class="text-orange-600 text-xs font-bold mb-1 uppercase tracking-wide">{{ \App\Helpers\TranslationHelper::translate('home.destinations.universities') }}</div>
                                <div class="text-slate-900 font-bold text-xl">{{ $country->universities_count ?? 0 }}</div>
                            </div>
                            <div class="flex-1 px-4 py-3 bg-amber-50 rounded-xl border border-amber-100">
                                <div class="text-amber-600 text-xs font-bold mb-1 uppercase tracking-wide">{{ \App\Helpers\TranslationHelper::translate('home.destinations.scholarships') }}</div>
                                <div class="text-slate-900 font-bold text-xl">{{ $country->scholarships_count ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Universities - Modern Cards with Images -->
    <section class="py-32 bg-gradient-to-b from-slate-50 to-white relative">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <!-- Section Header -->
            <div class="text-center max-w-3xl mx-auto mb-20">
                <div class="inline-block px-4 py-1.5 bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider rounded-full mb-6">
                    {{ \App\Helpers\TranslationHelper::translate('home.universities.title') }}
                </div>
                <h2 class="text-5xl lg:text-6xl font-bold text-slate-900 mb-6" style="font-family: 'Playfair Display', serif;">
                    {{ \App\Helpers\TranslationHelper::translate('home.universities.subtitle') }}
                </h2>
                <p class="text-xl text-slate-600 leading-relaxed" style="font-family: 'DM Sans', sans-serif;">
                    {{ \App\Helpers\TranslationHelper::translate('home.universities.description') }}
                </p>
            </div>

            <!-- Universities Grid with Images -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                @foreach($latestUniversities as $uni)
                <div class="group bg-white rounded-3xl border border-slate-200 hover:border-orange-300 shadow-xl hover:shadow-3xl transition-all duration-500 hover:-translate-y-3 overflow-hidden flex flex-col">
                    <!-- University Cover Image -->
                    <div class="relative h-56 overflow-hidden">
                        <img 
                            src="{{ $uni->cover_image ?? $uni->banner_url ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&q=80&w=800' }}" 
                            alt="{{ $uni->name_en }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            onerror="this.src='https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&q=80&w=800'"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
                        
                        <!-- Logo Overlay -->
                        <div class="absolute bottom-4 left-6 right-6 flex items-end justify-between">
                            <div class="w-20 h-20 bg-white rounded-2xl p-3 flex items-center justify-center shadow-2xl border-2 border-white transform group-hover:scale-110 transition-transform duration-300">
                                @if($uni->logo_url)
                                    <img src="{{ $uni->logo_url }}" alt="{{ $uni->name_en }}" class="max-w-full max-h-full object-contain" onerror="this.style.display='none'">
                                @else
                                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path>
                                    </svg>
                                @endif
                            </div>
                            <div class="px-4 py-2 bg-gradient-to-r from-orange-500 to-amber-500 text-white text-sm font-bold rounded-xl shadow-lg backdrop-blur-sm">
                                {{ \App\Helpers\TranslationHelper::translate('home.universities.ranking') }} #{{ $uni->qs_ranking }}
                            </div>
                        </div>
                    </div>
                    
                    <!-- Content -->
                    <div class="p-6 flex flex-col flex-1">
                        <!-- University Name -->
                        <a href="/universities/{{ $uni->slug }}" class="block mb-4">
                            <h3 class="text-xl font-bold text-slate-900 group-hover:text-orange-600 transition-colors line-clamp-2 leading-tight" style="font-family: 'DM Sans', sans-serif;">
                                {{ app()->getLocale() == 'ar' && $uni->name_ar ? $uni->name_ar : $uni->name_en }}
                            </h3>
                        </a>

                        <!-- Stats Row -->
                        <div class="flex items-center gap-4 mb-4 text-sm">
                            <div class="flex items-center gap-1.5 text-slate-600">
                                <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                <span style="font-family: 'DM Sans', sans-serif;">{{ app()->getLocale() == 'ar' && $uni->city_ar ? $uni->city_ar : $uni->city }}</span>
                            </div>
                            <div class="w-1 h-1 bg-slate-300 rounded-full"></div>
                            <div class="flex items-center gap-1.5 text-slate-600">
                                <svg class="w-4 h-4 text-amber-500" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                                </svg>
                                <span style="font-family: 'DM Sans', sans-serif;">{{ $uni->rating ?? '4.8' }}</span>
                            </div>
                        </div>

                        <!-- Programs Preview -->
                        @if(isset($uni->programs) && count($uni->programs) > 0)
                        <div class="flex flex-wrap gap-2 mb-4">
                            @foreach($uni->programs->take(3) as $program)
                            <span class="px-3 py-1 bg-slate-100 text-slate-600 text-xs font-medium rounded-full">{{ app()->getLocale() == 'ar' && $program->name_ar ? $program->name_ar : $program->name_en }}</span>
                            @endforeach
                            @if(count($uni->programs) > 3)
                            <span class="px-3 py-1 bg-orange-50 text-orange-600 text-xs font-medium rounded-full">{{ \App\Helpers\TranslationHelper::translate('common.more') }} {{ count($uni->programs) - 3 }}</span>
                            @endif
                        </div>
                        @endif

                        <!-- CTA Button -->
                        <a href="/universities/{{ $uni->slug }}" class="mt-auto w-full py-4 bg-gradient-to-r from-slate-800 to-slate-900 text-white rounded-xl font-bold hover:from-orange-500 hover:to-amber-500 transition-all text-center shadow-lg hover:shadow-xl transform hover:scale-[1.02] flex items-center justify-center gap-2">
                            <span>{{ \App\Helpers\TranslationHelper::translate('common.view_details') }}</span>
                            <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- View All Button -->
            <div class="text-center">
                <a href="/universities" class="group inline-flex items-center gap-3 px-10 py-5 bg-slate-900 text-white rounded-2xl font-bold text-lg hover:bg-orange-600 transition-all shadow-xl hover:shadow-2xl hover:-translate-y-1">
                    <span>{{ \App\Helpers\TranslationHelper::translate('home.universities.explore_all') }}</span>
                    <svg class="w-6 h-6 transform group-hover:translate-x-2 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section - Premium -->
    <section class="py-32 relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900">
        <!-- Decorative Elements -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-0 left-0 w-full h-full" style="background-image: radial-gradient(circle at 2px 2px, rgb(255, 255, 255) 1px, transparent 0); background-size: 50px 50px;"></div>
        </div>
        <div class="absolute top-0 right-0 w-1/2 h-full bg-gradient-to-bl from-orange-500/20 to-transparent"></div>
        <div class="absolute bottom-0 left-0 w-1/2 h-full bg-gradient-to-tr from-amber-500/20 to-transparent"></div>
        
        <div class="max-w-5xl mx-auto px-6 lg:px-12 relative text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-3 px-5 py-2.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 mb-10">
                <div class="w-2 h-2 bg-orange-400 rounded-full animate-pulse"></div>
                <span class="text-sm font-semibold text-white tracking-wide">{{ \App\Helpers\TranslationHelper::translate('home.cta.subtitle') }}</span>
            </div>

            <h2 class="text-5xl lg:text-7xl font-bold text-white mb-8 leading-tight" style="font-family: 'Playfair Display', serif;">
                {{ \App\Helpers\TranslationHelper::translate('home.cta.title') }}<br/>
                <span class="bg-gradient-to-r from-orange-400 via-amber-400 to-yellow-400 bg-clip-text text-transparent">{{ \App\Helpers\TranslationHelper::translate('home.cta.subtitle2') }}</span>
            </h2>
            
            <p class="text-xl lg:text-2xl text-slate-300 mb-16 max-w-3xl mx-auto leading-relaxed" style="font-family: 'DM Sans', sans-serif;">
                {{ \App\Helpers\TranslationHelper::translate('home.cta.description') }}
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="/register" class="group px-10 py-5 bg-white text-slate-900 rounded-2xl font-bold text-lg hover:bg-orange-500 hover:text-white transition-all shadow-2xl hover:shadow-3xl hover:-translate-y-1 inline-flex items-center gap-3">
                    <span>{{ \App\Helpers\TranslationHelper::translate('home.cta.get_started') }}</span>
                    <svg class="w-5 h-5 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
                <a href="/about" class="px-10 py-5 bg-white/10 backdrop-blur-md text-white rounded-2xl font-bold text-lg hover:bg-white/20 transition-all border-2 border-white/30 hover:border-white/50 inline-flex items-center gap-3">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>{{ \App\Helpers\TranslationHelper::translate('home.cta.watch_how') }}</span>
                </a>
            </div>

            <!-- Trust Badges -->
            <div class="mt-16 pt-16 border-t border-white/10">
                <p class="text-sm text-slate-400 mb-8 uppercase tracking-wider font-semibold">{{ \App\Helpers\TranslationHelper::translate('home.cta.trusted_by') }}</p>
                <div class="flex flex-wrap justify-center items-center gap-12 opacity-60">
                    @for($i = 1; $i <= 5; $i++)
                    <div class="w-32 h-12 bg-white/5 rounded-lg"></div>
                    @endfor
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Custom Fonts & Animations -->
<style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700;800;900&family=DM+Sans:wght@400;500;600;700&display=swap');
    
    /* Smooth Animations */
    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fade-in-right {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .fade-in-up {
        animation: fade-in-up 0.8s ease-out forwards;
    }
    
    .fade-in-right {
        animation: fade-in-right 0.8s ease-out forwards;
    }
    
    /* Smooth Scrolling */
    html {
        scroll-behavior: smooth;
    }
    
    /* Enhanced Shadows */
    .shadow-3xl {
        box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
    }
    
    /* Text Selection */
    ::selection {
        background-color: rgba(251, 146, 60, 0.3);
        color: inherit;
    }
    
    /* Smooth Transitions */
    * {
        transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
    }
</style>

<!-- Initialize Lucide Icons (if using) -->
<script>
    // Optional: Add any interactive enhancements here
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth reveal on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        document.querySelectorAll('section').forEach(section => {
            section.style.opacity = '0';
            section.style.transform = 'translateY(20px)';
            section.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
            observer.observe(section);
        });
    });
</script>
@endsection