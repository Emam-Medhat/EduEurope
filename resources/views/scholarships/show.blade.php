@extends('layouts.app')

@section('title', ($isAr ?? false) ? ($scholarship->title_ar ?: $scholarship->title) : $scholarship->title)
@section('meta_description', strip_tags(($isAr ?? false) && $scholarship->description_ar ? $scholarship->description_ar : ($scholarship->description ?? '')))

@push('head')
<script type="application/ld+json">
@verbatim
{
    "@context": "https://schema.org",
    "@type": "EducationalOccupationalProgram",
@endverbatim
    "name": "{{ addslashes($scholarship->title) }}",
    "description": "{{ addslashes(strip_tags($scholarship->description ?? '')) }}",
    "url": "{{ route('scholarships.show', $scholarship->slug) }}",
    "applicationDeadline": "{{ $scholarship->application_deadline?->toIso8601String() }}",
    "provider": {
        "@type": "Organization",
        "name": "{{ addslashes($scholarship->provider_name ?? $scholarship->university?->name_en ?? '') }}"
    },
    "educationalProgramMode": "{{ $scholarship->university ? 'full-time' : 'part-time' }}"
}
</script>
@endpush

@section('content')
@php
$isAr = app()->getLocale() === 'ar';
$title = $isAr && $scholarship->title_ar ? $scholarship->title_ar : $scholarship->title;
$description = $isAr && $scholarship->description_ar ? $scholarship->description_ar : ($scholarship->description ?? '');
$countryName = $isAr && $scholarship->country?->name_ar ? $scholarship->country->name_ar : ($scholarship->country?->name_en ?? '');

$deadline = $scholarship->application_deadline;
$daysLeft = $deadline ? now()->diffInDays($deadline, false) : null;
$isExpiringSoon = $daysLeft !== null && $daysLeft >= 0 && $daysLeft <= 7;
$isExpired = $daysLeft !== null && $daysLeft < 0;
$totalDays = 90;
$progressPct = $deadline && !$isExpired ? max(0, min(100, (($totalDays - min($daysLeft, $totalDays)) / $totalDays) * 100)) : 100;
@endphp

<div class="min-h-screen bg-secondary-50" {{ $isAr ? 'dir="rtl"' : '' }}>

    {{-- Expired / closing soon warning banner --}}
    @if($isExpired)
    <div class="border-b border-danger-200 bg-danger-50 px-4 py-3 text-center text-sm font-semibold text-danger-700" role="alert">
        <i data-lucide="alert-circle" class="me-2 inline h-4 w-4" aria-hidden="true"></i>
        {{ $isAr ? 'انتهى موعد التقديم لهذه المنحة' : 'The application deadline for this scholarship has passed' }}
    </div>
    @elseif($isExpiringSoon)
    <div class="border-b border-danger-200 bg-danger-50 px-4 py-3 text-center text-sm font-semibold text-danger-700" role="alert">
        <i data-lucide="clock" class="me-2 inline h-4 w-4" aria-hidden="true"></i>
        {{ $isAr ? "يتبقى $daysLeft يوم على انتهاء التقديم — قدم الآن!" : "Only $daysLeft days left to apply — act now!" }}
    </div>
    @endif

    {{-- ── HERO ── --}}
    <header class="relative overflow-hidden">
        {{-- Cover image or gradient --}}
        <div class="absolute inset-0">
            @if($scholarship->image_url)
            <img src="{{ $scholarship->image_url }}" alt="" role="presentation"
                 class="h-full w-full object-cover opacity-30" loading="lazy" decoding="async">
            @endif
            <div class="absolute inset-0 bg-gradient-to-b from-secondary-900 via-secondary-800 to-secondary-900"></div>
        </div>

        <div class="container-app relative z-10 px-4 py-16 sm:px-6 lg:py-24">
            {{-- Back --}}
            <a href="{{ route('scholarships.index') }}"
               class="mb-8 inline-flex items-center gap-2 text-sm font-semibold text-secondary-300 transition-colors hover:text-white">
                <i data-lucide="arrow-left" class="h-4 w-4" aria-hidden="true"></i>
                {{ $isAr ? 'العودة للمنح' : 'Back to Scholarships' }}
            </a>

            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div class="flex-1">
                    {{-- Badges --}}
                    <div class="mb-5 flex flex-wrap gap-2">
                        @if($scholarship->funding_type === 'full')
                        <span class="badge-success">
                            <i data-lucide="check-circle" class="me-1 h-3 w-3" aria-hidden="true"></i>
                            {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.fully_funded') }}
                        </span>
                        @endif
                        @if($scholarship->funding_type === 'partial')
                        <span class="badge-warning">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.partially_funded') }}</span>
                        @endif
                        @if($scholarship->is_verified)
                        <span class="badge-primary">
                            <i data-lucide="shield-check" class="me-1 h-3 w-3" aria-hidden="true"></i>
                            {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.verified_scholarship') }}
                        </span>
                        @endif
                        @if($isExpiringSoon)
                        <span class="badge-danger">
                            <i data-lucide="clock" class="me-1 h-3 w-3" aria-hidden="true"></i>
                            {{ $isAr ? 'ينتهي قريباً' : 'Closing Soon' }}
                        </span>
                        @endif
                    </div>

                    <h1 class="mb-4 text-3xl font-black text-white lg:text-5xl text-balance">{{ $title }}</h1>

                    <div class="flex flex-wrap items-center gap-5 text-sm font-semibold text-secondary-300">
                        @if($scholarship->provider_name || $scholarship->university)
                        <span class="flex items-center gap-2">
                            <i data-lucide="building-2" class="h-4 w-4 text-primary-400" aria-hidden="true"></i>
                            {{ $scholarship->provider_name ?? $scholarship->university?->name_en }}
                        </span>
                        @endif
                        @if($countryName)
                        <span class="flex items-center gap-2">
                            <i data-lucide="map-pin" class="h-4 w-4 text-primary-400" aria-hidden="true"></i>
                            {{ $countryName }}
                        </span>
                        @endif
                        @if($deadline && !$isExpired)
                        <span class="flex items-center gap-2 {{ $isExpiringSoon ? 'text-danger-400' : '' }}">
                            <i data-lucide="calendar" class="h-4 w-4" aria-hidden="true"></i>
                            {{ $isAr ? 'الموعد النهائي:' : 'Deadline:' }} {{ $deadline->format('M d, Y') }}
                        </span>
                        @endif
                    </div>
                </div>

                {{-- Action buttons on hero --}}
                <div class="flex shrink-0 flex-col gap-3 sm:flex-row lg:flex-col">
                    @if($scholarship->application_link)
                    <a href="{{ $scholarship->application_link }}" target="_blank" rel="noopener noreferrer"
                       class="btn-primary justify-center"
                       aria-label="{{ $isAr ? 'التقديم على المنحة' : 'Apply for scholarship' }} ({{ $isAr ? 'يفتح في نافذة جديدة' : 'opens in new window' }})">
                        <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                        {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.apply_now') }}
                    </a>
                    @endif
                    @auth
                    <button type="button"
                        x-data="{ saved: {{ auth()->user()->hasSavedScholarship($scholarship->id) ? 'true' : 'false' }}, loading: false }"
                        @click="
                            loading = true;
                            const was = saved; saved = !saved;
                            fetch('{{ route('dashboard.scholarships.toggle-save', $scholarship->id) }}', {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json' }
                            }).then(r => r.json()).then(d => {
                                saved = d.saved ?? saved;
                                $store.toast.show(saved ? '{{ $isAr ? 'تم الحفظ' : 'Saved!' }}' : '{{ $isAr ? 'تم الإلغاء' : 'Removed' }}');
                            }).catch(() => { saved = was; }).finally(() => loading = false);
                        "
                        :aria-label="saved ? '{{ $isAr ? 'إلغاء الحفظ' : 'Unsave' }}' : '{{ $isAr ? 'حفظ المنحة' : 'Save scholarship' }}'"
                        class="btn-secondary justify-center">
                        <i data-lucide="bookmark" class="h-4 w-4 transition-colors"
                           :class="saved ? 'fill-primary-600 text-primary-600' : ''" aria-hidden="true"></i>
                        <span x-text="saved ? '{{ $isAr ? 'محفوظة' : 'Saved' }}' : '{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.save_scholarship') }}'"></span>
                    </button>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- ── MAIN BODY ── --}}
    <div class="container-app px-4 py-10 sm:px-6">
        <div class="grid gap-8 lg:grid-cols-[1fr_340px]">

            {{-- Left column: details --}}
            <div class="space-y-8">

                {{-- Quick overview cards --}}
                <section aria-labelledby="overview-heading">
                    <h2 id="overview-heading" class="mb-4 text-xl font-black text-secondary-900">
                        {{ $isAr ? 'نظرة عامة سريعة' : 'Quick Overview' }}
                    </h2>
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                        @php
                        $overviewItems = [
                            ['icon' => 'dollar-sign', 'label' => $isAr ? 'القيمة' : 'Total Value', 'value' => $scholarship->total_value ? '$'.number_format($scholarship->total_value) : ($isAr ? 'متنوع' : 'Varies')],
                            ['icon' => 'clock', 'label' => $isAr ? 'المدة' : 'Duration', 'value' => $scholarship->duration_months ? $scholarship->duration_months.' '.($isAr ? 'شهر' : 'mo.') : ($isAr ? 'غير محدد' : 'N/A')],
                            ['icon' => 'calendar', 'label' => $isAr ? 'الموعد النهائي' : 'Deadline', 'value' => $scholarship->is_rolling_deadline ? ($isAr ? 'مستمر' : 'Rolling') : ($deadline ? $deadline->format('M Y') : ($isAr ? 'غير محدد' : 'N/A'))],
                            ['icon' => 'users', 'label' => $isAr ? 'الجنسيات' : 'Nationalities', 'value' => $scholarship->eligible_nationalities ? implode(', ', array_slice((array)$scholarship->eligible_nationalities, 0, 2)) : ($isAr ? 'الجميع' : 'All')],
                            ['icon' => 'graduation-cap', 'label' => $isAr ? 'الدرجة' : 'Degree', 'value' => $scholarship->degree?->name ?? ($isAr ? 'متنوع' : 'Varies')],
                        ];
                        @endphp
                        @foreach($overviewItems as $item)
                        <div class="card flex flex-col items-center gap-2 p-4 text-center">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-50 text-primary-600">
                                <i data-lucide="{{ $item['icon'] }}" class="h-5 w-5" aria-hidden="true"></i>
                            </div>
                            <dt class="text-[10px] font-black uppercase tracking-wider text-secondary-400">{{ $item['label'] }}</dt>
                            <dd class="text-sm font-black text-secondary-900">{{ $item['value'] }}</dd>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- Coverage chips --}}
                <section class="card p-6" aria-labelledby="coverage-heading">
                    <h2 id="coverage-heading" class="mb-5 text-xl font-black text-secondary-900">
                        {{ $isAr ? 'ما تغطيه المنحة' : 'What This Scholarship Covers' }}
                    </h2>
                    <dl class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                        @foreach([
                            ['covers_tuition', $isAr ? 'رسوم دراسية' : 'Tuition Fees', 'graduation-cap'],
                            ['covers_living', $isAr ? 'معيشة' : 'Living Expenses', 'home'],
                            ['covers_airfare', $isAr ? 'تذكرة طيران' : 'Airfare', 'plane'],
                            ['covers_health_insurance', $isAr ? 'تأمين صحي' : 'Health Insurance', 'heart'],
                            ['covers_books', $isAr ? 'كتب ومستلزمات' : 'Books & Supplies', 'book-open'],
                        ] as [$field, $label, $icon])
                        @php $covered = $scholarship->$field ?? false; @endphp
                        <div class="flex items-center gap-3 rounded-xl {{ $covered ? 'bg-success-50 border border-emerald-200' : 'bg-secondary-50 border border-secondary-200' }} p-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg {{ $covered ? 'bg-success-600 text-white' : 'bg-secondary-200 text-secondary-400' }}">
                                <i data-lucide="{{ $icon }}" class="h-4 w-4" aria-hidden="true"></i>
                            </div>
                            <div>
                                <dt class="text-xs font-bold text-secondary-600">{{ $label }}</dt>
                                <dd class="text-[10px] font-black {{ $covered ? 'text-success-600' : 'text-secondary-400' }}">
                                    {{ $covered ? '✓' : '✗' }} {{ $covered ? ($isAr ? 'مشمولة' : 'Covered') : ($isAr ? 'غير مشمولة' : 'Not covered') }}
                                </dd>
                            </div>
                        </div>
                        @endforeach
                    </dl>
                </section>

                {{-- Requirements --}}
                <section class="card p-6" aria-labelledby="requirements-heading">
                    <h2 id="requirements-heading" class="mb-5 text-xl font-black text-secondary-900">
                        {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.eligibility_criteria') }}
                    </h2>
                    <dl class="grid gap-4 sm:grid-cols-2">
                        @php
                        $reqs = [
                            ['label' => \App\Helpers\TranslationHelper::translate('scholarship_detail.minimum_gpa'), 'value' => $scholarship->gpa_minimum ? $scholarship->gpa_minimum.'/'.$scholarship->gpa_scale : ($isAr ? 'غير محدد' : 'Not specified'), 'icon' => 'bar-chart-2'],
                            ['label' => \App\Helpers\TranslationHelper::translate('scholarship_detail.language_requirements'), 'value' => $scholarship->english_requirement_formatted, 'icon' => 'message-square'],
                            ['label' => $isAr ? 'الجنس' : 'Gender', 'value' => $scholarship->gender_requirement ?: ($isAr ? 'الجميع' : 'Any'), 'icon' => 'users'],
                            ['label' => $isAr ? 'العمر' : 'Age Range', 'value' => ($scholarship->age_min && $scholarship->age_max) ? $scholarship->age_min.'-'.$scholarship->age_max : ($isAr ? 'لا يوجد' : 'No restriction'), 'icon' => 'calendar'],
                            ['label' => $isAr ? 'خطابات التوصية' : 'Reference Letters', 'value' => $scholarship->reference_letters_count ?: ($isAr ? 'غير محدد' : 'Not specified'), 'icon' => 'file-text'],
                            ['label' => $isAr ? 'يشترط مقابلة؟' : 'Interview Required', 'value' => $scholarship->interview_required ? ($isAr ? 'نعم' : 'Yes') : ($isAr ? 'لا' : 'No'), 'icon' => 'video'],
                        ];
                        @endphp
                        @foreach($reqs as $req)
                        <div class="flex items-start gap-3">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-secondary-100 text-secondary-600">
                                <i data-lucide="{{ $req['icon'] }}" class="h-4 w-4" aria-hidden="true"></i>
                            </div>
                            <div>
                                <dt class="text-xs font-bold uppercase tracking-wider text-secondary-400">{{ $req['label'] }}</dt>
                                <dd class="mt-0.5 text-sm font-semibold text-secondary-900">{{ $req['value'] }}</dd>
                            </div>
                        </div>
                        @endforeach
                    </dl>
                </section>

                {{-- Description --}}
                @if($description)
                <section class="card p-6" aria-labelledby="description-heading">
                    <h2 id="description-heading" class="mb-4 text-xl font-black text-secondary-900">
                        {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.about_this_scholarship') }}
                    </h2>
                    <div class="prose-edugate">
                        {!! $description !!}
                    </div>
                </section>
                @endif

                {{-- Host university --}}
                @if($scholarship->university)
                <section class="card p-6" aria-labelledby="university-heading">
                    <h2 id="university-heading" class="mb-4 text-xl font-black text-secondary-900">
                        {{ $isAr ? 'الجامعة المضيفة' : 'Host University' }}
                    </h2>
                    <div class="flex items-center gap-4">
                        @if($scholarship->university->logo_url)
                        <img src="{{ $scholarship->university->logo_url }}" alt="{{ $scholarship->university->name_en }}"
                             class="h-16 w-16 rounded-xl border border-secondary-100 bg-white object-contain p-1 shadow-sm" loading="lazy">
                        @endif
                        <div>
                            <h3 class="font-black text-secondary-900">
                                {{ $isAr && $scholarship->university->name_ar ? $scholarship->university->name_ar : $scholarship->university->name_en }}
                            </h3>
                            <p class="text-sm text-secondary-500">{{ $scholarship->university->city }}, {{ $countryName }}</p>
                            @if($scholarship->university->qs_ranking)
                            <span class="badge-primary mt-2">QS #{{ $scholarship->university->qs_ranking }}</span>
                            @endif
                        </div>
                        <a href="{{ route('universities.show', $scholarship->university->slug) }}"
                           class="btn-ghost ms-auto !py-2 !px-4 !text-sm shrink-0"
                           aria-label="{{ $isAr ? 'عرض صفحة الجامعة' : 'View university page' }}">
                            {{ $isAr ? 'عرض الجامعة' : 'View University' }}
                            <i data-lucide="arrow-right" class="ms-1 h-4 w-4" aria-hidden="true"></i>
                        </a>
                    </div>
                </section>
                @endif

                {{-- Related scholarships --}}
                @if($related->count() > 0)
                <section aria-labelledby="related-heading">
                    <h2 id="related-heading" class="mb-5 text-xl font-black text-secondary-900">
                        {{ $isAr ? 'منح مشابهة' : 'Related Scholarships' }}
                    </h2>
                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($related->take(3) as $rel)
                        @php
                            $relTitle = $isAr && $rel->title_ar ? $rel->title_ar : $rel->title;
                            $relImage = $rel->image_url ?: 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&h=400&fit=crop';
                            $relDeadline = $rel->application_deadline ?? null;
                            $relDaysLeft = $relDeadline ? now()->diffInDays($relDeadline, false) : null;
                        @endphp
                        <article class="card-interactive group relative overflow-hidden">
                            <a href="{{ route('scholarships.show', $rel->slug) }}" class="block">
                                <div class="relative aspect-[16/10] overflow-hidden">
                                    <img src="{{ $relImage }}" alt="{{ $relTitle }}"
                                         class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                         loading="lazy" decoding="async">
                                    <div class="absolute inset-0 bg-gradient-to-t from-secondary-900/60 via-transparent to-transparent"></div>
                                    <div class="absolute start-3 top-3">
                                        <span class="{{ $rel->funding_type === 'full' ? 'badge-success' : 'badge-warning' }}">
                                            {{ $rel->funding_type === 'full' ? ($isAr ? 'كاملة' : 'Full') : ($isAr ? 'جزئية' : 'Partial') }}
                                        </span>
                                    </div>
                                </div>
                                <div class="p-5 space-y-3">
                                    <div>
                                        <h3 class="line-clamp-2 text-base font-bold text-secondary-900 group-hover:text-primary-600 transition-colors">
                                            {{ $relTitle }}
                                        </h3>
                                        <p class="mt-1 text-sm text-secondary-500">
                                            {{ $rel->provider_name ?? $rel->university?->name_en ?? '—' }}
                                        </p>
                                    </div>
                                    @if($relDeadline)
                                    <div class="flex items-center gap-2 text-xs font-medium text-secondary-500">
                                        <i data-lucide="calendar" class="h-3.5 w-3.5" aria-hidden="true"></i>
                                        <span>{{ $relDeadline->format('M d, Y') }}</span>
                                        @if($relDaysLeft !== null && $relDaysLeft >= 0)
                                        <span>· {{ (int) $relDaysLeft }} {{ $isAr ? 'يوم' : 'days left' }}</span>
                                        @endif
                                    </div>
                                    @endif
                                </div>
                            </a>
                        </article>
                        @endforeach
                    </div>
                </section>
                @endif
            </div>

            {{-- ── STICKY SIDEBAR ── --}}
            <aside class="hidden lg:block" aria-label="{{ $isAr ? 'معلومات التقديم' : 'Application info' }}">
                <div class="sticky top-24 space-y-4">

                    {{-- Apply CTA card --}}
                    <div class="card overflow-hidden">
                        <div class="bg-gradient-to-br from-primary-600 to-primary-700 p-5 text-white">
                            <p class="text-xs font-black uppercase tracking-widest text-primary-100">{{ $isAr ? 'موعد الإغلاق' : 'Application Closes' }}</p>
                            @if($scholarship->is_rolling_deadline)
                            <p class="mt-1 text-lg font-black">{{ $isAr ? 'موعد مستمر' : 'Rolling Deadline' }}</p>
                            @elseif($deadline)
                            <p class="mt-1 text-lg font-black">{{ $deadline->format('F j, Y') }}</p>
                            @else
                            <p class="mt-1 text-lg font-black">{{ $isAr ? 'غير محدد' : 'Not specified' }}</p>
                            @endif
                            @if($deadline && $daysLeft !== null && $daysLeft >= 0)
                            <div class="mt-3">
                                <div class="mb-1 flex justify-between text-xs text-primary-200">
                                    <span>{{ $daysLeft }} {{ $isAr ? 'يوم متبقٍّ' : 'days left' }}</span>
                                    <span>{{ round($progressPct) }}%</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-primary-800">
                                    <div class="h-full rounded-full bg-white transition-all duration-1000"
                                         style="width: {{ $progressPct }}%"></div>
                                </div>
                            </div>
                            @endif
                        </div>
                        <div class="space-y-3 p-5">
                            @if($scholarship->application_link)
                            <a href="{{ $scholarship->application_link }}" target="_blank" rel="noopener noreferrer"
                               class="btn-primary w-full justify-center {{ $isExpired ? 'opacity-60 pointer-events-none' : '' }}"
                               aria-label="{{ $isAr ? 'التقديم على المنحة' : 'Apply for scholarship' }}">
                                <i data-lucide="external-link" class="h-4 w-4" aria-hidden="true"></i>
                                {{ $isExpired ? ($isAr ? 'انتهى الموعد' : 'Deadline Passed') : \App\Helpers\TranslationHelper::translate('scholarship_detail.apply_now') }}
                            </a>
                            @endif
                            <button type="button"
                                onclick="navigator.share ? navigator.share({ title: document.title, url: location.href }) : navigator.clipboard.writeText(location.href).then(() => Alpine.store('toast').show('{{ $isAr ? 'تم نسخ الرابط' : 'Link copied!' }}'))"
                                class="btn-secondary w-full justify-center !text-sm"
                                aria-label="{{ $isAr ? 'مشاركة المنحة' : 'Share scholarship' }}">
                                <i data-lucide="share-2" class="h-4 w-4" aria-hidden="true"></i>
                                {{ $isAr ? 'مشاركة' : 'Share' }}
                            </button>
                        </div>
                    </div>

                    {{-- Key info --}}
                    <div class="card p-5">
                        <p class="mb-3 text-xs font-black uppercase tracking-wider text-secondary-400">
                            {{ \App\Helpers\TranslationHelper::translate('scholarship_detail.key_information') }}
                        </p>
                        <dl class="space-y-3 text-sm">
                            @if($scholarship->total_value)
                            <div class="flex justify-between">
                                <dt class="font-medium text-secondary-500">{{ $isAr ? 'القيمة الإجمالية' : 'Total Value' }}</dt>
                                <dd class="font-black text-secondary-900">${{ number_format($scholarship->total_value) }}</dd>
                            </div>
                            @endif
                            @if($scholarship->monthly_stipend)
                            <div class="flex justify-between">
                                <dt class="font-medium text-secondary-500">{{ $isAr ? 'الراتب الشهري' : 'Monthly Stipend' }}</dt>
                                <dd class="font-black text-success-600">${{ number_format($scholarship->monthly_stipend) }}/{{ $isAr ? 'شهر' : 'mo' }}</dd>
                            </div>
                            @endif
                            <div class="flex justify-between">
                                <dt class="font-medium text-secondary-500">{{ $isAr ? 'نوع التمويل' : 'Funding Type' }}</dt>
                                <dd class="font-black {{ $scholarship->funding_type === 'full' ? 'text-success-600' : 'text-warning-600' }}">
                                    {{ $scholarship->funding_type === 'full' ? ($isAr ? 'كاملة' : 'Full') : ($isAr ? 'جزئية' : 'Partial') }}
                                </dd>
                            </div>
                            @if($scholarship->is_verified)
                            <div class="flex items-center gap-2 rounded-xl bg-success-50 p-3 text-success-700">
                                <i data-lucide="shield-check" class="h-4 w-4 shrink-0" aria-hidden="true"></i>
                                <span class="text-xs font-bold">{{ \App\Helpers\TranslationHelper::translate('scholarship_detail.verified_scholarship') }}</span>
                            </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </aside>

        </div>
    </div>
</div>
@endsection
