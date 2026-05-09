@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white selection:bg-orange-100 selection:text-orange-700" {{ app()->getLocale() == 'ar' ? 'dir="rtl"' : '' }}>

    {{-- ====== 1. HERO SECTION (Critical) ====== --}}
    <section class="relative pt-24 pb-32 lg:pt-32 lg:pb-48 overflow-hidden bg-[#FBFBFC]">
        {{-- Abstract Background Patterns --}}
        <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-[800px] h-[800px] bg-gradient-to-br from-orange-100/40 to-amber-100/20 rounded-full blur-3xl opacity-60 transform -translate-y-1/2"></div>
            <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-gradient-to-tl from-blue-100/30 to-indigo-100/10 rounded-full blur-3xl opacity-40 transform translate-x-1/4 translate-y-1/4"></div>
            <div class="absolute inset-0" style="background-image: radial-gradient(circle at 2px 2px, rgba(0,0,0,0.02) 1px, transparent 0); background-size: 40px 40px;"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center max-w-4xl mx-auto mb-16">
                {{-- Badge --}}
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-white rounded-full shadow-xl shadow-slate-200/50 border border-slate-100 mb-8 animate-fade-in-up">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-orange-500"></span>
                    </span>
                    <span class="text-xs font-black uppercase tracking-widest text-slate-600">{{ \App\Helpers\TranslationHelper::translate('home.hero.badge') }}</span>
                </div>

                <h1 class="text-5xl lg:text-8xl font-black text-slate-900 leading-[1.1] tracking-tight mb-8 animate-fade-in-up">
                    {{ \App\Helpers\TranslationHelper::translate('home.hero.title_line1') }}
                    <span class="block bg-gradient-to-r from-orange-600 via-amber-600 to-orange-600 bg-clip-text text-transparent bg-[length:200%_auto] animate-gradient-flow">
                        {{ \App\Helpers\TranslationHelper::translate('home.hero.title_line2') }}
                    </span>
                </h1>

                <p class="text-lg lg:text-xl text-slate-500 leading-relaxed max-w-2xl mx-auto mb-12 animate-fade-in-up" style="animation-delay: 100ms">
                    {{ \App\Helpers\TranslationHelper::translate('home.hero.description') }}
                </p>

                {{-- Smart Search Bar --}}
                <div class="relative max-w-5xl mx-auto animate-fade-in-up" style="animation-delay: 200ms">
                    <div class="absolute -inset-4 bg-white/40 backdrop-blur-xl rounded-[2.5rem] border border-white/60 shadow-2xl -z-10"></div>
                    <form action="/scholarships" method="GET" class="flex flex-col lg:flex-row items-center bg-white rounded-[2rem] p-2 shadow-2xl border border-slate-100">
                        <div class="flex-1 w-full lg:w-auto flex items-center px-6 py-4 lg:py-0 border-b lg:border-b-0 lg:border-r border-slate-100 group">
                            <i data-lucide="search" class="w-5 h-5 text-slate-400 group-focus-within:text-orange-500 transition-colors"></i>
                            <input type="text" name="q" placeholder="{{ \App\Helpers\TranslationHelper::translate('home.hero.search.placeholder') }}" class="w-full bg-transparent border-none focus:ring-0 text-slate-700 font-bold placeholder-slate-400 ml-3">
                        </div>
                        
                        <div class="w-full lg:w-56 flex items-center px-6 py-4 lg:py-0 border-b lg:border-b-0 lg:border-r border-slate-100">
                            <i data-lucide="map-pin" class="w-5 h-5 text-slate-400"></i>
                            <select name="country" class="w-full bg-transparent border-none focus:ring-0 text-slate-600 font-bold ml-2 appearance-none">
                                <option value="">{{ \App\Helpers\TranslationHelper::translate('common.any_country') }}</option>
                                @foreach($featuredCountries as $c)
                                    <option value="{{ $c->slug }}">{{ app()->getLocale() == 'ar' ? $c->name_ar : $c->name_en }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="w-full lg:w-56 flex items-center px-6 py-4 lg:py-0">
                            <i data-lucide="graduation-cap" class="w-5 h-5 text-slate-400"></i>
                            <select name="field" class="w-full bg-transparent border-none focus:ring-0 text-slate-600 font-bold ml-2 appearance-none">
                                <option value="">{{ \App\Helpers\TranslationHelper::translate('common.any_field') }}</option>
                                <option value="it">{{ \App\Helpers\TranslationHelper::translate('fields.it') ?? 'IT & CS' }}</option>
                                <option value="engineering">{{ \App\Helpers\TranslationHelper::translate('fields.engineering') ?? 'Engineering' }}</option>
                                <option value="business">{{ \App\Helpers\TranslationHelper::translate('fields.business') ?? 'Business' }}</option>
                                <option value="medicine">{{ \App\Helpers\TranslationHelper::translate('fields.medicine') ?? 'Medicine' }}</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full lg:w-auto px-10 py-5 bg-orange-600 text-white rounded-[1.5rem] font-black hover:bg-orange-700 transition-all shadow-xl shadow-orange-600/20 active:scale-95 flex items-center justify-center gap-3">
                            <span>{{ \App\Helpers\TranslationHelper::translate('home.search.button') }}</span>
                            <i data-lucide="arrow-right" class="w-5 h-5"></i>
                        </button>
                    </form>
                </div>
            </div>

            {{-- Logos / Trusted By --}}
            <div class="mt-20 pt-20 border-t border-slate-100 animate-fade-in-up" style="animation-delay: 300ms">
                <p class="text-center text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 mb-12">{{ \App\Helpers\TranslationHelper::translate('home.cta.trusted_by') }}</p>
                <div class="flex flex-wrap justify-center items-center gap-12 lg:gap-24 opacity-30 grayscale hover:grayscale-0 transition-all duration-700">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d1/Logo_of_the_European_Union.svg" class="h-10 w-auto" alt="EU">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/e/e0/UNESCO_logo.svg" class="h-10 w-auto" alt="UNESCO">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/8/84/EIT_logo.svg" class="h-8 w-auto" alt="EIT">
                    <img src="https://upload.wikimedia.org/wikipedia/en/thumb/f/f3/DAAD_logo.svg/1200px-DAAD_logo.svg.png" class="h-8 w-auto" alt="DAAD">
                </div>
            </div>
        </div>
    </section>

    {{-- ====== 2. STATS SECTION ====== --}}
    <section class="py-24 bg-white relative z-20 -mt-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($stats as $stat)
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40 text-center hover:-translate-y-2 transition-transform duration-500 group">
                    <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center text-orange-600 mx-auto mb-6 group-hover:bg-orange-600 group-hover:text-white transition-all shadow-inner">
                        <i data-lucide="{{ $stat['icon'] }}" class="w-7 h-7"></i>
                    </div>
                    <div class="text-4xl font-black text-slate-900 mb-2">{{ $stat['value'] }}</div>
                    <div class="text-xs font-black uppercase tracking-widest text-slate-400">{{ $stat['label'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ====== 3. HOW IT WORKS ====== --}}
    <!-- <section class="py-32 bg-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row justify-between items-end gap-12 mb-24">
                <div class="max-w-2xl">
                    <span class="inline-block px-4 py-1.5 bg-orange-100 text-orange-700 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-6">{{ \App\Helpers\TranslationHelper::translate('home.simple_process') }}</span>
                    <h2 class="text-4xl lg:text-6xl font-black text-slate-900 tracking-tight leading-tight">
                        {{ \App\Helpers\TranslationHelper::translate('home.how_it_works') }}
                    </h2>
                </div>
                <p class="text-lg text-slate-500 font-medium max-w-sm mb-2">
                    {{ \App\Helpers\TranslationHelper::translate('home.three_steps') }}
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach([
                    ['step' => '01', 'title' => \App\Helpers\TranslationHelper::translate('home.step1.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.step1.description'), 'icon' => 'search'],
                    ['step' => '02', 'title' => \App\Helpers\TranslationHelper::translate('home.step2.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.step2.description'), 'icon' => 'sliders-horizontal'],
                    ['step' => '03', 'title' => \App\Helpers\TranslationHelper::translate('home.step3.title'), 'desc' => \App\Helpers\TranslationHelper::translate('home.step3.description'), 'icon' => 'check-circle']
                ] as $item)
                <div class="relative p-10 bg-slate-50 rounded-[3rem] border border-slate-100 hover:bg-white hover:border-orange-200 hover:shadow-2xl transition-all duration-500 group">
                    <span class="absolute top-8 right-8 text-6xl font-black text-slate-100 group-hover:text-orange-100 transition-colors">{{ $item['step'] }}</span>
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center text-orange-600 mb-8 shadow-md group-hover:scale-110 transition-transform">
                            <i data-lucide="{{ $item['icon'] }}" class="w-8 h-8"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-900 mb-4">{{ $item['title'] }}</h3>
                        <p class="text-slate-500 leading-relaxed font-medium">{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section> -->

    {{-- ====== 4. FEATURED SCHOLARSHIPS ====== --}}
    <section class="py-32 bg-slate-900 rounded-[4rem] mx-4 lg:mx-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-96 h-96 bg-orange-600/20 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-amber-600/10 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="flex flex-col lg:flex-row justify-between items-center gap-8 mb-20">
                <div>
                    <span class="inline-block px-4 py-1.5 bg-white/10 text-orange-400 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-6">{{ \App\Helpers\TranslationHelper::translate('scholarships.featured_scholarships') }}</span>
                    <h2 class="text-4xl lg:text-6xl font-black tracking-tight leading-tight">
                        {{ \App\Helpers\TranslationHelper::translate('scholarships.hot_opportunities') }}
                    </h2>
                </div>
                <a href="/scholarships" class="group px-8 py-4 bg-orange-600 text-white rounded-2xl font-black hover:bg-orange-700 transition-all flex items-center gap-3 shadow-xl shadow-orange-600/20">
                    <span>{{ \App\Helpers\TranslationHelper::translate('common.view_all') }}</span>
                    <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredScholarships as $schol)
                <a href="/scholarships/{{ $schol->slug }}" class="group bg-white/5 backdrop-blur-md border border-white/10 rounded-[2.5rem] p-8 hover:bg-white hover:border-white transition-all duration-500 hover:-translate-y-4 shadow-2xl">
                    <div class="flex justify-between items-start mb-10">
                        <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-orange-400 group-hover:bg-orange-600 group-hover:text-white transition-all shadow-inner">
                            <i data-lucide="award" class="w-8 h-8"></i>
                        </div>
                        <div class="px-4 py-1.5 bg-emerald-500/20 text-emerald-400 rounded-full text-[10px] font-black uppercase tracking-widest group-hover:bg-emerald-500 group-hover:text-white transition-all">
                            {{ $schol->funding_type == 'full' ? \App\Helpers\TranslationHelper::translate('scholarships.fully_funded') : \App\Helpers\TranslationHelper::translate('scholarships.partial') }}
                        </div>
                    </div>
                    
                    <h3 class="text-2xl font-black mb-3 group-hover:text-slate-900 transition-colors line-clamp-2 leading-snug">
                        {{ app()->getLocale() == 'ar' && $schol->title_ar ? $schol->title_ar : $schol->title }}
                    </h3>
                    <p class="text-slate-400 group-hover:text-slate-500 transition-colors mb-10 font-medium line-clamp-2">
                        {{ $schol->university->name_en ?? $schol->provider_name }}
                    </p>

                    <div class="flex items-center justify-between pt-8 border-t border-white/10 group-hover:border-slate-100 transition-colors">
                        <div class="flex items-center gap-2 text-slate-400 group-hover:text-slate-500 transition-colors">
                            <i data-lucide="calendar" class="w-4 h-4"></i>
                            <span class="text-xs font-black uppercase tracking-widest">{{ $schol->deadline ?? \App\Helpers\TranslationHelper::translate('dates.rolling') }}</span>
                        </div>
                        <i data-lucide="arrow-up-right" class="w-6 h-6 text-orange-500 opacity-0 group-hover:opacity-100 group-hover:translate-x-1 group-hover:-translate-y-1 transition-all"></i>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ====== 5. TOP UNIVERSITIES ====== --}}
    <section class="py-32 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="inline-block px-4 py-1.5 bg-orange-100 text-orange-700 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-6">{{ \App\Helpers\TranslationHelper::translate('home.universities.title') }}</span>
                <h2 class="text-4xl lg:text-6xl font-black text-slate-900 tracking-tight leading-tight mb-6">
                    {{ \App\Helpers\TranslationHelper::translate('home.universities.subtitle') }}
                </h2>
                <p class="text-lg text-slate-500 font-medium">{{ \App\Helpers\TranslationHelper::translate('home.universities.description') }}</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($latestUniversities as $uni)
                <a href="/universities/{{ $uni->slug }}" class="group bg-white rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/30 overflow-hidden hover:-translate-y-3 transition-all duration-500">
                    <div class="h-40 bg-slate-100 relative">
                        <img src="{{ $uni->cover_image ?? 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&q=80&w=800' }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition-all duration-700" alt="University">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute bottom-4 left-6 px-3 py-1 bg-orange-600 text-white rounded-lg text-[9px] font-black uppercase tracking-widest shadow-lg">
                            QS #{{ $uni->qs_ranking }}
                        </div>
                    </div>
                    <div class="p-8">
                        <div class="w-16 h-16 bg-white rounded-xl shadow-2xl border border-slate-100 flex items-center justify-center p-3 -mt-16 relative z-10 group-hover:scale-110 transition-transform mb-6">
                            @if($uni->logo_url)
                                <img src="{{ $uni->logo_url }}" class="max-w-full max-h-full object-contain" alt="Logo">
                            @else
                                <i data-lucide="building" class="w-8 h-8 text-slate-300"></i>
                            @endif
                        </div>
                        <h4 class="text-xl font-black text-slate-900 mb-2 group-hover:text-orange-600 transition-colors leading-tight line-clamp-1">
                            {{ app()->getLocale() == 'ar' && $uni->name_ar ? $uni->name_ar : $uni->name_en }}
                        </h4>
                        <p class="text-xs font-black uppercase tracking-widest text-slate-400 mb-6 flex items-center gap-1.5">
                            <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                            {{ app()->getLocale() == 'ar' && $uni->city_ar ? $uni->city_ar : $uni->city }}
                        </p>
                        <div class="flex items-center text-xs font-black uppercase tracking-widest text-orange-600 opacity-0 group-hover:opacity-100 transition-opacity">
                            {{ \App\Helpers\TranslationHelper::translate('common.view_details') }} <i data-lucide="chevron-right" class="w-4 h-4 ml-1"></i>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ====== 6. EXPLORE BY COUNTRY ====== --}}
    <section class="py-32 bg-slate-50 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col lg:flex-row justify-between items-end gap-12 mb-20">
                <div class="max-w-2xl">
                    <span class="inline-block px-4 py-1.5 bg-orange-100 text-orange-700 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-6">{{ \App\Helpers\TranslationHelper::translate('home.destinations.title') }}</span>
                    <h2 class="text-4xl lg:text-6xl font-black text-slate-900 tracking-tight leading-tight">
                        {{ \App\Helpers\TranslationHelper::translate('home.destinations.subtitle') }}
                    </h2>
                </div>
                <a href="/countries" class="text-sm font-black text-slate-400 hover:text-orange-600 transition-colors uppercase tracking-widest">{{ \App\Helpers\TranslationHelper::translate('common.view_all') }} →</a>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($featuredCountries as $country)
                <a href="/countries/{{ $country->slug }}" class="group relative h-[450px] rounded-[3.5rem] overflow-hidden shadow-2xl hover:shadow-orange-600/20 transition-all duration-700 hover:-translate-y-4">
                    <img src="{{ $country->flag_url }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" alt="{{ $country->name_en }}">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/20 to-transparent"></div>
                    
                    <div class="absolute bottom-10 left-10 right-10 text-white">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-white/10 backdrop-blur-md rounded-full border border-white/20 mb-4">
                            <span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span>
                            <span class="text-[10px] font-black uppercase tracking-widest text-white/90">{{ $country->universities_count }} {{ \App\Helpers\TranslationHelper::translate('navbar.universities') }}</span>
                        </div>
                        <h3 class="text-4xl font-black mb-4">{{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }}</h3>
                        <p class="text-slate-300 font-medium mb-8 opacity-0 group-hover:opacity-100 translate-y-4 group-hover:translate-y-0 transition-all duration-500">
                            {{ \App\Helpers\TranslationHelper::translate('home.destinations.description') }}
                        </p>
                        <div class="w-12 h-12 bg-white text-orange-600 rounded-2xl flex items-center justify-center shadow-xl transform translate-y-10 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500 delay-100">
                            <i data-lucide="arrow-right" class="w-6 h-6"></i>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ====== 7. WHY CHOOSE US ====== --}}
    <section class="py-40 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-24 items-center">
                <div class="relative">
                    <div class="absolute -inset-10 bg-orange-100/50 rounded-full blur-3xl pointer-events-none"></div>
                    <div class="relative z-10 grid grid-cols-2 gap-6">
                        <div class="space-y-6 pt-12">
                            <div class="p-10 bg-white rounded-[3rem] shadow-2xl border border-slate-100 hover:border-orange-200 transition-all">
                                <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 mb-8 shadow-inner">
                                    <i data-lucide="shield-check" class="w-7 h-7"></i>
                                </div>
                                <h4 class="text-xl font-black text-slate-900 mb-3">{{ \App\Helpers\TranslationHelper::translate('home.verified_data.title') }}</h4>
                                <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ \App\Helpers\TranslationHelper::translate('home.verified_data.description') }}</p>
                            </div>
                            <div class="p-10 bg-slate-900 rounded-[3rem] shadow-2xl text-white hover:bg-orange-600 transition-all">
                                <div class="w-14 h-14 bg-white/10 rounded-2xl flex items-center justify-center text-orange-400 mb-8 shadow-inner">
                                    <i data-lucide="zap" class="w-7 h-7"></i>
                                </div>
                                <h4 class="text-xl font-black mb-3">{{ \App\Helpers\TranslationHelper::translate('home.advanced_filtering.title') }}</h4>
                                <p class="text-sm text-slate-300 font-medium leading-relaxed">{{ \App\Helpers\TranslationHelper::translate('home.advanced_filtering.description') }}</p>
                            </div>
                        </div>
                        <div class="space-y-6">
                            <div class="p-10 bg-slate-50 rounded-[3rem] shadow-2xl border border-slate-100 hover:bg-white hover:border-orange-200 transition-all">
                                <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 mb-8 shadow-inner">
                                    <i data-lucide="globe" class="w-7 h-7"></i>
                                </div>
                                <h4 class="text-xl font-black text-slate-900 mb-3">{{ \App\Helpers\TranslationHelper::translate('universities.global_network.title') ?? 'Global Network' }}</h4>
                                <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ \App\Helpers\TranslationHelper::translate('universities.global_network.description') ?? 'Access opportunities worldwide.' }}</p>
                            </div>
                            <div class="p-10 bg-white rounded-[3rem] shadow-2xl border border-slate-100 hover:border-orange-200 transition-all">
                                <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-600 mb-8 shadow-inner">
                                    <i data-lucide="heart" class="w-7 h-7"></i>
                                </div>
                                <h4 class="text-xl font-black text-slate-900 mb-3">{{ \App\Helpers\TranslationHelper::translate('home.completely_free.title') }}</h4>
                                <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ \App\Helpers\TranslationHelper::translate('home.completely_free.description') }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div>
                    <span class="inline-block px-4 py-1.5 bg-orange-100 text-orange-700 text-[10px] font-black uppercase tracking-[0.2em] rounded-full mb-6">{{ \App\Helpers\TranslationHelper::translate('home.why_choose.title') }}</span>
                    <h2 class="text-4xl lg:text-7xl font-black text-slate-900 tracking-tight leading-tight mb-8">
                        {{ \App\Helpers\TranslationHelper::translate('home.cta.title') }} <span class="text-orange-600">{{ \App\Helpers\TranslationHelper::translate('home.cta.subtitle2') }}</span>
                    </h2>
                    <p class="text-xl text-slate-500 font-medium leading-relaxed mb-12">
                        {{ \App\Helpers\TranslationHelper::translate('home.cta.description') }}
                    </p>
                    <div class="flex items-center gap-6">
                        <div class="flex -space-x-4">
                            @for($i = 1; $i <= 5; $i++)
                                <img src="https://i.pravatar.cc/100?img={{$i+10}}" class="w-14 h-14 rounded-full border-4 border-white shadow-lg" alt="Avatar">
                            @endfor
                            <div class="w-14 h-14 rounded-full bg-orange-600 border-4 border-white shadow-lg flex items-center justify-center text-white text-xs font-black">{{ \App\Helpers\TranslationHelper::translate('home.trust.count') }}</div>
                        </div>
                        <p class="text-sm font-black text-slate-900 tracking-tight">{{ \App\Helpers\TranslationHelper::translate('home.trust.title') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ====== 8. CALL TO ACTION ====== --}}
    <section class="py-32 relative">
        <div class="max-w-7xl mx-auto px-6">
            <div class="relative bg-orange-600 rounded-[4rem] p-12 lg:p-24 overflow-hidden text-center text-white shadow-[0_40px_100px_-20px_rgba(234,88,12,0.4)]">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-500 to-amber-700"></div>
                <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full blur-[100px]"></div>
                <div class="absolute bottom-0 left-0 w-96 h-96 bg-black/10 rounded-full blur-[100px]"></div>
                
                <div class="relative z-10 max-w-3xl mx-auto">
                    <h2 class="text-5xl lg:text-8xl font-black tracking-tight leading-tight mb-10">
                        {{ \App\Helpers\TranslationHelper::translate('home.cta.title') }} <span class="text-amber-300 underline decoration-amber-300 underline-offset-8">{{ \App\Helpers\TranslationHelper::translate('home.cta.subtitle2') }}</span>
                    </h2>
                    <p class="text-xl lg:text-2xl text-orange-50 font-medium mb-16 opacity-90 leading-relaxed">
                        {{ \App\Helpers\TranslationHelper::translate('home.cta.description') }}
                    </p>
                    <div class="flex flex-col sm:flex-row justify-center items-center gap-6">
                        <a href="/register" class="w-full sm:w-auto px-12 py-6 bg-white text-orange-600 rounded-2xl font-black text-xl hover:bg-orange-50 transition-all shadow-2xl active:scale-95">
                            {{ \App\Helpers\TranslationHelper::translate('home.cta.get_started') }}
                        </a>
                        <a href="/scholarships" class="w-full sm:w-auto px-12 py-6 bg-orange-700/30 backdrop-blur-md text-white border-2 border-white/30 rounded-2xl font-black text-xl hover:bg-white/20 transition-all active:scale-95">
                            {{ \App\Helpers\TranslationHelper::translate('scholarships.view_scholarships') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

{{-- Custom Animations & Styles --}}
<style>
    @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes gradient-flow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
    
    .animate-fade-in-up {
        animation: fade-in-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    
    .animate-gradient-flow {
        background-size: 200% auto;
        animation: gradient-flow 6s linear infinite;
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar { width: 10px; }
    ::-webkit-scrollbar-track { background: #f8fafc; }
    ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 5px; border: 2px solid #f8fafc; }
    ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
</style>

<script>
    // Reveal animations on scroll
    document.addEventListener('DOMContentLoaded', function() {
        const observerOptions = { threshold: 0.1 };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        document.querySelectorAll('section').forEach(section => {
            section.classList.add('opacity-0');
            observer.observe(section);
        });
    });
</script>
@endsection