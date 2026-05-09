@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-[#F8FAFC]" {{ app()->getLocale() == 'ar' ? 'dir="rtl"' : '' }}>

    {{-- ====== PREMIUM HERO SECTION ====== --}}
    <section class="relative bg-orange-600 py-16 lg:py-24 overflow-hidden">
        {{-- Abstract Background Elements --}}
        <div class="absolute inset-0 bg-gradient-to-br from-orange-600 to-amber-700"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-black/10 rounded-full blur-3xl"></div>
        
        <div class="max-w-6xl mx-auto px-6 relative z-10">
            
            {{-- Breadcrumb / Badges --}}
            <div class="flex flex-wrap items-center gap-3 mb-8">
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-full">
                    <img src="{{ $country->flag_url }}" class="w-5 h-3.5 object-cover rounded-sm shadow-sm" alt="Flag">
                    <span class="text-sm font-bold text-white uppercase tracking-tight">
                        {{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }}
                    </span>
                </div>
                <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-amber-400 text-amber-950 rounded-full text-xs font-black uppercase tracking-widest shadow-lg shadow-orange-950/20">
                    <i data-lucide="globe" class="w-3.5 h-3.5"></i>
                    {{ \App\Helpers\TranslationHelper::translate('countries.study_destination_hub') }}
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-12 items-center lg:items-start">
                
                {{-- Hero Text --}}
                <div class="flex-1 text-center lg:text-left min-w-0">
                    <h1 class="text-5xl lg:text-7xl font-black text-white tracking-tight leading-tight mb-6">
                        Study in <span class="text-amber-300">{{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }}</span>
                    </h1>
                    <p class="text-lg lg:text-xl text-orange-50 max-w-2xl leading-relaxed mb-10 mx-auto lg:mx-0">
                        {{ $country->hero_description ?? \App\Helpers\TranslationHelper::translate('countries.hero_subtitle') }}
                    </p>

                    {{-- Stats Grid --}}
                    <div class="flex flex-wrap justify-center lg:justify-start gap-4">
                        @foreach([
                            ['label' => \App\Helpers\TranslationHelper::translate('navbar.universities'), 'val' => $country->universities_count ?? 0, 'icon' => 'graduation-cap'],
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.avg_tuition'), 'val' => '€' . number_format($country->avg_tuition_fee ?? 0), 'icon' => 'banknote'],
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.average_living_cost'), 'val' => '€850/mo', 'icon' => 'home'],
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.popular_fields_title'), 'val' => 'IT & Eng', 'icon' => 'zap']
                        ] as $s)
                        <div class="flex flex-col px-6 py-4 bg-white/10 backdrop-blur-md border border-white/10 rounded-2xl hover:bg-white/20 transition-all group">
                            <div class="flex items-center gap-2 mb-1.5">
                                <i data-lucide="{{ $s['icon'] }}" class="w-4 h-4 text-amber-300"></i>
                                <span class="text-xs font-black uppercase tracking-widest text-orange-200 group-hover:text-white transition-colors">{{ $s['label'] }}</span>
                            </div>
                            <span class="text-lg font-black text-white tracking-tight">{{ $s['val'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="flex flex-col gap-3.5 w-full lg:w-64 shrink-0">
                    <a href="#universities" class="w-full py-4 bg-white text-orange-600 rounded-2xl font-black text-base text-center shadow-xl hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                        <i data-lucide="search" class="w-5 h-5"></i>
                        {{ \App\Helpers\TranslationHelper::translate('countries.explore_universities') }}
                    </a>
                    <a href="#scholarships" class="w-full py-4 bg-orange-700/30 backdrop-blur-md text-white rounded-2xl font-black text-base text-center border border-white/20 hover:bg-orange-700/50 hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                        <i data-lucide="award" class="w-5 h-5 text-amber-300"></i>
                        {{ \App\Helpers\TranslationHelper::translate('scholarships.view_scholarships') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ====== STICKY SUB-NAV ====== --}}
    <nav class="sticky top-0 z-40 bg-white/95 backdrop-blur-xl border-b border-slate-200 hidden md:block">
        <div class="max-w-6xl mx-auto px-6">
            <div class="flex items-center gap-2 overflow-x-auto py-1">
                @foreach([
                    ['id' => 'overview', 'label' => \App\Helpers\TranslationHelper::translate('countries.quick_overview')],
                    ['id' => 'universities', 'label' => \App\Helpers\TranslationHelper::translate('navbar.universities')],
                    ['id' => 'scholarships', 'label' => \App\Helpers\TranslationHelper::translate('navbar.scholarships')],
                    ['id' => 'guide', 'label' => \App\Helpers\TranslationHelper::translate('countries.requirements')],
                    ['id' => 'fields', 'label' => \App\Helpers\TranslationHelper::translate('countries.popular_fields_title')],
                ] as $tab)
                <a href="#{{ $tab['id'] }}" class="px-6 py-5 text-xs font-black uppercase tracking-widest text-slate-400 hover:text-orange-600 transition-all border-b-2 border-transparent hover:border-orange-600 whitespace-nowrap">
                    {{ $tab['label'] }}
                </a>
                @endforeach
            </div>
        </div>
    </nav>

    {{-- ====== MAIN CONTENT AREA ====== --}}
    <div class="max-w-6xl mx-auto px-6 py-12">
        <div class="grid lg:grid-cols-[1fr_320px] gap-12 items-start">
            
            {{-- LEFT COLUMN --}}
            <div class="space-y-12">
                
                {{-- Overview --}}
                <section id="overview" class="scroll-mt-28 bg-white rounded-[2rem] border border-slate-200 p-10 shadow-sm">
                    <h2 class="text-2xl font-black text-slate-900 mb-8 flex items-center gap-3">
                        <i data-lucide="info" class="w-6 h-6 text-orange-600"></i>
                        {{ \App\Helpers\TranslationHelper::translate('countries.why_study_here', ['country' => (app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en)]) }}
                    </h2>

                    <div class="prose prose-slate prose-base max-w-none text-slate-500 leading-relaxed mb-10 font-medium">
                        {!! (app()->getLocale() == 'ar' && $country->description_ar) ? $country->description_ar : ($country->description ?? \App\Helpers\TranslationHelper::translate('countries.welcome_description')) !!}
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        @foreach([
                            ['title' => 'Global Recognition', 'desc' => 'Degrees recognized worldwide for academic excellence and innovation.', 'icon' => 'globe'],
                            ['title' => 'Post-Study Visa', 'desc' => 'Graduates can stay and search for jobs with long-term visas.', 'icon' => 'briefcase'],
                            ['title' => 'Work Permits', 'desc' => 'International students can work part-time (20h/week) during studies.', 'icon' => 'user-check'],
                            ['title' => 'Quality of Life', 'desc' => 'Experience high safety, rich culture, and vibrant student life.', 'icon' => 'heart']
                        ] as $b)
                        <div class="flex gap-5 p-6 bg-slate-50 rounded-2xl border border-transparent hover:border-orange-200 hover:bg-white hover:shadow-xl transition-all group">
                            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-orange-600 shadow-sm border border-slate-100 group-hover:scale-110 transition-transform shrink-0">
                                <i data-lucide="{{ $b['icon'] }}" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="text-base font-black text-slate-900 mb-1">{{ $b['title'] }}</h4>
                                <p class="text-sm text-slate-500 leading-relaxed font-medium">{{ $b['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- Universities --}}
                <section id="universities" class="scroll-mt-28 bg-white rounded-[2rem] border border-slate-200 p-10 shadow-sm">
                    <div class="flex items-center justify-between mb-10">
                        <h2 class="text-2xl font-black text-slate-900 flex items-center gap-3">
                            <i data-lucide="graduation-cap" class="w-6 h-6 text-orange-600"></i>
                            {{ \App\Helpers\TranslationHelper::translate('countries.top_universities') }}
                        </h2>
                        <a href="/universities?country={{ $country->slug }}" class="text-sm font-black text-orange-600 uppercase tracking-widest hover:underline">
                            {{ \App\Helpers\TranslationHelper::translate('common.view_all') }} →
                        </a>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-5">
                        @forelse($country->universities->take(6) as $uni)
                        <a href="/universities/{{ $uni->slug }}" class="flex items-center gap-5 p-5 bg-slate-50 border border-slate-50 rounded-2xl hover:bg-white hover:border-orange-300 hover:shadow-2xl transition-all group">
                            <div class="w-16 h-16 bg-white border border-slate-200 rounded-xl flex items-center justify-center p-3 shrink-0 group-hover:shadow-md transition-all">
                                @if($uni->logo_url)
                                    <img src="{{ $uni->logo_url }}" class="max-w-full max-h-full object-contain" alt="Logo">
                                @else
                                    <i data-lucide="building" class="w-8 h-8 text-slate-300"></i>
                                @endif
                            </div>
                            <div class="min-w-0">
                                <h4 class="text-base font-black text-slate-900 truncate group-hover:text-orange-600 transition-colors">
                                    {{ app()->getLocale() == 'ar' && $uni->name_ar ? $uni->name_ar : $uni->name_en }}
                                </h4>
                                <div class="flex items-center gap-4 mt-1.5">
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-tight">QS #{{ $uni->qs_ranking ?: 'N/A' }}</span>
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-tight">{{ $uni->city }}</span>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="col-span-2 py-16 text-center text-slate-400 text-base font-medium">
                            {{ \App\Helpers\TranslationHelper::translate('universities.no_results') }}
                        </div>
                        @endforelse
                    </div>
                </section>

                {{-- Scholarships --}}
                <section id="scholarships" class="scroll-mt-28 bg-white rounded-[2rem] border border-slate-200 p-10 shadow-sm">
                    <div class="flex items-center justify-between mb-10">
                        <h2 class="text-2xl font-black text-slate-900 flex items-center gap-3">
                            <i data-lucide="award" class="w-6 h-6 text-orange-600"></i>
                            {{ \App\Helpers\TranslationHelper::translate('scholarships.featured_scholarships') }}
                        </h2>
                        <a href="/scholarships?country={{ $country->slug }}" class="text-sm font-black text-orange-600 uppercase tracking-widest hover:underline">
                            {{ \App\Helpers\TranslationHelper::translate('common.view_all') }} →
                        </a>
                    </div>

                    <div class="space-y-4">
                        @forelse($country->scholarships->take(5) as $schol)
                        <a href="/scholarships/{{ $schol->slug }}" class="flex items-center justify-between gap-5 p-6 bg-slate-50 border border-slate-50 rounded-2xl hover:bg-white hover:border-orange-300 hover:shadow-2xl transition-all group">
                            <div class="flex items-center gap-5 min-w-0">
                                <div class="w-11 h-11 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center shrink-0 group-hover:bg-orange-600 group-hover:text-white transition-all shadow-sm">
                                    <i data-lucide="award" class="w-5 h-5"></i>
                                </div>
                                <div class="min-w-0">
                                    <h4 class="text-lg font-black text-slate-900 truncate group-hover:text-orange-600 transition-colors">
                                        {{ app()->getLocale() == 'ar' && $schol->title_ar ? $schol->title_ar : $schol->title }}
                                    </h4>
                                    <p class="text-sm text-slate-500 font-medium truncate">{{ $schol->university->name_en ?? $schol->provider_name }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-5 shrink-0">
                                <span class="hidden sm:inline-block px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-widest {{ $schol->funding_type == 'full' ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-orange-50 text-orange-700 border border-orange-100' }}">
                                    {{ $schol->funding_type == 'full' ? 'Fully Funded' : 'Partial' }}
                                </span>
                                <span class="text-xs font-black text-slate-400 tracking-tight">{{ $schol->deadline ?? 'Rolling' }}</span>
                            </div>
                        </a>
                        @empty
                        <div class="py-16 text-center text-slate-400 text-base font-medium">
                            {{ \App\Helpers\TranslationHelper::translate('scholarships.no_results') }}
                        </div>
                        @endforelse
                    </div>
                </section>

                {{-- Essential Guide --}}
                <section id="guide" class="scroll-mt-28 bg-white rounded-[2rem] border border-slate-200 p-10 shadow-sm">
                    <h2 class="text-2xl font-black text-slate-900 mb-10 flex items-center gap-3">
                        <i data-lucide="book-open" class="w-6 h-6 text-orange-600"></i>
                        The Essential Guide
                    </h2>
                    <div class="grid sm:grid-cols-2 gap-5">
                        @foreach([
                            ['icon' => 'clipboard-check', 'title' => \App\Helpers\TranslationHelper::translate('countries.admission_requirements_title'), 'content' => $country->admission_requirements ?? \App\Helpers\TranslationHelper::translate('countries.academic_default')],
                            ['icon' => 'languages', 'title' => \App\Helpers\TranslationHelper::translate('countries.language_requirements_title'), 'content' => $country->language_requirements ?? \App\Helpers\TranslationHelper::translate('countries.language_default')],
                            ['icon' => 'passport', 'title' => \App\Helpers\TranslationHelper::translate('countries.visa_requirements_title'), 'content' => $country->visa_info ?? \App\Helpers\TranslationHelper::translate('countries.visa_default')],
                            ['icon' => 'wallet', 'title' => \App\Helpers\TranslationHelper::translate('countries.living_costs_title'), 'content' => \App\Helpers\TranslationHelper::translate('countries.per_month') . ': €800 - €1,200']
                        ] as $g)
                        <div class="p-6 bg-slate-50 border-l-4 border-orange-600 rounded-r-2xl">
                            <h4 class="text-sm font-black uppercase tracking-widest text-slate-900 mb-3 flex items-center gap-2.5">
                                <i data-lucide="{{ $g['icon'] }}" class="w-4 h-4 text-orange-600"></i>
                                {{ $g['title'] }}
                            </h4>
                            <p class="text-sm text-slate-500 leading-relaxed font-bold">{{ $g['content'] }}</p>
                        </div>
                        @endforeach
                    </div>
                </section>

                {{-- Popular Fields --}}
                <section id="fields" class="scroll-mt-28 bg-white rounded-[2rem] border border-slate-200 p-10 shadow-sm">
                    <h2 class="text-2xl font-black text-slate-900 mb-8 flex items-center gap-3">
                        <i data-lucide="zap" class="w-6 h-6 text-orange-600"></i>
                        {{ \App\Helpers\TranslationHelper::translate('countries.popular_fields_title') }}
                    </h2>
                    <div class="flex flex-wrap gap-3">
                        @foreach(['Engineering', 'Business', 'Computer Science', 'Medicine', 'Natural Sciences', 'Law', 'Arts & Design', 'International Relations'] as $f)
                        <span class="px-6 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-black text-slate-600 hover:bg-white hover:border-orange-400 hover:text-orange-600 hover:shadow-lg transition-all cursor-default">
                            {{ $f }}
                        </span>
                        @endforeach
                    </div>
                </section>
            </div>

            {{-- RIGHT SIDEBAR --}}
            <aside class="space-y-8 lg:sticky lg:top-28">
                
                {{-- Quick Info Card --}}
                <div class="bg-white rounded-[2rem] border border-slate-200 p-8 shadow-sm">
                    <h3 class="text-xs font-black uppercase tracking-widest text-slate-400 mb-8 flex items-center gap-2.5">
                        <i data-lucide="info" class="w-4 h-4 text-orange-600"></i>
                        {{ \App\Helpers\TranslationHelper::translate('countries.country_info') }}
                    </h3>

                    <div class="space-y-5 mb-10">
                        @foreach([
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.capital'), 'val' => $country->capital ?? 'N/A', 'icon' => 'building'],
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.currency'), 'val' => $country->currency ?? 'Euro (€)', 'icon' => 'coins'],
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.language'), 'val' => $country->language ?? 'N/A', 'icon' => 'languages'],
                            ['label' => \App\Helpers\TranslationHelper::translate('countries.population'), 'val' => $country->population ?? 'N/A', 'icon' => 'users']
                        ] as $info)
                        <div class="flex items-center justify-between py-3 border-b border-slate-50 last:border-0">
                            <span class="text-xs font-bold text-slate-400">{{ $info['label'] }}</span>
                            <span class="text-xs font-black text-slate-900">{{ $info['val'] }}</span>
                        </div>
                        @endforeach
                    </div>

                    <div class="space-y-3">
                        <a href="/universities?country={{ $country->slug }}" class="w-full py-4 bg-orange-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest text-center shadow-xl shadow-orange-600/20 hover:bg-orange-700 hover:-translate-y-1 transition-all flex items-center justify-center gap-2.5">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                            {{ \App\Helpers\TranslationHelper::translate('countries.browse_universities') }}
                        </a>
                        <button class="w-full py-4 bg-slate-50 text-slate-700 border border-slate-200 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-slate-100 transition-all flex items-center justify-center gap-2.5">
                            <i data-lucide="heart" class="w-4 h-4 text-rose-500"></i>
                            {{ \App\Helpers\TranslationHelper::translate('countries.save_country') }}
                        </button>
                    </div>
                </div>

                {{-- Why this country? --}}
                <div class="bg-slate-900 rounded-[2rem] p-8 text-white shadow-2xl relative overflow-hidden group">
                    <div class="absolute inset-0 bg-gradient-to-br from-orange-600/20 to-transparent"></div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-orange-400 mb-8 flex items-center gap-2.5 relative z-10">
                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                        {{ \App\Helpers\TranslationHelper::translate('countries.why_this_country', ['country' => '']) }}
                    </h3>
                    <ul class="space-y-4 relative z-10">
                        @foreach([
                            'Top-ranked public universities',
                            'Near-zero tuition fees',
                            'Strong post-grad job market',
                            'Safe, high quality of life'
                        ] as $p)
                        <li class="flex items-start gap-3.5">
                            <i data-lucide="check" class="w-4 h-4 text-orange-500 shrink-0 mt-1"></i>
                            <span class="text-sm font-bold text-slate-300 leading-relaxed group-hover:text-white transition-colors">{{ $p }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        </div>
    </div>

    {{-- MOBILE STICKY CTA --}}
    <div class="fixed bottom-0 left-0 w-full p-5 bg-white/95 backdrop-blur-2xl border-t border-slate-200 z-50 md:hidden">
        <div class="flex gap-4">
            <a href="/scholarships?country={{ $country->slug }}" class="flex-1 py-4.5 bg-orange-600 text-white rounded-2xl font-black text-sm text-center shadow-xl flex items-center justify-center gap-2.5">
                <i data-lucide="award" class="w-5 h-5"></i>
                {{ \App\Helpers\TranslationHelper::translate('scholarships.view_scholarships') }}
            </a>
            <button class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center text-slate-400 border border-slate-200">
                <i data-lucide="heart" class="w-7 h-7"></i>
            </button>
        </div>
    </div>

</div>

<script>
    // Smooth scrolling for navigation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // Update active nav item on scroll
    const sections = document.querySelectorAll('section');
    const navItems = document.querySelectorAll('nav a');
    window.addEventListener('scroll', () => {
        let current = '';
        sections.forEach(section => {
            if (pageYOffset >= section.offsetTop - 140) current = section.getAttribute('id');
        });
        navItems.forEach(item => {
            const active = item.getAttribute('href').slice(1) === current;
            item.classList.toggle('text-orange-600', active);
            item.classList.toggle('border-orange-600', active);
            item.classList.toggle('text-slate-400', !active);
            item.classList.toggle('border-transparent', !active);
        });
    });
</script>
@endsection
