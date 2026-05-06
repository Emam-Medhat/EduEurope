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
                <i data-lucide="globe" class="w-4 h-4"></i>
                {{ \App\Helpers\TranslationHelper::translate('countries.subtitle') }}
            </div>
            <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold bg-gradient-to-r from-orange-600 via-amber-600 to-yellow-600 bg-clip-text text-transparent mb-6 leading-tight">
                {{ \App\Helpers\TranslationHelper::translate('countries.title') }}
            </h1>
            <p class="text-lg md:text-xl text-slate-600 max-w-2xl mx-auto leading-relaxed">
                {{ \App\Helpers\TranslationHelper::translate('countries.description') }}
            </p>
        </div>
    </section>

    <!-- ====== MAIN CONTENT ====== -->
    <div class="px-2.5 pb-24 -mt-8 relative z-20" style="margin:20px">
        <!-- Search Bar -->
        <div class="max-w-2xl mx-auto mb-12">
            <div class="relative group">
                <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 group-focus-within:text-orange-600 transition-colors"></i>
                <input 
                    type="text" 
                    id="countrySearch"
                    placeholder="{{ \App\Helpers\TranslationHelper::translate('countries.search_placeholder') }}" 
                    class="w-full pl-14 pr-6 py-5 bg-white border-2 border-slate-200 rounded-[32px] text-lg font-medium focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all shadow-lg"
                />
            </div>
        </div>

        <!-- Countries Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6" id="countriesGrid">
            @foreach($countries as $country)
            <a href="/countries/{{ $country->slug }}" class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 hover:scale-105">
                <!-- Country Flag -->
                <div class="h-32 overflow-hidden relative">
                    <img src="{{ $country->flag_url }}" 
                         alt="{{ $country->name_en }} flag" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700" />
                    <!-- Overlay Gradient -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                </div>
                
                <!-- Country Info -->
                <div class="p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700">
                            {{ $country->region ?: \App\Helpers\TranslationHelper::translate('common.international') }}
                        </span>
                        <i data-lucide="arrow-up-right" class="w-4 h-4 text-slate-400 group-hover:text-orange-600 transition-colors"></i>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 mb-3 group-hover:text-orange-600 transition-colors leading-tight">
                        {{ app()->getLocale() == 'ar' && $country->name_ar ? $country->name_ar : $country->name_en }}
                    </h3>
                    
                    <!-- Stats -->
                    <div class="flex items-center justify-between bg-gradient-to-r from-orange-50 to-amber-50 rounded-xl px-3 py-2">
                        <div class="flex items-center gap-3">
                            <div class="flex items-center text-sm font-medium text-orange-700">
                                <i data-lucide="graduation-cap" class="w-4 h-4 mr-1"></i>
                                {{ \App\Helpers\TranslationHelper::translate('navbar.universities') }}
                            </div>
                            <span class="text-sm font-bold text-orange-900">{{ $country->universities_count ?? 0 }}</span>
                        </div>
                        <div class="w-px h-4 bg-orange-200"></div>
                        <div class="flex items-center gap-1">
                            <div class="flex items-center text-sm font-medium text-amber-700">
                                <i data-lucide="award" class="w-4 h-4 mr-1"></i>
                                {{ \App\Helpers\TranslationHelper::translate('navbar.scholarships') }}
                            </div>
                            <span class="text-sm font-bold text-amber-900">{{ $country->scholarships_count ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        <!-- Empty State -->
        <div id="emptyState" class="hidden py-32 text-center bg-white rounded-[64px] border border-slate-200 border-dashed">
            <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-300">
                <i data-lucide="globe" class="w-12 h-12"></i>
            </div>
            <h3 class="text-3xl font-black text-slate-900 mb-4">{{ \App\Helpers\TranslationHelper::translate('countries.no_results') }}</h3>
            <p class="text-lg text-slate-500 max-w-md mx-auto mb-10 font-medium">{{ \App\Helpers\TranslationHelper::translate('countries.no_results_description') }}</p>
            <button onclick="document.getElementById('countrySearch').value = ''; document.getElementById('countrySearch').dispatchEvent(new Event('input'));" class="px-10 py-4 bg-primary text-white rounded-[22px] font-bold shadow-xl shadow-primary/20 hover:scale-105 transition-all">
                {{ \App\Helpers\TranslationHelper::translate('countries.clear_search') }}
            </button>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('countrySearch')?.addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('#countriesGrid a');
    const emptyState = document.getElementById('emptyState');
    let visibleCount = 0;
    
    cards.forEach(card => {
        const countryName = card.querySelector('h3')?.textContent.toLowerCase() || '';
        if (countryName.includes(searchTerm)) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show/hide empty state
    if (emptyState) {
        emptyState.classList.toggle('hidden', visibleCount > 0);
    }
});

// Initialize Lucide icons
document.addEventListener('DOMContentLoaded', function() {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }
});
</script>
@endsection
