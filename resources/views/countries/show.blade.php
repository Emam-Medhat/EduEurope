@extends('layouts.app')

@section('content')
{{-- Debug: Current locale = {{ app()->getLocale() }}, Session = {{ session('locale') }}, Request = {{ request()->get('locale') }} --}}
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-orange-50/30">
    
    <!-- ====== HERO SECTION ====== -->
    <section class="relative h-[500px] overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0">
            <img src="{{ $country->cover_image ?? 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?auto=format&fit=crop&q=80&w=1200' }}" 
                 class="w-full h-full object-cover" 
                 alt="{{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }}" />
            <!-- Overlay Gradient -->
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/40 to-transparent"></div>
        </div>
        
        <!-- Hero Content -->
        <div class="relative z-10 h-full flex items-center">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
                <div class="flex flex-col lg:flex-row items-center gap-8">
                    <!-- Country Info -->
                    <div class="flex-1 text-center lg:text-left">
                        <div class="flex items-center gap-4 mb-6 justify-center lg:justify-start">
                            <img src="{{ $country->flag_url }}" 
                                 class="w-16 h-12 object-cover rounded-lg shadow-xl border-2 border-white/20" 
                                 alt="{{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }} flag" />
                            <div class="flex flex-col">
                                <span class="inline-flex items-center px-3 py-1.5 bg-white/20 backdrop-blur-md rounded-full text-xs font-bold text-white uppercase tracking-wider mb-2 border border-white/20">
                                    <i data-lucide="globe" class="w-3 h-3 mr-1.5"></i>
                                    {{ $country->region ?: \App\Helpers\TranslationHelper::translate('common.europe') }}
                                </span>
                                <div class="text-white/80 text-sm font-medium">
                                    {{ \App\Helpers\TranslationHelper::translate('countries.capital') }}: {{ $country->capital ?? 'N/A' }}
                                </div>
                            </div>
                        </div>
                        <h1 class="text-5xl md:text-6xl lg:text-7xl font-black text-white mb-6 leading-tight drop-shadow-2xl">
                            {{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }}
                        </h1>
                        <p class="text-xl text-white/90 max-w-2xl leading-relaxed mb-8">
                            {{ \App\Helpers\TranslationHelper::translate('countries.hero_subtitle') }}
                        </p>
                        
                        <!-- Quick Stats -->
                        <div class="flex flex-wrap gap-4 justify-center lg:justify-start">
                            <div class="flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-xl border border-white/20">
                                <i data-lucide="graduation-cap" class="w-4 h-4 text-orange-400"></i>
                                <span class="text-white font-medium">{{ $country->universities_count ?? 0 }} {{ \App\Helpers\TranslationHelper::translate('navbar.universities') }}</span>
                            </div>
                            <div class="flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-xl border border-white/20">
                                <i data-lucide="award" class="w-4 h-4 text-amber-400"></i>
                                <span class="text-white font-medium">{{ $country->scholarships_count ?? 0 }} {{ \App\Helpers\TranslationHelper::translate('navbar.scholarships') }}</span>
                            </div>
                            <div class="flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-xl border border-white/20">
                                <i data-lucide="dollar-sign" class="w-4 h-4 text-green-400"></i>
                                <span class="text-white font-medium">€{{ number_format($country->avg_tuition_fee ?? 0) }} {{ \App\Helpers\TranslationHelper::translate('countries.avg_tuition') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 lg:flex-col">
                        <a href="/scholarships?country={{ $country->slug }}" 
                           class="px-8 py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-bold hover:shadow-2xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-3">
                            <i data-lucide="award" class="w-5 h-5"></i>
                            {{ \App\Helpers\TranslationHelper::translate('scholarships.explore_scholarships') }}
                        </a>
                        <a href="/universities?country={{ $country->slug }}" 
                           class="px-8 py-4 bg-white/20 backdrop-blur-md text-white rounded-2xl font-bold hover:bg-white/30 transition-all duration-300 border border-white/20 flex items-center justify-center gap-3">
                            <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                            {{ \App\Helpers\TranslationHelper::translate('countries.view_universities') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== MAIN CONTENT ====== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-20">
        <div class="flex flex-col lg:flex-row gap-12">
            
            <!-- LEFT COLUMN - MAIN CONTENT -->
            <main class="flex-1 space-y-12">
                
                <!-- About Section -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="info" class="w-6 h-6 text-white"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-slate-900">
                            {{ \App\Helpers\TranslationHelper::translate('countries.about_studying', ['country' => (app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en)]) }}
                        </h2>
                    </div>
                    
                    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed mb-8">
                        {!! (app()->getLocale() == 'ar' && $country->description_ar) ? $country->description_ar : ($country->description ?? \App\Helpers\TranslationHelper::translate('countries.welcome_description')) !!}
                    </div>
                    
                    <!-- Key Opportunities -->
                    <div class="bg-gradient-to-r from-orange-50 to-amber-50 rounded-2xl p-6 border border-orange-100">
                        <div class="flex items-center gap-3 mb-4">
                            <i data-lucide="star" class="w-5 h-5 text-orange-600"></i>
                            <h3 class="text-xl font-bold text-slate-900">{{ \App\Helpers\TranslationHelper::translate('countries.key_opportunities') }}</h3>
                        </div>
                        <p class="text-slate-600 leading-relaxed">
                            {{ (app()->getLocale() == 'ar' && $country->study_opportunities_summary_ar) ? $country->study_opportunities_summary_ar : ($country->study_opportunities_summary ?? \App\Helpers\TranslationHelper::translate('countries.opportunities_updating')) }}
                        </p>
                    </div>
                </section>

                <!-- Top Universities Section -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-10">
                    <div class="flex justify-between items-center mb-8">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                                <i data-lucide="graduation-cap" class="w-6 h-6 text-white"></i>
                            </div>
                            <h2 class="text-3xl font-bold text-slate-900">{{ \App\Helpers\TranslationHelper::translate('countries.top_universities') }}</h2>
                        </div>
                        <a href="/universities?country={{ $country->slug }}" 
                           class="text-orange-600 hover:text-orange-700 font-bold text-sm flex items-center gap-2 transition-colors">
                            {{ \App\Helpers\TranslationHelper::translate('common.view_all') }}
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach($country->universities->take(6) as $uni)
                        <a href="/universities/{{ $uni->slug }}" 
                           class="group bg-slate-50 rounded-2xl p-6 hover:bg-orange-50 hover:shadow-lg transition-all duration-300 border border-slate-200 hover:border-orange-200">
                            <div class="flex items-start gap-4">
                                <div class="w-14 h-14 bg-white rounded-xl flex items-center justify-center shrink-0 border border-slate-200">
                                    @if($uni->logo_url)
                                        <img src="{{ $uni->logo_url }}" class="max-w-full max-h-full p-2" />
                                    @else
                                        <i data-lucide="graduation-cap" class="w-6 h-6 text-slate-400"></i>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-bold text-slate-900 leading-tight mb-2 group-hover:text-orange-600 transition-colors">
                                        {{ app()->getLocale() == 'ar' && $uni->name_ar ? $uni->name_ar : $uni->name_en }}
                                    </h4>
                                    <div class="flex items-center gap-3 text-sm text-slate-600">
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="award" class="w-4 h-4"></i>
                                            QS #{{ $uni->qs_ranking ?: 'N/A' }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="map-pin" class="w-4 h-4"></i>
                                            {{ $uni->city ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </section>

                <!-- Scholarships Section -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-10">
                    <div class="flex justify-between items-center mb-8">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-yellow-600 rounded-xl flex items-center justify-center">
                                <i data-lucide="award" class="w-6 h-6 text-white"></i>
                            </div>
                            <h2 class="text-3xl font-bold text-slate-900">{{ \App\Helpers\TranslationHelper::translate('scholarships.featured_scholarships') }}</h2>
                        </div>
                        <a href="/scholarships?country={{ $country->slug }}" 
                           class="text-orange-600 hover:text-orange-700 font-bold text-sm flex items-center gap-2 transition-colors">
                            {{ \App\Helpers\TranslationHelper::translate('common.view_all') }}
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach($country->scholarships->take(4) as $scholarship)
                        <div class="bg-gradient-to-br from-orange-50 to-amber-50 rounded-2xl p-6 border border-orange-100 hover:shadow-lg transition-all duration-300">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h4 class="font-bold text-slate-900 leading-tight mb-2">
                                        {{ app()->getLocale() == 'ar' && $scholarship->title_ar ? $scholarship->title_ar : $scholarship->title_en }}
                                    </h4>
                                    <div class="flex items-center gap-2 text-sm text-slate-600">
                                        <span class="px-2 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-bold">
                                            {{ $scholarship->funding_type ?? 'Full Funding' }}
                                        </span>
                                        <span class="flex items-center gap-1">
                                            <i data-lucide="calendar" class="w-4 h-4"></i>
                                            {{ $scholarship->deadline ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="text-2xl font-bold text-orange-600">
                                    €{{ number_format($scholarship->amount ?? 0) }}
                                </div>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed line-clamp-3">
                                {{ app()->getLocale() == 'ar' && $scholarship->description_ar ? $scholarship->description_ar : ($scholarship->description_en ?? 'No description available') }}
                            </p>
                        </div>
                        @endforeach
                    </div>
                </section>

                <!-- Popular Fields Section -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="book-open" class="w-6 h-6 text-white"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-slate-900">{{ \App\Helpers\TranslationHelper::translate('countries.popular_fields') }}</h2>
                    </div>
                    
                    <div class="flex flex-wrap gap-3">
                        @foreach(['engineering', 'business', 'medicine', 'computer_science', 'arts', 'law'] as $fieldKey)
                        <span class="px-4 py-2 bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 rounded-full text-sm font-bold hover:from-purple-200 hover:to-pink-200 transition-colors cursor-pointer">
                            {{ \App\Helpers\TranslationHelper::translate('countries.fields.' . $fieldKey) }}
                        </span>
                        @endforeach
                    </div>
                </section>

                <!-- Cost of Living Section -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="home" class="w-6 h-6 text-white"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-slate-900">{{ \App\Helpers\TranslationHelper::translate('countries.cost_of_living') }}</h2>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach([
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.monthly_rent'), 'amount' => '€450 - €900', 'icon' => 'home'],
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.food_dining'), 'amount' => '€250 - €400', 'icon' => 'utensils'],
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.transport'), 'amount' => '€50 - €100', 'icon' => 'car'],
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.insurance'), 'amount' => '€80 - €120', 'icon' => 'shield'],
                        ] as $item)
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 rounded-xl p-4 border border-green-100">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-2 text-green-700 font-medium">
                                    <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4"></i>
                                    {{ $item['label'] }}
                                </div>
                            </div>
                            <div class="text-2xl font-bold text-green-900">{{ $item['amount'] }}</div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="mt-6 p-6 bg-gradient-to-r from-green-100 to-emerald-100 rounded-2xl border border-green-200 text-center">
                        <div class="text-sm text-green-700 mb-2 font-medium">{{ \App\Helpers\TranslationHelper::translate('countries.total_estimate') }}</div>
                        <div class="text-3xl font-bold text-green-900">€830 - €1,520</div>
                        <div class="text-sm text-green-600">{{ \App\Helpers\TranslationHelper::translate('countries.per_month') }}</div>
                    </div>
                </section>

                <!-- Requirements Section -->
                <section class="bg-white rounded-3xl shadow-sm border border-slate-200 p-10">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="clipboard-check" class="w-6 h-6 text-white"></i>
                        </div>
                        <h2 class="text-3xl font-bold text-slate-900">{{ \App\Helpers\TranslationHelper::translate('countries.requirements') }}</h2>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="languages" class="w-4 h-4 text-indigo-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 mb-1">{{ \App\Helpers\TranslationHelper::translate('countries.language_requirements') }}</h4>
                                    <p class="text-slate-600 text-sm leading-relaxed">
                                        {{ $country->language_requirements ?? \App\Helpers\TranslationHelper::translate('countries.language_default') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="file-text" class="w-4 h-4 text-indigo-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 mb-1">{{ \App\Helpers\TranslationHelper::translate('countries.academic_requirements') }}</h4>
                                    <p class="text-slate-600 text-sm leading-relaxed">
                                        {{ $country->academic_requirements ?? \App\Helpers\TranslationHelper::translate('countries.academic_default') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="credit-card" class="w-4 h-4 text-indigo-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 mb-1">{{ \App\Helpers\TranslationHelper::translate('countries.financial_requirements') }}</h4>
                                    <p class="text-slate-600 text-sm leading-relaxed">
                                        {{ $country->financial_requirements ?? \App\Helpers\TranslationHelper::translate('countries.financial_default') }}
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center shrink-0">
                                    <i data-lucide="passport" class="w-4 h-4 text-indigo-600"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-slate-900 mb-1">{{ \App\Helpers\TranslationHelper::translate('countries.visa_info') }}</h4>
                                    <p class="text-slate-600 text-sm leading-relaxed">
                                        {{ $country->visa_info ?? \App\Helpers\TranslationHelper::translate('countries.visa_default') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

            </main>

            <!-- RIGHT COLUMN - STICKY SIDEBAR -->
            <aside class="lg:w-96 space-y-6">
                
                <!-- Country Info Card -->
                <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-8 sticky top-24">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="info" class="w-5 h-5 text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">{{ \App\Helpers\TranslationHelper::translate('countries.country_info') }}</h3>
                    </div>
                    
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-sm text-slate-600">{{ \App\Helpers\TranslationHelper::translate('countries.capital') }}</span>
                            <span class="text-sm font-bold text-slate-900">{{ $country->capital ?? 'N/A' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-sm text-slate-600">{{ \App\Helpers\TranslationHelper::translate('countries.currency') }}</span>
                            <span class="text-sm font-bold text-slate-900">{{ $country->currency ?? 'EUR' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3 border-b border-slate-100">
                            <span class="text-sm text-slate-600">{{ \App\Helpers\TranslationHelper::translate('countries.language') }}</span>
                            <span class="text-sm font-bold text-slate-900">{{ $country->language ?? 'English' }}</span>
                        </div>
                        <div class="flex justify-between items-center py-3">
                            <span class="text-sm text-slate-600">{{ \App\Helpers\TranslationHelper::translate('countries.study_levels') }}</span>
                            <span class="text-sm font-bold text-slate-900">{{ \App\Helpers\TranslationHelper::translate('countries.levels_list') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-gradient-to-br from-orange-600 to-amber-600 rounded-3xl shadow-lg p-8 text-white">
                    <h3 class="text-xl font-bold mb-6">{{ \App\Helpers\TranslationHelper::translate('countries.quick_actions') }}</h3>
                    <div class="space-y-3">
                        <a href="/scholarships?country={{ $country->slug }}" 
                           class="w-full px-6 py-4 bg-white/20 backdrop-blur-sm rounded-2xl font-bold hover:bg-white/30 transition-all duration-300 border border-white/20 text-center flex items-center justify-center gap-3">
                            <i data-lucide="award" class="w-5 h-5"></i>
                            {{ \App\Helpers\TranslationHelper::translate('countries.apply_now') }}
                        </a>
                        <a href="/universities?country={{ $country->slug }}" 
                           class="w-full px-6 py-4 bg-white text-orange-600 rounded-2xl font-bold hover:bg-orange-50 transition-all duration-300 text-center flex items-center justify-center gap-3">
                            <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                            {{ \App\Helpers\TranslationHelper::translate('countries.browse_universities') }}
                        </a>
                    </div>
                </div>

                <!-- Tips Box -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-3xl border border-blue-100 p-6">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="lightbulb" class="w-5 h-5 text-white"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900">{{ \App\Helpers\TranslationHelper::translate('countries.tips') }}</h3>
                    </div>
                    <div class="space-y-3">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3 h-3 text-blue-600"></i>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed">
                                {{ \App\Helpers\TranslationHelper::translate('countries.tip_1') }}
                            </p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3 h-3 text-blue-600"></i>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed">
                                {{ \App\Helpers\TranslationHelper::translate('countries.tip_2') }}
                            </p>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="check" class="w-3 h-3 text-blue-600"></i>
                            </div>
                            <p class="text-slate-600 text-sm leading-relaxed">
                                {{ \App\Helpers\TranslationHelper::translate('countries.tip_3') }}
                            </p>
                        </div>
                    </div>
                </div>

            </aside>
        </div>
    </div>

    <!-- Mobile Filter Toggle Button -->
    <button onclick="toggleMobileSidebar()" class="lg:hidden fixed bottom-6 right-6 w-14 h-14 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-full shadow-lg hover:shadow-xl hover:scale-110 transition-all duration-300 z-40 flex items-center justify-center">
        <i data-lucide="sliders-horizontal" class="w-6 h-6"></i>
    </button>

    <!-- Mobile Sidebar Overlay -->
    <div id="mobileSidebarOverlay" class="fixed inset-0 bg-black/40 backdrop-blur-sm z-50 hidden lg:hidden" onclick="toggleMobileSidebar()"></div>
    
    <!-- Mobile Sidebar -->
    <div id="mobileSidebar" class="fixed inset-y-0 right-0 w-80 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 lg:hidden z-50 overflow-y-auto">
        <!-- Content will be cloned from desktop sidebar -->
    </div>

</div>

<script>
function toggleMobileSidebar() {
    const sidebar = document.getElementById('mobileSidebar');
    const overlay = document.getElementById('mobileSidebarOverlay');
    
    sidebar.classList.toggle('translate-x-full');
    overlay.classList.toggle('hidden');
}

// Clone sidebar content for mobile
document.addEventListener('DOMContentLoaded', function() {
    const desktopSidebar = document.querySelector('aside');
    const mobileSidebar = document.getElementById('mobileSidebar');
    
    if (desktopSidebar && mobileSidebar) {
        mobileSidebar.innerHTML = desktopSidebar.innerHTML;
    }
    
    // Initialize Lucide icons
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});

// Smooth scrolling for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});
</script>
@endsection
