@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-amber-50 pb-20">
    <!-- Hero Section -->
    <section class="relative pt-20 pb-32 lg:pt-28 lg:pb-40 overflow-hidden">
        <!-- Animated Background Blobs -->
        <div class="absolute top-10 left-10 w-96 h-96 bg-orange-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 animate-blob"></div>
        <div class="absolute top-10 right-10 w-96 h-96 bg-amber-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-20 left-1/3 w-96 h-96 bg-yellow-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-20 animate-blob animation-delay-4000"></div>
        
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="text-center max-w-4xl mx-auto">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-orange-100 to-amber-100 rounded-full text-orange-700 text-sm font-bold mb-8 shadow-lg">
                    <i data-lucide="sparkles" class="w-4 h-4"></i>
                    Academic Discovery
                </div>
                
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-bold bg-gradient-to-r from-orange-600 via-amber-600 to-yellow-600 bg-clip-text text-transparent mb-8 leading-tight">
                    Find the Perfect<br/>Study Program
                </h1>
                <p class="text-xl md:text-2xl text-gray-600 mb-12 max-w-2xl mx-auto leading-relaxed">
                    Browse through 50,000+ English-taught programs. Filter by degree, duration, and tuition to find your ideal match.
                </p>
                
                <!-- Stats -->
                <div class="flex flex-wrap justify-center gap-8">
                    <div class="px-8 py-4 bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100">
                        <div class="text-3xl font-black text-orange-600">50K+</div>
                        <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Programs</div>
                    </div>
                    <div class="px-8 py-4 bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100">
                        <div class="text-3xl font-black text-amber-600">44</div>
                        <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Countries</div>
                    </div>
                    <div class="px-8 py-4 bg-white/80 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-100">
                        <div class="text-3xl font-black text-yellow-600">100%</div>
                        <div class="text-xs font-bold text-gray-500 uppercase tracking-wider">Official Data</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Box -->
    <div class="max-w-4xl mx-auto px-6 -mt-20 relative z-20">
        <div class="absolute inset-0 bg-gradient-to-r from-orange-500 to-amber-500 rounded-3xl blur-xl opacity-20"></div>
        <div class="relative bg-white/90 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-gray-100">
            <form action="/search" method="GET" class="space-y-5">
                <div class="relative group">
                    <i data-lucide="search" class="absolute left-5 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 group-focus-within:text-orange-600 transition-colors"></i>
                    <input 
                        name="q"
                        type="text" 
                        placeholder="Subject or university..." 
                        class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base font-semibold focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all"
                    />
                </div>
                
                <div class="grid md:grid-cols-2 gap-4">
                    <div class="relative group">
                        <i data-lucide="graduation-cap" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 group-focus-within:text-orange-600 transition-colors pointer-events-none z-10"></i>
                        <select class="w-full pl-10 pr-6 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-sm font-semibold focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all appearance-none cursor-pointer">
                            <option value="">Degree Level</option>
                            <option>Bachelor</option>
                            <option>Master</option>
                            <option>PhD</option>
                        </select>
                    </div>
                    <div class="relative group">
                        <i data-lucide="clock" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 group-focus-within:text-orange-600 transition-colors pointer-events-none z-10"></i>
                        <select class="w-full pl-10 pr-6 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-sm font-semibold focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all appearance-none cursor-pointer">
                            <option value="">Duration</option>
                            <option>1-2 Years</option>
                            <option>3-4 Years</option>
                        </select>
                    </div>
                </div>
                
                <button 
                    type="submit"
                    class="w-full py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-bold text-lg hover:shadow-xl transition-all flex items-center justify-center gap-3 group"
                >
                    Find Programs
                    <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Categories Grid -->
    <section class="py-20 max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <div class="inline-block px-4 py-1.5 bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider rounded-full mb-6">
                Explore Fields
            </div>
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Browse by Discipline</h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">Discover top-ranked programs across the most popular fields of study in Europe.</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($categories as $cat)
            <a href="/universities" 
               class="group bg-white p-6 rounded-3xl border border-gray-100 hover:border-orange-200 shadow-lg hover:shadow-2xl transition-all duration-500 flex flex-col items-center text-center relative overflow-hidden hover:-translate-y-2">
                <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-amber-500 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500 shadow-lg">
                    <i data-lucide="{{ $cat['icon'] }}" class="w-10 h-10 text-white"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-orange-600 transition-colors leading-tight">{{ $cat['name'] }}</h3>
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">{{ $cat['count'] }} programs</p>
            </a>
            @endforeach
        </div>
    </section>
    <!-- Featured Programs -->
    <section class="py-20 bg-white relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8">
                <div class="max-w-xl text-center md:text-left">
                    <div class="inline-block px-4 py-1.5 bg-amber-100 text-amber-700 text-xs font-bold uppercase tracking-wider rounded-full mb-6">
                        Hand-Picked
                    </div>
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">Featured Programs</h2>
                    <p class="text-xl text-gray-600">Premium programs with high employability and world-class faculty selected by our experts.</p>
                </div>
                <a href="/universities" class="px-8 py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-bold text-sm hover:shadow-xl transition-all shadow-lg">
                    Browse All 50,000+
                </a>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                @foreach($featuredPrograms as $p)
                <div class="group bg-gray-50 p-6 rounded-3xl border border-gray-100 hover:border-orange-200 hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                    <div class="flex items-start gap-5">
                        <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-amber-500 rounded-2xl flex items-center justify-center text-white shadow-lg flex-shrink-0">
                            <i data-lucide="graduation-cap" class="w-8 h-8"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <div class="px-3 py-1 bg-orange-100 text-orange-700 text-xs font-bold uppercase tracking-wider rounded-lg">
                                    Top Rated
                                </div>
                                <div class="flex items-center gap-1 text-amber-500 font-bold text-xs">
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                    {{ $p['rating'] }}
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-orange-600 transition-colors leading-tight">{{ $p['title'] }}</h3>
                            <div class="flex items-center gap-4 text-sm text-gray-600 mb-4">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="globe" class="w-4 h-4 text-orange-500"></i>
                                    {{ $p['university'] }}
                                </div>
                                <div class="w-1 h-1 bg-gray-300 rounded-full"></div>
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="map-pin" class="w-4 h-4 text-orange-500"></i>
                                    {{ $p['country'] }}
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="px-4 py-2 bg-white rounded-xl border border-gray-200 text-center min-w-[100px]">
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Duration</div>
                                    <div class="text-sm font-bold text-gray-900">{{ $p['duration'] }}</div>
                                </div>
                                <div class="px-4 py-2 bg-white rounded-xl border border-gray-200 text-center min-w-[100px]">
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-1">Level</div>
                                    <div class="text-sm font-bold text-gray-900">{{ $p['level'] }}</div>
                                </div>
                                <div class="px-4 py-2 bg-orange-100 rounded-xl border border-orange-200 text-center min-w-[100px]">
                                    <div class="text-[10px] font-bold uppercase tracking-wider text-orange-600 mb-1">Tuition</div>
                                    <div class="text-sm font-bold text-gray-900">{{ $p['fee'] }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
</div>

<style>
@keyframes blob {
    0%, 100% { transform: translate(0, 0) scale(1); }
    33% { transform: translate(30px, -50px) scale(1.1); }
    66% { transform: translate(-20px, 20px) scale(0.9); }
}
.animate-blob {
    animation: blob 7s infinite;
}
.animation-delay-2000 {
    animation-delay: 2s;
}
.animation-delay-4000 {
    animation-delay: 4s;
}
</style>
@endsection
