@extends('layouts.app')

@section('content')
<!-- {{-- Language Switcher for University Page --}}
@if(app()->getLocale() !== 'ar' && request()->get('locale') !== 'ar')
    <div class="bg-orange-50 border-b border-orange-200 p-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-sm text-orange-800">🇸🇦 عرض باللغة العربية</span>
                <a href="{{ request()->fullUrlWithQuery(['locale' => 'ar']) }}" class="px-4 py-2 bg-orange-500 text-white rounded-lg text-sm font-semibold hover:bg-orange-600 transition-colors">
                    العربية
                </a>
            </div>
        </div>
    </div>
@elseif(app()->getLocale() === 'ar' || request()->get('locale') === 'ar')
    <div class="bg-green-50 border-b border-green-200 p-4">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="text-sm text-green-800">🇬🇧 View in English</span>
                <a href="{{ request()->fullUrlWithQuery(['locale' => 'en']) }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm font-semibold hover:bg-green-700 transition-colors">
                    English
                </a>
            </div>
        </div>
    </div>
@endif -->

<div class="min-h-screen bg-slate-50 selection:bg-primary/10 selection:text-primary pb-32 scroll-smooth" {{ app()->getLocale() == 'ar' ? 'dir="rtl"' : '' }}>

    <!-- Premium Detail Hero -->

    <div class="relative bg-gradient-to-br from-orange-50 via-amber-50 to-orange-100 text-slate-900 pt-12 pb-48 overflow-hidden">

        <!-- Sophisticated Background Image -->
        <div class="absolute inset-0 opacity-60 scale-105">
            @if($university->coverImage)
                <img 
                    src="{{ $university->coverImage->url }}" 
                    class="w-full h-full object-cover"
                    onload="console.log('✅ IMAGE LOADED: {{ $university->coverImage->url }}')"
                    onerror="console.error('❌ IMAGE FAILED: {{ $university->coverImage->url }}')"
                />
            @elseif($university->cover_image)
                <img 
                    src="{{ asset($university->cover_image) }}" 
                    class="w-full h-full object-cover"
                    onload="console.log('✅ FALLBACK IMAGE LOADED: {{ asset($university->cover_image) }}')"
                    onerror="console.error('❌ FALLBACK IMAGE FAILED: {{ asset($university->cover_image) }}')"
                />
            @else
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); width: 100%; height: 100%;"></div>
            @endif
        </div>

        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/80 to-transparent"></div>

        

        <!-- Animated Mesh Decor -->

        <div class="absolute top-0 right-0 w-full h-full overflow-hidden pointer-events-none">

            <div class="absolute -top-1/4 -right-1/4 w-[600px] h-[600px] bg-primary/20 rounded-full blur-[120px] animate-pulse"></div>

        </div>



        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            <!-- Breadcrumbs -->

            <a href="/universities{{ app()->getLocale() == 'ar' ? '?locale=ar' : '' }}" class="group inline-flex items-center gap-2 text-slate-400 hover:text-white mb-12 transition-all">

                <div class="w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center group-hover:bg-primary group-hover:border-primary transition-all">

                    <i data-lucide="arrow-left" class="w-4 h-4"></i>

                </div>

                <span class="text-xs font-black uppercase tracking-widest">{{ \App\Helpers\TranslationHelper::translate('universities_detail.back_to_directory') }}</span>

            </a>



            <div class="flex flex-col lg:flex-row gap-12 items-start lg:items-center">

                <!-- Premium Logo Card -->




                <div class="flex-1">

                    <div class="flex flex-wrap items-center gap-3 mb-6">

                        <span class="px-4 py-1.5 bg-primary/20 backdrop-blur-xl rounded-full text-[10px] font-black uppercase tracking-widest border border-primary/20 text-primary-200">

                            {{ \App\Helpers\TranslationHelper::translate('universities_detail.institution_type', ['type' => $university->type ?? \App\Helpers\TranslationHelper::translate('universities_detail.public')]) }}

                        </span>

                        @if($university->qs_ranking)

                        <span class="px-4 py-1.5 bg-amber-500/20 backdrop-blur-xl rounded-full text-[10px] font-black uppercase tracking-widest border border-amber-500/20 text-amber-400 flex items-center gap-2">

                            <i data-lucide="trophy" class="w-3.5 h-3.5"></i>

                            {{ \App\Helpers\TranslationHelper::translate('universities_detail.qs_ranking') }} #{{ $university->qs_ranking }}

                        </span>

                        @endif

                        <span class="px-4 py-1.5 bg-emerald-500/20 backdrop-blur-xl rounded-full text-[10px] font-black uppercase tracking-widest border border-emerald-500/20 text-emerald-400 flex items-center gap-2">

                            <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>

                            {{ \App\Helpers\TranslationHelper::translate('universities_detail.verified_partner') }}

                        </span>

                    </div>

                    

                    <h1 class="text-5xl md:text-7xl font-black mb-8 tracking-tight leading-[1.1]">
                        {{ app()->getLocale() == 'ar' && $university->name_ar ? $university->name_ar : $university->name_en }}
                    </h1>

                    <div class="flex flex-wrap items-center gap-8 text-slate-400">

                        <div class="flex items-center gap-2.5 font-bold text-sm">

                            <div class="w-8 h-8 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-primary">

                                <i data-lucide="map-pin" class="w-4 h-4"></i>

                            </div>

                            {{ app()->getLocale() == 'ar' && $university->city_ar ? $university->city_ar : $university->city }}, {{ app()->getLocale() == 'ar' && $university->country->name_ar ? $university->country->name_ar : $university->country->name_en }}

                        </div>

                        <div class="flex items-center gap-2.5 font-bold text-sm">

                            <div class="w-8 h-8 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-secondary">

                                <i data-lucide="globe" class="w-4 h-4"></i>

                            </div>

                            <a href="{{ $university->website_url }}" target="_blank" class="hover:text-white transition-colors">{{ parse_url($university->website_url, PHP_URL_HOST) }}</a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- Main Content Layout -->

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-24 relative z-30" x-data="{ activeTab: 'overview' }">

        <div class="grid lg:grid-cols-3 gap-12">

            <!-- Left Content Area -->

            <div class="lg:col-span-2 space-y-12">

                <!-- Premium Tab Navigation -->

                <div class="bg-white/80 backdrop-blur-2xl p-3 rounded-[32px] shadow-premium border border-white/20 flex gap-2 overflow-x-auto scrollbar-hide">

                    @foreach([

                        ['id' => 'overview', 'name' => \App\Helpers\TranslationHelper::translate('universities_detail.tabs.overview'), 'icon' => 'info'],

                        ['id' => 'programs', 'name' => \App\Helpers\TranslationHelper::translate('universities_detail.tabs.programs'), 'icon' => 'book-open'],

                        ['id' => 'scholarships', 'name' => \App\Helpers\TranslationHelper::translate('universities_detail.tabs.scholarships'), 'icon' => 'award'],

                        ['id' => 'requirements', 'name' => \App\Helpers\TranslationHelper::translate('universities_detail.tabs.requirements'), 'icon' => 'shield-check'],

                    ] as $tab)

                    <button 

                        @click="activeTab = '{{ $tab['id'] }}'"

                        class="flex items-center gap-3 px-8 py-4 rounded-[22px] text-sm font-slate-900 transition-all whitespace-nowrap group"

                        :class="activeTab === '{{ $tab['id'] }}' ? 'bg-orange-500 text-white shadow-2xl' : 'text-slate-500 hover:bg-orange-50 hover:text-orange-600'"

                    >

                        <i data-lucide="{{ $tab['icon'] }}" class="w-4 h-4 transition-transform group-hover:scale-110"></i>

                        {{ $tab['name'] }}

                    </button>

                    @endforeach

                </div>



                <!-- Tab Content: Overview -->

                <div x-show="activeTab === 'overview'" class="space-y-12 animate-fade-in">

                    <div class="bg-white p-12 rounded-[56px] shadow-premium border border-slate-100 relative overflow-hidden">

                        <div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-bl-[100px] -z-0"></div>

                        

                        <h2 class="text-3xl font-black mb-8 flex items-center gap-4 relative z-10">

                            <i data-lucide="info" class="w-8 h-8 text-primary"></i>

                            {{ \App\Helpers\TranslationHelper::translate('universities_detail.institutional_profile') }}

                        </h2>

                        <div class="prose prose-slate max-w-none text-slate-500 font-medium leading-[1.8] text-lg relative z-10">

                            @if($university->description)
                                {!! $university->description !!}
                            @else
                                @if(app()->getLocale() === 'ar')
                                    لا يوجد وصف متاح بعد.
                                @else
                                    No description available yet.
                                @endif
                            @endif

                        </div>

                        

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16 relative z-10">

                            @foreach([

                                ['label' => \App\Helpers\TranslationHelper::translate('universities_detail.stats.founded'), 'val' => $university->founded_year ?? 'N/A', 'icon' => 'building-2', 'color' => 'text-blue-600 bg-blue-50'],

                                ['label' => \App\Helpers\TranslationHelper::translate('universities_detail.stats.students'), 'val' => number_format($university->student_count ?? 0) ?: 'N/A', 'icon' => 'users', 'color' => 'text-emerald-600 bg-emerald-50'],

                                ['label' => \App\Helpers\TranslationHelper::translate('universities_detail.stats.acceptance'), 'val' => ($university->acceptance_rate ?? 'N/A') . '%', 'icon' => 'zap', 'color' => 'text-amber-600 bg-amber-50'],

                                ['label' => \App\Helpers\TranslationHelper::translate('universities_detail.stats.programs'), 'val' => $university->programs->count() ?: 'N/A', 'icon' => 'book-open', 'color' => 'text-rose-600 bg-rose-50']

                            ] as $stat)

                            <div class="group p-6 bg-slate-50 rounded-[32px] border border-slate-100 text-center hover:bg-white hover:shadow-lg transition-all duration-500">

                                <div class="w-10 h-10 rounded-xl flex items-center justify-center mx-auto mb-4 transition-transform group-hover:scale-110 {{ $stat['color'] }}">

                                    <i data-lucide="{{ $stat['icon'] }}" class="w-5 h-5"></i>

                                </div>

                                <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-1">{{ $stat['label'] }}</div>

                                <div class="text-lg font-black text-slate-900">{{ $stat['val'] }}</div>

                            </div>

                            @endforeach

                        </div>

                    </div>

                    

                    <!-- Quick Features -->

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                        <div class="p-10 bg-white rounded-[48px] border border-slate-100 shadow-sm flex gap-6 items-start">

                            <div class="w-14 h-14 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-600 shrink-0">

                                <i data-lucide="star" class="w-7 h-7"></i>

                            </div>

                            <div>

                                <h4 class="text-xl font-black text-slate-900 mb-2">{{ \App\Helpers\TranslationHelper::translate('universities_detail.features.excellence_hub.title') }}</h4>

                                <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ \App\Helpers\TranslationHelper::translate('universities_detail.features.excellence_hub.description') }}</p>

                            </div>

                        </div>

                        <div class="p-10 bg-white rounded-[48px] border border-slate-100 shadow-sm flex gap-6 items-start">

                            <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 shrink-0">

                                <i data-lucide="globe" class="w-7 h-7"></i>

                            </div>

                            <div>

                                <h4 class="text-xl font-black text-slate-900 mb-2">{{ \App\Helpers\TranslationHelper::translate('universities_detail.features.global_network.title') }}</h4>

                                <p class="text-sm text-slate-500 font-medium leading-relaxed">{{ \App\Helpers\TranslationHelper::translate('universities_detail.features.global_network.description') }}</p>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- Tab Content: Programs -->

                <div x-show="activeTab === 'programs'" class="space-y-6 animate-fade-in">

                    @forelse($university->programs as $program)

                    <div class="group bg-white p-8 rounded-[40px] border border-slate-100 hover:border-primary/20 hover:shadow-premium transition-all duration-500 flex flex-col md:flex-row justify-between items-center gap-8">

                        <div class="flex items-center gap-8 flex-1">

                            <div class="w-16 h-16 bg-slate-50 rounded-2xl flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all duration-500">

                                <i data-lucide="graduation-cap" class="w-8 h-8"></i>

                            </div>

                            <div class="text-center md:text-left">

                                <div class="flex items-center justify-center md:justify-start gap-2 mb-2">

                                    <span class="px-3 py-1 bg-primary/5 rounded-lg text-[9px] font-black text-primary uppercase tracking-widest">{{ $program->level }}</span>

                                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $program->category->name_en ?? '' }}</span>

                                </div>

                                <h4 class="text-2xl font-black text-slate-900 group-hover:text-primary transition-colors">{{ $program->name_en }}</h4>

                            </div>

                        </div>

                        <div class="flex items-center gap-6">

                            <div class="text-center">

                                <div class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-1">Language</div>

                                <div class="text-sm font-bold text-slate-900">{{ $program->language ?? 'English' }}</div>

                            </div>

                            <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 group-hover:text-primary transition-colors">

                                <i data-lucide="chevron-right" class="w-6 h-6"></i>

                            </div>

                        </div>

                    </div>

                    @empty

                    <div class="py-32 bg-white rounded-[56px] text-center border-2 border-slate-100 border-dashed">

                        <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-200">

                            <i data-lucide="book-open" class="w-10 h-10"></i>

                        </div>

                        <h3 class="text-2xl font-black text-slate-900 mb-4">No programs listed</h3>

                        <p class="text-slate-500 max-w-sm mx-auto font-medium">We are currently verifying the program database for this institution.</p>

                    </div>

                    @endforelse

                </div>



                <!-- Tab Content: Requirements -->

                <div x-show="activeTab === 'requirements'" class="bg-white p-12 rounded-[56px] shadow-premium border border-slate-100 animate-fade-in relative overflow-hidden">

                    <div class="absolute top-0 left-0 w-64 h-64 bg-secondary/5 rounded-br-[100px] -z-0"></div>

                    

                    <h2 class="text-3xl font-black mb-12 flex items-center gap-4 relative z-10">

                        <i data-lucide="shield-check" class="w-8 h-8 text-secondary"></i>

                        Admission Matrix

                    </h2>

                    

                    @if($university->admission_requirements)

                        <div class="grid gap-6 relative z-10">

                            @foreach(json_decode($university->admission_requirements, true) as $req)

                            <div class="group p-8 bg-slate-50 rounded-[32px] border border-slate-100 hover:bg-white hover:shadow-lg transition-all duration-500 hover:scale-105 hover:-translate-y-1">

                                <div class="w-10 h-10 rounded-xl bg-secondary/10 flex items-center justify-center shrink-0 text-secondary group-hover:scale-110 transition-transform">

                                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>

                                </div>

                                <span class="text-lg font-medium text-slate-600 leading-relaxed">{{ $req }}</span>

                            </div>

                            @endforeach

                        </div>

                    @else

                        <div class="text-center py-24 relative z-10">

                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-200">

                                <i data-lucide="info" class="w-10 h-10"></i>

                            </div>

                            <h3 class="text-2xl font-black text-slate-900 mb-4">Verification in Progress</h3>

                            <p class="text-slate-500 max-w-sm mx-auto font-medium mb-12">Specific admission criteria are being updated. We recommend checking the official portal.</p>

                            <a href="{{ $university->website_url }}" target="_blank" class="inline-flex items-center gap-3 px-8 py-4 bg-orange-500 text-white rounded-2xl font-black text-sm hover:bg-orange-600 transition-all duration-300 hover:scale-105 hover:shadow-xl hover:-translate-y-1 group/btn">

                                Official Admission Guide

                                <i data-lucide="external-link" class="w-4 h-4"></i>

                            </a>

                        </div>

                    @endif

                </div>

            </div>



            <!-- Right Sidebar Area -->

            <div class="space-y-8">

                <!-- Premium Admission Card -->

                <div class="bg-white p-10 rounded-[48px] shadow-2xl shadow-slate-200 border border-slate-100 sticky top-24 relative overflow-hidden group">

                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary/5 rounded-bl-[80px] -z-0 group-hover:bg-primary/10 transition-colors"></div>

                    

                    <div class="relative z-10">

                        <div class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-6 flex items-center gap-2">

                            <i data-lucide="dollar-sign" class="w-3.5 h-3.5 text-primary"></i>

                            Annual Tuition

                        </div>

                        <div class="flex items-baseline gap-3 mb-10">

                            <span class="text-5xl font-black text-slate-900">€{{ number_format($university->tuition_min ?? 0) }}</span>

                            <span class="text-slate-400 font-bold text-lg">/ year</span>

                        </div>



                        <div class="space-y-6 mb-12">

                            <div class="flex items-center gap-4 group/item">

                                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-primary group-hover/item:scale-110 transition-transform">

                                    <i data-lucide="clock" class="w-5 h-5"></i>

                                </div>

                                <div>

                                    <div class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-0.5">Next Intake</div>

                                    <div class="text-sm font-black text-slate-900">Sep 2026, Feb 2027</div>

                                </div>

                            </div>

                            <div class="flex items-center gap-4 group/item">

                                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-secondary group-hover/item:scale-110 transition-transform">

                                    <i data-lucide="award" class="w-5 h-5"></i>

                                </div>

                                <div>

                                    <div class="text-[9px] font-black uppercase tracking-widest text-slate-400 mb-0.5">Financial Aid</div>

                                    <div class="text-sm font-black text-slate-900">Scholarships available</div>

                                </div>

                            </div>

                        </div>



                        <a 

                            href="{{ $university->website_url }}" 

                            target="_blank"

                            class="w-full py-6 bg-primary text-white rounded-[26px] font-black text-lg flex items-center justify-center gap-4 shadow-xl shadow-primary/20 hover:bg-primary/90 hover:scale-[1.02] active:scale-[0.98] transition-all group/btn"

                        >

                            Apply Directly

                            <i data-lucide="arrow-right" class="w-6 h-6 group-hover/btn:translate-x-1 transition-transform"></i>

                        </a>

                        

                        <div class="mt-8 flex items-center gap-3 px-6 py-4 bg-slate-50 rounded-2xl border border-slate-100">

                            <i data-lucide="shield-check" class="w-5 h-5 text-emerald-500"></i>

                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 leading-relaxed">

                                Official Application Portal

                            </p>

                        </div>

                    </div>

                </div>

                

                <!-- Helper Card -->

                <div class="p-8 bg-orange-50 rounded-[40px] text-slate-900 relative overflow-hidden group border border-orange-200">

                    <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-transparent"></div>

                    <div class="relative z-10">

                        <i data-lucide="sparkles" class="w-8 h-8 text-primary mb-6 animate-pulse"></i>

                        <h4 class="text-xl font-black mb-3">Expert Guidance</h4>

                        <p class="text-slate-400 text-sm font-medium mb-8 leading-relaxed">Need help with your application strategy for {{ $university->name_en }}?</p>

                        <button class="w-full py-4 bg-white/10 border border-white/20 rounded-2xl text-sm font-black hover:bg-white/20 transition-all">

                            Talk to Advisor

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

