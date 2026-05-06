@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 pb-32">
    <!-- Header Section -->
    <section class="bg-white border-b border-slate-200 pt-16 pb-24 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-primary/5 blur-[120px] -z-0"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="max-w-3xl">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-primary/5 border border-primary/10 text-primary text-xs font-bold uppercase tracking-widest mb-8">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    Ecosystem Intelligence
                </div>
                <h1 class="text-5xl md:text-6xl font-black text-slate-900 mb-8 tracking-tight">
                    Ecosystem <br />
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-indigo-600">Search Results.</span>
                </h1>
                <p class="text-xl text-slate-500 font-medium leading-relaxed max-w-2xl">
                    Displaying all verified matches for <span class="text-slate-900 font-black">"{{ $q }}"</span> across countries, universities, and scholarships.
                </p>
            </div>
        </div>
    </section>

    <!-- Refined Search Bar Hub -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20">
        <div class="bg-white p-4 rounded-[32px] shadow-2xl shadow-primary/5 border border-slate-100 ring-1 ring-slate-200/50">
            <div class="relative group">
                <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400 group-focus-within:text-primary transition-colors"></i>
                <form action="/search" method="GET">
                    <input 
                        type="text" 
                        name="q"
                        value="{{ $q }}"
                        placeholder="Search for something else..." 
                        class="w-full pl-14 pr-6 py-5 bg-slate-50 border border-slate-100 rounded-2xl text-sm font-bold focus:ring-4 focus:ring-primary/5 focus:border-primary focus:bg-white outline-none transition-all"
                    />
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        @if($results->count() > 0)
            <div class="space-y-6">
                <div class="flex items-center justify-between mb-8 px-4">
                    <div class="text-sm font-black uppercase tracking-widest text-slate-400">
                        <span class="text-slate-900">{{ $results->count() }}</span> Verified Matches Found
                    </div>
                </div>

                @foreach($results as $item)
                @php
                    $link = match($item->type) {
                        'university' => "/universities/{$item->slug}",
                        'country' => "/countries/{$item->slug}",
                        'scholarship' => "/scholarships/{$item->slug}",
                        default => '#'
                    };
                    $icon = match($item->type) {
                        'university' => 'graduation-cap',
                        'country' => 'globe',
                        'scholarship' => 'award',
                        default => 'book-open'
                    };
                    $label = match($item->type) {
                        'university' => 'Institution',
                        'country' => 'Destination',
                        'scholarship' => 'Funding',
                        default => 'Academic'
                    };
                @endphp
                <a href="{{ $link }}" class="group bg-white p-8 rounded-[40px] border border-slate-100 hover:border-primary/20 hover:shadow-2xl hover:shadow-primary/5 transition-all duration-500 flex items-center justify-between gap-8">
                    <div class="flex items-center gap-8">
                        <div class="w-16 h-16 rounded-[22px] bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-primary/5 group-hover:text-primary transition-all duration-500 group-hover:scale-110 group-hover:rotate-6">
                            <i data-lucide="{{ $icon }}" class="w-8 h-8"></i>
                        </div>
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 bg-slate-50 rounded-lg text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3 group-hover:bg-primary/5 group-hover:text-primary transition-colors">
                                {{ $label }}
                            </div>
                            <h3 class="text-2xl font-black text-slate-900 group-hover:text-primary transition-colors leading-tight">{{ $item->name_en ?: $item->title }}</h3>
                            @if($item->city || ($item->country && $item->type !== 'country'))
                            <p class="text-sm font-bold text-slate-400 mt-2 flex items-center gap-2">
                                <i data-lucide="map-pin" class="w-4 h-4 text-primary"></i>
                                {{ $item->city ? $item->city . ', ' : '' }}{{ $item->country->name_en ?? ($item->country_name ?? '') }}
                            </p>
                            @endif
                        </div>
                    </div>
                    <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-400 group-hover:bg-primary group-hover:text-white transition-all duration-500 group-hover:scale-110">
                        <i data-lucide="arrow-right" class="w-6 h-6"></i>
                    </div>
                </a>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="py-32 text-center bg-white rounded-[64px] border border-slate-200 border-dashed">
                <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-8 text-slate-300">
                    <i data-lucide="search" class="w-12 h-12"></i>
                </div>
                <h3 class="text-3xl font-black text-slate-900 mb-4">No verified matches</h3>
                <p class="text-lg text-slate-500 max-w-md mx-auto mb-10 font-medium">We couldn't find any results for "{{ $q }}". Try adjusting your keywords or browsing categories.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/universities" class="px-10 py-4 bg-primary text-white rounded-[22px] font-bold shadow-xl shadow-primary/20 hover:scale-105 transition-all">
                        Browse Universities
                    </a>
                    <a href="/scholarships" class="px-10 py-4 bg-white border border-slate-200 text-slate-900 rounded-[22px] font-bold hover:bg-slate-50 transition-all">
                        Explore Scholarships
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
