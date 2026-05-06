@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-white selection:bg-primary/10 selection:text-primary pb-32">
    <!-- Premium Dark Hero -->
    <section class="relative pt-32 pb-64 overflow-hidden bg-slate-950">
        <!-- Sophisticated Background -->
        <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1523050335392-93851179ae22?auto=format&fit=crop&q=80&w=2000')] bg-cover bg-center opacity-10 grayscale"></div>
        <div class="absolute inset-0 bg-gradient-to-b from-slate-950 via-slate-950/90 to-slate-950"></div>
        
        <!-- Animated Mesh Gradient -->
        <div class="absolute top-0 right-0 w-full h-full overflow-hidden pointer-events-none">
            <div class="absolute -top-1/4 -right-1/4 w-[800px] h-[800px] bg-primary/20 rounded-full blur-[160px] animate-pulse"></div>
            <div class="absolute -bottom-1/4 -left-1/4 w-[600px] h-[600px] bg-secondary/10 rounded-full blur-[120px] animate-pulse" style="animation-delay: 2s"></div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="inline-flex items-center gap-3 px-5 py-2.5 rounded-full bg-white/5 border border-white/10 text-primary-200 text-[10px] font-black uppercase tracking-[0.3em] mb-12 animate-fade-in backdrop-blur-md">
                <i data-lucide="sparkles" class="w-4 h-4"></i>
                Established 2024
            </div>
            <h1 class="text-6xl md:text-9xl font-black text-white mb-12 tracking-tight leading-[0.95]">
                Democratizing <br />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary via-blue-400 to-secondary animate-gradient-x">Global Education.</span>
            </h1>
            <p class="text-xl md:text-2xl text-slate-400 max-w-3xl mx-auto leading-relaxed font-medium">
                Building the most transparent, data-driven ecosystem for students to discover and secure their future in European higher education.
            </p>
        </div>
    </section>

    <!-- Elevated Stats Bar -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-32 relative z-20">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($stats as $s)
            <div class="group bg-white p-10 rounded-[48px] shadow-premium border border-slate-100 text-center transform hover:-translate-y-3 transition-all duration-700">
                <div class="w-16 h-16 rounded-[24px] flex items-center justify-center mx-auto mb-8 transition-all group-hover:scale-110 group-hover:rotate-6 {{ $s['color'] }}">
                    <i data-lucide="{{ $s['icon'] }}" class="w-8 h-8"></i>
                </div>
                <div class="text-5xl font-black text-slate-900 mb-3 tracking-tight group-hover:text-primary transition-colors">{{ $s['val'] }}</div>
                <div class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">{{ $s['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Vision & Mission - Corporate Style -->
    <section class="py-48">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-32 items-center">
                <div class="relative order-2 lg:order-1">
                    <div class="absolute -top-20 -left-20 w-80 h-80 bg-primary/5 rounded-full blur-[100px] -z-10"></div>
                    <div class="inline-flex items-center gap-3 text-primary font-black uppercase tracking-[0.2em] text-[10px] mb-10">
                        <i data-lucide="target" class="w-4 h-4"></i>
                        Our Core Purpose
                    </div>
                    <h2 class="text-5xl md:text-6xl font-black text-slate-900 mb-10 tracking-tight leading-tight">One Platform. <br />Infinite Opportunities.</h2>
                    <p class="text-xl text-slate-500 font-medium leading-relaxed mb-12">
                        We founded EduEurope with a singular mission: to eliminate the information asymmetry in global education. We believe that financial status or geography should never be a barrier to a student's potential.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                        @foreach([
                            ['title' => 'Verified Data', 'desc' => 'Direct university partnerships', 'icon' => 'building-2'],
                            ['title' => 'AI Verification', 'desc' => 'Real-time deadline tracking', 'icon' => 'zap'],
                            ['title' => 'Global Reach', 'desc' => 'Covering 44 European nations', 'icon' => 'flag'],
                            ['title' => 'Student Advocacy', 'desc' => 'Built for and by students', 'icon' => 'heart']
                        ] as $item)
                        <div class="flex gap-4">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-primary flex-shrink-0">
                                <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <div class="text-sm font-black text-slate-900">{{ $item['title'] }}</div>
                                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ $item['desc'] }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="relative order-1 lg:order-2">
                    <div class="aspect-square relative">
                        <img src="https://images.unsplash.com/photo-1522071823991-b9671f9d7f1f?auto=format&fit=crop&q=80&w=1200" class="rounded-[64px] shadow-premium h-full w-full object-cover relative z-10" />
                        <div class="absolute -bottom-12 -right-12 w-64 h-64 bg-secondary/10 rounded-[48px] -z-0 transform rotate-12"></div>
                        <div class="absolute -top-12 -left-12 w-48 h-48 bg-primary/10 rounded-full blur-3xl -z-0"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Grid - Stripe Style -->
    <section class="py-48 bg-slate-50/50 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-slate-200 to-transparent"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-32">
                <div class="text-primary font-black uppercase tracking-[0.3em] text-[10px] mb-8">Foundation</div>
                <h2 class="text-5xl md:text-6xl font-black text-slate-900 mb-10 tracking-tight">The Ecosystem Core</h2>
                <p class="text-xl text-slate-500 font-medium leading-relaxed">Everything we build is centered around three fundamental pillars that define our commitment to students worldwide.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-12">
                @foreach($values as $v)
                <div class="group p-12 bg-white rounded-[64px] border border-slate-100 shadow-sm hover:shadow-premium-hover hover:-translate-y-4 transition-all duration-700 relative overflow-hidden">
                    <div class="absolute -top-12 -right-12 w-48 h-48 rounded-full blur-[60px] opacity-0 group-hover:opacity-40 transition-opacity duration-700 {{ $v['decoration'] }}"></div>
                    
                    <div class="w-20 h-20 rounded-[28px] flex items-center justify-center mb-12 group-hover:scale-110 group-hover:rotate-6 transition-all duration-700 shadow-lg {{ $v['color'] }}">
                        <i data-lucide="{{ $v['icon'] }}" class="w-10 h-10"></i>
                    </div>
                    <h3 class="text-3xl font-black text-slate-900 mb-6">{{ $v['title'] }}</h3>
                    <p class="text-lg text-slate-500 font-medium leading-relaxed">{{ $v['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Leadership Section -->
    <section class="py-48">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-24 gap-8">
                <div class="max-w-2xl text-center md:text-left">
                    <div class="text-primary font-black uppercase tracking-[0.2em] text-[10px] mb-6">Leadership</div>
                    <h2 class="text-5xl font-black text-slate-900 mb-8 tracking-tight">Meet the Architects</h2>
                    <p class="text-xl text-slate-500 font-medium">A diverse team of educators, engineers, and designers working to redefine academic mobility.</p>
                </div>
                <button class="group flex items-center gap-3 text-sm font-black text-slate-900 hover:text-primary transition-colors">
                    Join our mission
                    <div class="w-12 h-12 rounded-full border border-slate-200 flex items-center justify-center group-hover:border-primary group-hover:bg-primary/5 transition-all">
                        <i data-lucide="arrow-right" class="w-5 h-5"></i>
                    </div>
                </button>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12">
                @foreach($team as $member)
                <div class="group">
                    <div class="aspect-[4/5] rounded-[48px] overflow-hidden mb-8 shadow-premium border border-slate-100 relative">
                        <img src="{{ $member['image'] }}" class="w-full h-full object-cover grayscale group-hover:grayscale-0 group-hover:scale-110 transition-all duration-700" />
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    </div>
                    <h4 class="text-xl font-black text-slate-900 mb-1">{{ $member['name'] }}</h4>
                    <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">{{ $member['role'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Premium CTA -->
    <section class="py-48 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-slate-950 rounded-[80px] p-16 md:p-32 relative overflow-hidden">
                <!-- Background Effects -->
                <div class="absolute inset-0 bg-gradient-to-br from-primary/20 via-transparent to-secondary/20"></div>
                <div class="absolute top-0 right-0 w-1/2 h-full bg-white/5 blur-[120px] -z-0"></div>
                <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-primary/10 rounded-full blur-[100px] -z-0"></div>
                
                <div class="relative z-10 text-center">
                    <h2 class="text-5xl md:text-8xl font-black text-white mb-10 tracking-tight leading-tight">
                        Ready to Join the <br />
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-blue-400">Education Revolution?</span>
                    </h2>
                    <p class="text-slate-400 text-xl md:text-2xl mb-16 max-w-2xl mx-auto font-medium opacity-80 leading-relaxed">
                        Start your application journey today with verified data and personalized support from the ecosystem.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-8 justify-center">
                        <a href="/register" class="px-12 py-6 bg-white text-slate-950 rounded-[28px] font-black text-lg shadow-2xl hover:scale-105 active:scale-95 transition-all">
                            Create Free Account
                        </a>
                        <button class="px-12 py-6 bg-white/5 border border-white/10 text-white rounded-[28px] font-black text-lg backdrop-blur-2xl hover:bg-white/10 hover:border-white/20 transition-all">
                            Contact Admissions
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
