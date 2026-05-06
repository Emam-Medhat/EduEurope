@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-amber-50 selection:bg-orange-500/10 selection:text-orange-600 pb-32" 
     x-data="compareApp()" 
     x-init="init()">
    <!-- Premium Header -->
    <section class="bg-white border-b border-slate-100 pt-24 pb-32 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-1/3 h-full bg-orange-500/5 blur-[120px] -z-0"></div>
        <div class="absolute -top-24 -left-24 w-64 h-64 bg-amber-500/5 rounded-full blur-[100px] -z-0"></div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="flex flex-col lg:flex-row justify-between items-end gap-12">
                <div class="max-w-3xl">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-orange-100 border border-orange-200 text-orange-700 text-[10px] font-black uppercase tracking-[0.2em] mb-10 animate-fade-in">
                        <i data-lucide="scale" class="w-3.5 h-3.5"></i>
                        Decision Intelligence
                    </div>
                    <h1 class="text-6xl md:text-7xl font-black text-slate-900 mb-8 tracking-tight leading-[1.1]">
                        Compare Your <br />
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 via-amber-600 to-yellow-600 animate-gradient-x">Top Choices.</span>
                    </h1>
                    <p class="text-xl text-slate-500 font-medium leading-relaxed max-w-2xl">
                        Side-by-side analytics for Europe's leading universities. We help you synthesize complex data into clear, actionable insights.
                    </p>
                </div>
                
                <template x-if="universities.length > 0">
                    <div class="flex items-center gap-4 w-full lg:w-auto">
                        <button 
                            @click="clearCompare()"
                            class="flex-1 lg:flex-none px-10 py-5 text-sm font-black text-rose-500 hover:bg-rose-50 rounded-[22px] transition-all flex items-center justify-center gap-2"
                        >
                            <i data-lucide="x" class="w-4 h-4"></i>
                            Clear Selection
                        </button>
                        <a href="/universities" class="flex-1 lg:flex-none px-10 py-5 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-[22px] font-black shadow-2xl shadow-orange-500/20 hover:scale-[1.02] active:scale-[0.98] transition-all flex items-center justify-center gap-3">
                            Add More
                            <i data-lucide="zap" class="w-4 h-4"></i>
                        </a>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- Comparison Hub -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16">
        <div x-show="loading" class="py-32 text-center">
            <div class="animate-spin inline-block w-12 h-12 border-4 border-orange-600 border-t-transparent rounded-full mb-4"></div>
            <p class="text-slate-400 font-black uppercase tracking-widest text-xs">Loading comparison data...</p>
        </div>

        <div x-show="!loading && universities.length > 0" class="relative">
            <div class="bg-white rounded-[48px] shadow-premium border border-slate-100 overflow-hidden">
                <div class="overflow-x-auto scrollbar-hide">
                    <table class="w-full border-collapse table-fixed min-w-[1000px]">
                        <thead>
                            <tr class="bg-white">
                                <th class="sticky left-0 z-20 w-80 p-12 bg-white border-r border-slate-100 text-left align-top">
                                    <div class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400 mb-4">Comparison Matrix</div>
                                    <div class="text-3xl font-black text-slate-900" x-text="universities.length + ' Selected'"></div>
                                    <p class="text-xs font-medium text-slate-400 mt-4 leading-relaxed">Scroll horizontally to view all institutions side-by-side.</p>
                                </th>
                                <template x-for="uni in universities" :key="uni.id">
                                    <th class="p-12 border-r border-slate-100 last:border-r-0 min-w-[320px] relative group bg-white">
                                        <button 
                                            @click="removeFromCompare(uni.id)"
                                            class="absolute top-8 right-8 p-2.5 bg-slate-50 text-slate-400 rounded-xl hover:bg-rose-50 hover:text-rose-500 transition-all opacity-0 group-hover:opacity-100 shadow-sm"
                                        >
                                            <i data-lucide="x" class="w-4 h-4"></i>
                                        </button>

                                        <div class="flex flex-col items-center text-center">
                                            <div class="w-28 h-28 bg-slate-50 rounded-[32px] p-6 flex items-center justify-center mb-8 border border-slate-100 shadow-sm group-hover:scale-110 group-hover:bg-white group-hover:shadow-lg transition-all duration-500">
                                                <img 
                                                    x-show="uni.logo_url"
                                                    :src="uni.logo_url" 
                                                    :alt="uni.name_en"
                                                    class="max-w-full max-h-full object-contain"
                                                />
                                                <i x-show="!uni.logo_url" data-lucide="graduation-cap" class="w-12 h-12 text-slate-200"></i>
                                            </div>
                                            
                                            <h3 class="text-xl font-black text-slate-900 mb-4 line-clamp-2 leading-tight h-14 group-hover:text-orange-600 transition-colors" x-text="uni.name_en"></h3>
                                            <div class="flex items-center gap-2 px-4 py-2 bg-orange-50 rounded-xl border border-orange-100 text-[10px] font-black text-orange-600 uppercase tracking-widest">
                                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-orange-600"></i>
                                                <span x-text="uni.city"></span>
                                            </div>
                                        </div>
                                    </th>
                                </template>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($comparisonAttributes as $attr)
                            <tr class="group/row">
                                <td class="sticky left-0 z-10 p-10 bg-white border-r border-slate-100 group-hover/row:bg-slate-50 transition-colors">
                                    <div class="flex items-center gap-5">
                                        <div class="w-12 h-12 rounded-[18px] bg-orange-50 border border-orange-100 flex items-center justify-center text-orange-400 group-hover/row:bg-white group-hover/row:text-orange-600 group-hover/row:scale-110 transition-all">
                                            <i data-lucide="{{ $attr['icon'] }}" class="w-6 h-6"></i>
                                        </div>
                                        <div>
                                            <div class="text-xs font-black uppercase tracking-[0.15em] text-slate-900 mb-1">{{ $attr['name'] }}</div>
                                            <div class="text-[10px] font-medium text-slate-400 group-hover/row:text-slate-500 transition-colors">{{ $attr['description'] }}</div>
                                        </div>
                                    </div>
                                </td>
                                <template x-for="uni in universities" :key="uni.id">
                                    <td class="p-10 border-r border-slate-100 last:border-r-0 text-center group-hover/row:bg-slate-50/50 transition-colors">
                                        <div class="text-lg font-black transition-all group-hover/row:scale-105 text-slate-900" 
                                             x-text="formatValue(uni, '{{ $attr['key'] }}')">
                                        </div>
                                    </td>
                                </template>
                            </tr>
                            @endforeach
                            
                            <!-- Action Row -->
                            <tr class="border-t border-slate-100">
                                <td class="sticky left-0 z-10 p-12 bg-slate-50/50 border-r border-slate-100">
                                    <div class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4">Final Actions</div>
                                    <div class="text-sm font-bold text-slate-900 leading-relaxed">Ready to take the next step?</div>
                                </td>
                                <template x-for="uni in universities" :key="uni.id">
                                    <td class="p-12 border-r border-slate-100 last:border-r-0 bg-slate-50/30">
                                        <a :href="'/universities/' + uni.slug" class="w-full py-5 px-8 bg-gradient-to-r from-slate-800 to-slate-900 text-white rounded-[24px] text-sm font-black flex items-center justify-center gap-3 hover:from-orange-600 hover:to-amber-600 hover:shadow-2xl hover:shadow-orange-500/20 hover:-translate-y-1 transition-all">
                                            Explore Profile
                                            <i data-lucide="arrow-right" class="w-5 h-5"></i>
                                        </a>
                                    </td>
                                </template>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <div x-show="!loading && universities.length === 0" class="py-40 text-center bg-white rounded-[64px] border-2 border-slate-200 border-dashed relative overflow-hidden group">
            <div class="absolute inset-0 bg-gradient-to-b from-slate-50/50 to-transparent -z-0 opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>
            <div class="relative z-10">
                <div class="w-28 h-28 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-10 text-slate-300 ring-8 ring-white shadow-sm group-hover:scale-110 group-hover:rotate-12 transition-all duration-700">
                    <i data-lucide="scale" class="w-12 h-12"></i>
                </div>
                <h3 class="text-4xl font-black text-slate-900 mb-6 tracking-tight">Your comparison is empty</h3>
                <p class="text-xl text-slate-500 max-w-lg mx-auto mb-16 font-medium leading-relaxed">Browse our verified database of European universities and add your favorites to see side-by-side analytics.</p>
                <a href="/universities" class="px-12 py-6 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-[26px] font-black shadow-2xl shadow-orange-500/20 hover:scale-105 transition-all inline-flex items-center gap-4 group/btn">
                    Explore Universities
                    <i data-lucide="arrow-right" class="w-6 h-6 group-hover/btn:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
    function compareApp() {
        return {
            universities: [],
            loading: true,
            init() {
                const urlParams = new URLSearchParams(window.location.search);
                const addId = urlParams.get('add');
                let ids = JSON.parse(localStorage.getItem('compare_ids') || '[]');
                
                if (addId && !ids.includes(addId)) {
                    ids.push(addId);
                    localStorage.setItem('compare_ids', JSON.stringify(ids));
                    // Remove 'add' from URL without refreshing
                    window.history.replaceState({}, document.title, window.location.pathname);
                }

                if (ids.length > 0) {
                    this.fetchData(ids);
                } else {
                    this.loading = false;
                }
            },
            fetchData(ids) {
                fetch(`/compare/data?ids=${ids.join(',')}`)
                    .then(res => res.json())
                    .then(data => {
                        this.universities = data;
                        this.loading = false;
                        this.$nextTick(() => lucide.createIcons());
                    });
            },
            removeFromCompare(id) {
                this.universities = this.universities.filter(u => u.id !== id);
                let ids = this.universities.map(u => u.id);
                localStorage.setItem('compare_ids', JSON.stringify(ids));
            },
            clearCompare() {
                this.universities = [];
                localStorage.setItem('compare_ids', '[]');
            },
            formatValue(uni, key) {
                const val = uni[key];
                if (!val && val !== 0) return 'N/A';
                if (key === 'tuition_min') return val === 0 ? 'Free' : `€${val.toLocaleString()}`;
                if (key === 'acceptance_rate') return `${val}%`;
                if (key === 'location') return `${uni.city}, ${uni.country?.name_en}`;
                if (key === 'student_count') return val.toLocaleString();
                if (key === 'qs_ranking') return `#${val}`;
                return val;
            }
        }
    }
</script>
@endsection
