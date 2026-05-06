@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50/30">

    <!-- ====== HERO SECTION ====== -->
    <section class="relative pt-20 pb-16 lg:pt-24 lg:pb-20 overflow-hidden bg-gradient-to-br from-indigo-600 via-blue-600 to-cyan-600 text-white">
        <!-- Premium Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/90 via-blue-600/90 to-cyan-600/90"></div>
        <div class="absolute top-0 right-0 w-1/2 h-96 bg-gradient-to-br from-white/10 to-transparent rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-1/3 h-96 bg-gradient-to-tr from-cyan-400/20 to-transparent rounded-full blur-3xl"></div>

        <div class="px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Hero Badge -->
            <div class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 backdrop-blur-md text-white rounded-full text-sm font-bold uppercase tracking-wider mb-8 border border-white/20">
                <i data-lucide="award" class="w-4 h-4"></i>
                {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.premium_opportunity') ?? 'Premium Scholarship' }}
            </div>
            
            <div class="max-w-4xl">
                <!-- Scholarship Title & Meta -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black mb-4 leading-tight">
                    {{ app()->getLocale() == 'ar' && $scholarship->title_ar ? $scholarship->title_ar : $scholarship->title }}
                </h1>
                
                <!-- Key Info -->
                <div class="flex flex-wrap gap-3 mb-6">
                    <!-- Funding Badge -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-bold"
                         @if($scholarship->funding_type == 'full')
                            class="bg-gradient-to-r from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/30"
                        @elseif($scholarship->funding_type == 'partial')
                            class="bg-gradient-to-r from-amber-500 to-orange-600 text-white shadow-lg shadow-amber-500/30"
                        @else
                            class="bg-gradient-to-r from-gray-500 to-slate-600 text-white shadow-lg shadow-gray-500/30"
                        @endif
                    >
                        @if($scholarship->funding_type == 'full')
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.fully_funded') }}
                        @elseif($scholarship->funding_type == 'partial')
                            <i data-lucide="minus-circle" class="w-4 h-4"></i>
                            {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.partially_funded') }}
                        @else
                            <i data-lucide="circle" class="w-4 h-4"></i>
                            {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.self_funded') }}
                        @endif
                    </div>
                    
                    <!-- University & Country -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-sm">
                        <i data-lucide="graduation-cap" class="w-4 h-4 text-indigo-600"></i>
                        <span class="font-semibold">{{ $scholarship->university->name_en ?? $scholarship->provider_name }}</span>
                    </div>
                    
                    <!-- Country Flag -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-sm">
                        <i data-lucide="map-pin" class="w-4 h-4 text-indigo-600"></i>
                        <span class="font-semibold">{{ app()->getLocale() == 'ar' && $scholarship->country->name_ar ? $scholarship->country->name_ar : $scholarship->country->name_en }}</span>
                    </div>
                    
                    <!-- Deadline (Urgent) -->
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm
                        @if($scholarship->application_deadline && \Carbon\Carbon::parse($scholarship->application_deadline)->diffInDays(now()) <= 30)
                            class="bg-gradient-to-r from-red-500 to-rose-600 text-white shadow-lg shadow-red-500/30 animate-pulse"
                        @else
                            class="bg-white/10 backdrop-blur-sm text-slate-700"
                        @endif
                    ">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                        @if($scholarship->application_deadline)
                            @if(\Carbon\Carbon::parse($scholarship->application_deadline)->diffInDays(now()) <= 30)
                                <span class="font-bold animate-pulse">{{ \Carbon\Carbon::parse($scholarship->application_deadline)->diffInDays(now()) }} {{ \App\Helpers\TranslationHelper::translate('dates.days_left') }} 🔥</span>
                            @else
                                <span class="font-semibold">{{ \Carbon\Carbon::parse($scholarship->application_deadline)->format('M d, Y') }}</span>
                            @endif
                        @else
                            <span class="font-semibold">{{ \App\Helpers\TranslationHelper::translate('dates.rolling') }}</span>
                        @endif
                    </div>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 mt-8">
                    <a href="{{ $scholarship->application_link }}" target="_blank"
                        class="flex-1 px-8 py-4 bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-2xl font-bold text-center shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-3 group">
                        <i data-lucide="external-link" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        <span>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.apply_now') }}</span>
                    </a>
                    
                    <button onclick="toggleBookmark({{ $scholarship->id }})" 
                        class="px-6 py-4 bg-white text-slate-700 rounded-2xl font-bold shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-3 group">
                        <i data-lucide="heart" class="w-5 h-5 group-hover:fill-current transition-colors"></i>
                        <span>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.save_scholarship') }}</span>
                    </button>
                </div>

                <!-- Back Navigation -->
                <div class="mt-8">
                    <a href="/scholarships" class="inline-flex items-center gap-2 text-white/80 hover:text-white transition-colors">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.back_to_all_scholarships') }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ====== MAIN CONTENT AREA ====== -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid lg:grid-cols-3 gap-8">
            
            <!-- LEFT COLUMN - Main Content -->
            <div class="lg:col-span-2 space-y-8">
                
                <!-- About Section -->
                <section class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl flex items-center justify-center">
                            <i data-lucide="info" class="w-6 h-6 text-indigo-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.about_this_scholarship') }}</h2>
                    </div>
                    
                    <div class="prose prose-gray max-w-none text-gray-600 leading-relaxed">
                        {!! (app()->getLocale() == 'ar' && $scholarship->description_ar) ? $scholarship->description_ar : ($scholarship->description ?? \App\Helpers\TranslationHelper::translate('scholarship_detail.description_coming_soon')) !!}
                    </div>
                </section>

                <!-- Benefits Section -->
                <section class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-50 to-teal-50 rounded-2xl flex items-center justify-center">
                            <i data-lucide="gift" class="w-6 h-6 text-emerald-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.financial_benefits') }}</h2>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Coverage Cards -->
                        @if($scholarship->covers_tuition)
                        <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-2xl border border-green-200">
                            <div class="flex items-center gap-3 mb-2">
                                <i data-lucide="check-circle-2" class="w-5 h-5 text-green-600"></i>
                                <span class="font-bold text-green-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.tuition_fees') }}</span>
                            </div>
                            <p class="text-sm text-green-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.tuition_covered') }}</p>
                        </div>
                        @endif

                        @if($scholarship->covers_living)
                        <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-2xl border border-blue-200">
                            <div class="flex items-center gap-3 mb-2">
                                <i data-lucide="home" class="w-5 h-5 text-blue-600"></i>
                                <span class="font-bold text-blue-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.living_expenses') }}</span>
                            </div>
                            <p class="text-sm text-blue-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.living_covered') }}</p>
                        </div>
                        @endif

                        @if($scholarship->covers_airfare)
                        <div class="bg-gradient-to-br from-purple-50 to-pink-50 p-6 rounded-2xl border border-purple-200">
                            <div class="flex items-center gap-3 mb-2">
                                <i data-lucide="plane" class="w-5 h-5 text-purple-600"></i>
                                <span class="font-bold text-purple-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.travel_costs') }}</span>
                            </div>
                            <p class="text-sm text-purple-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.airfare_covered') }}</p>
                        </div>
                        @endif

                        @if($scholarship->monthly_stipend)
                        <div class="bg-gradient-to-br from-amber-50 to-orange-50 p-6 rounded-2xl border border-amber-200">
                            <div class="flex items-center gap-3 mb-2">
                                <i data-lucide="banknote" class="w-5 h-5 text-amber-600"></i>
                                <span class="font-bold text-amber-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.monthly_stipend') }}</span>
                            </div>
                            <p class="text-sm text-amber-700">€{{ number_format($scholarship->monthly_stipend) }} / {{ \App\Helpers\TranslationHelper::translate('dates.month') }}</p>
                        </div>
                        @endif

                        @if($scholarship->covers_health_insurance)
                        <div class="bg-gradient-to-br from-rose-50 to-red-50 p-6 rounded-2xl border border-rose-200">
                            <div class="flex items-center gap-3 mb-2">
                                <i data-lucide="shield-check" class="w-5 h-5 text-rose-600"></i>
                                <span class="font-bold text-rose-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.health_insurance') }}</span>
                            </div>
                            <p class="text-sm text-rose-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.health_covered') }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Total Value -->
                    @if($scholarship->total_value)
                    <div class="mt-6 p-6 bg-gradient-to-br from-indigo-50 to-blue-50 rounded-2xl border border-indigo-200">
                        <div class="text-center">
                            <div class="text-sm text-indigo-600 font-semibold mb-2">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.total_value') }}</div>
                            <div class="text-3xl font-black text-bold">€{{ number_format($scholarship->total_value) }}</div>
                        </div>
                    </div>
                    @endif
                </section>

                <!-- Eligibility Section -->
                <section class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-rose-50 to-orange-50 rounded-2xl flex items-center justify-center">
                            <i data-lucide="users" class="w-6 h-6 text-orange-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.eligibility_criteria') }}</h2>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <!-- Age Requirement -->
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200">
                            <div class="flex items-center gap-3 mb-2">
                                <i data-lucide="calendar" class="w-5 h-5 text-gray-600"></i>
                                <span class="font-bold text-gray-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.age_requirement') }}</span>
                            </div>
                            <p class="text-sm text-gray-700">
                                @if($scholarship->age_min && $scholarship->age_max)
                                    {{ $scholarship->age_min }} - {{ $scholarship->age_max }} {{ \App\Helpers\TranslationHelper::translate('dates.years') }}
                                @else
                                    {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.no_age_restriction') }}
                                @endif
                            </p>
                        </div>

                        <!-- Education Level -->
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200">
                            <div class="flex items-center gap-3 mb-2">
                                <i data-lucide="graduation-cap" class="w-5 h-5 text-gray-600"></i>
                                <span class="font-bold text-gray-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.education_level') }}</span>
                            </div>
                            <p class="text-sm text-gray-700">{{ $scholarship->degree->name ?? \App\Helpers\TranslationHelper::translate('scholarship_detail.postgraduate') }}</p>
                        </div>

                        <!-- Language Requirements -->
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200">
                            <div class="flex items-center gap-3 mb-2">
                                <i data-lucide="languages" class="w-5 h-5 text-gray-600"></i>
                                <span class="font-bold text-gray-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.language_requirements') }}</span>
                            </div>
                            <div class="space-y-2 text-sm text-gray-700">
                                @if($scholarship->english_required)
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="check-circle-2" class="w-4 h-4 text-green-500"></i>
                                        <span>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.english_required') }}</span>
                                    </div>
                                @else
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="x-circle" class="w-4 h-4 text-gray-400"></i>
                                        <span>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.no_english_required') }}</span>
                                    </div>
                                @endif

                                @if($scholarship->ielts_minimum)
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="check-circle-2" class="w-4 h-4 text-blue-500"></i>
                                        <span>IELTS: {{ $scholarship->ielts_minimum }}</span>
                                    </div>
                                @endif

                                @if($scholarship->toefl_minimum)
                                    <div class="flex items-center gap-2">
                                        <i data-lucide="check-circle-2" class="w-4 h-4 text-blue-500"></i>
                                        <span>TOEFL: {{ $scholarship->toefl_minimum }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- GPA Requirement -->
                        @if($scholarship->gpa_minimum)
                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-200">
                            <div class="flex items-center gap-3 mb-2">
                                <i data-lucide="trending-up" class="w-5 h-5 text-gray-600"></i>
                                <span class="font-bold text-gray-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.minimum_gpa') }}</span>
                            </div>
                            <p class="text-sm text-gray-700">{{ $scholarship->gpa_minimum }}/4.0 {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.or_higher') }}</p>
                        </div>
                        @endif
                    </div>
                </section>

                <!-- Application Process -->
                <section class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl flex items-center justify-center">
                            <i data-lucide="list-checks" class="w-6 h-6 text-blue-600"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.application_process') }}</h2>
                    </div>
                    
                    <div class="space-y-4">
                        <!-- Step 1 -->
                        <div class="flex gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                            <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 font-bold">1</div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.step_1') }}</h4>
                                <p class="text-sm text-gray-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.step_1_description') }}</p>
                            </div>
                        </div>

                        <!-- Step 2 -->
                        <div class="flex gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                            <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 font-bold">2</div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.step_2') }}</h4>
                                <p class="text-sm text-gray-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.step_2_description') }}</p>
                            </div>
                        </div>

                        <!-- Step 3 -->
                        <div class="flex gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                            <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 font-bold">3</div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.step_3') }}</h4>
                                <p class="text-sm text-gray-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.step_3_description') }}</p>
                            </div>
                        </div>

                        <!-- Step 4 -->
                        <div class="flex gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                            <div class="w-8 h-8 bg-green-100 rounded-xl flex items-center justify-center text-green-600 font-bold">✓</div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.step_4') }}</h4>
                                <p class="text-sm text-gray-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.step_4_description') }}</p>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <!-- RIGHT COLUMN - Sticky Sidebar -->
            <aside class="lg:sticky lg:top-24 space-y-6">
                
                <!-- Key Info Card -->
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i data-lucide="sparkles" class="w-5 h-5 text-indigo-600"></i>
                        {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.key_information') }}
                    </h3>
                    
                    <div class="space-y-4">
                        <!-- Degree Level -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-2xl border border-gray-200">
                            <span class="text-sm text-gray-600">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.degree_level') }}</span>
                            <span class="font-bold text-gray-900">{{ $scholarship->degree->name ?? \App\Helpers\TranslationHelper::translate('scholarship_detail.postgraduate') }}</span>
                        </div>

                        <!-- Location -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-2xl border border-gray-200">
                            <span class="text-sm text-gray-600">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.location') }}</span>
                            <span class="font-bold text-gray-900">{{ app()->getLocale() == 'ar' && $scholarship->country->name_ar ? $scholarship->country->name_ar : $scholarship->country->name_en }}</span>
                        </div>

                        <!-- Funding Type -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-2xl border border-gray-200">
                            <span class="text-sm text-gray-600">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.funding_type') }}</span>
                            <span class="font-bold capitalize
                                @if($scholarship->funding_type == 'full') text-green-600
                                @elseif($scholarship->funding_type == 'partial') text-amber-600
                                @else text-gray-600
                                @endif
                            ">{{ str_replace('_', ' ', $scholarship->funding_type) }}</span>
                        </div>

                        <!-- Duration -->
                        @if($scholarship->duration_months)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-2xl border border-gray-200">
                            <span class="text-sm text-gray-600">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.duration') }}</span>
                            <span class="font-bold text-gray-900">{{ $scholarship->duration_months }} {{ \App\Helpers\TranslationHelper::translate('dates.months') }}</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Deadline Progress -->
                @if($scholarship->application_deadline)
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                        <i data-lucide="clock" class="w-5 h-5 text-indigo-600"></i>
                        {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.deadline_countdown') }}
                    </h3>
                    
                    <!-- Progress Bar -->
                    <div class="mb-4">
                        <div class="flex justify-between text-sm text-gray-600 mb-2">
                            <span>{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.time_remaining') }}</span>
                            <span class="font-bold">{{ \Carbon\Carbon::parse($scholarship->application_deadline)->diffInDays(now()) }} {{ \App\Helpers\TranslationHelper::translate('dates.days') }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            @php
                                $totalDays = 90; // Total period for countdown
                                $remainingDays = \Carbon\Carbon::parse($scholarship->application_deadline)->diffInDays(now());
                                $percentage = max(0, min(100, (($totalDays - $remainingDays) / $totalDays) * 100));
                            @endphp
                            <div class="bg-gradient-to-r from-indigo-600 to-blue-600 h-3 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                        </div>
                    </div>

                    <!-- Final Date -->
                    <div class="text-center p-4 bg-red-50 rounded-2xl border border-red-200">
                        <div class="text-sm text-red-600 mb-1">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.application_closes') }}</div>
                        <div class="text-lg font-bold text-red-800">{{ \Carbon\Carbon::parse($scholarship->application_deadline)->format('F j, Y') }}</div>
                    </div>
                </div>
                @endif

                <!-- Sticky CTA -->
                <div class="bg-gradient-to-br from-indigo-600 to-blue-600 p-6 rounded-3xl shadow-xl border border-indigo-200 sticky bottom-0">
                    <a href="{{ $scholarship->application_link }}" target="_blank"
                        class="w-full py-4 bg-white text-indigo-600 rounded-2xl font-bold text-center shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 flex items-center justify-center gap-3 group">
                        <i data-lucide="rocket" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                        <span class="text-lg">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.apply_now_urgent') }}</span>
                    </a>
                </div>

                <!-- Trust Indicators -->
                <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-6 mt-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.trust_indicators') }}</h3>
                    
                    <div class="space-y-3">
                        @if($scholarship->is_verified)
                        <div class="flex items-center gap-3 p-3 bg-green-50 rounded-2xl border border-green-200">
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-green-600"></i>
                            <div>
                                <span class="font-bold text-green-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.verified_scholarship') }}</span>
                                <p class="text-xs text-green-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.verified_description') }}</p>
                            </div>
                        </div>
                        @endif

                        @if($scholarship->application_link && str_contains($scholarship->application_link, 'official'))
                        <div class="flex items-center gap-3 p-3 bg-blue-50 rounded-2xl border border-blue-200">
                            <i data-lucide="shield-check" class="w-5 h-5 text-blue-600"></i>
                            <div>
                                <span class="font-bold text-blue-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.official_portal') }}</span>
                                <p class="text-xs text-blue-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.official_description') }}</p>
                            </div>
                        </div>
                        @endif

                        @if(!$scholarship->covers_tuition && !$scholarship->covers_living && $scholarship->funding_type == 'self')
                        <div class="flex items-center gap-3 p-3 bg-amber-50 rounded-2xl border border-amber-200">
                            <i data-lucide="dollar-sign" class="w-5 h-5 text-amber-600"></i>
                            <div>
                                <span class="font-bold text-amber-800">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.application_fee') }}</span>
                                <p class="text-xs text-amber-700">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.no_fee_description') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                    </p>
                </div>
            </aside>
        </div>
    </div>
</div>
@endsection
