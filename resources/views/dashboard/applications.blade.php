@extends('layouts.app')

@section('content')
<div class="min-h-screen" style="background: #f8fafc;">

    {{-- Header --}}
    <div class="relative overflow-hidden" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e1b4b 100%);">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full opacity-20 blur-3xl" style="background: radial-gradient(circle, #3b82f6, transparent);"></div>
        </div>
        <div class="relative max-w-6xl mx-auto px-6 py-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl flex items-center justify-center" style="background: rgba(59,130,246,0.2); border: 1px solid rgba(59,130,246,0.3);">
                        <i data-lucide="file-text" class="w-6 h-6 text-blue-300"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl font-black text-white">Application Tracker</h1>
                        <p class="text-white/50 text-sm">Track all your university applications in one place</p>
                    </div>
                </div>

                {{-- Stats chips --}}
                <div class="flex flex-wrap gap-3">
                    @php
                        $statuses = [
                            'planning'     => ['label' => 'Planning',     'color' => '#22c55e'],
                            'applied'      => ['label' => 'Applied',      'color' => '#3b82f6'],
                            'under_review' => ['label' => 'In Review',    'color' => '#f59e0b'],
                            'accepted'     => ['label' => 'Accepted',     'color' => '#10b981'],
                            'rejected'     => ['label' => 'Rejected',     'color' => '#ef4444'],
                            'waitlisted'   => ['label' => 'Waitlisted',   'color' => '#a855f7'],
                        ];
                        $totalApps = $applications->total();
                    @endphp
                    <div class="px-4 py-2 rounded-xl text-sm font-bold text-white" style="background: rgba(255,255,255,0.1);">
                        {{ $totalApps }} {{ Str::plural('Application', $totalApps) }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-6xl mx-auto px-6 py-8">

        {{-- Flash Messages --}}
        @if(session('success'))
        <div class="flex items-center gap-3 px-5 py-4 rounded-2xl text-sm font-semibold mb-6" style="background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="flex items-center gap-3 px-5 py-4 rounded-2xl text-sm font-semibold mb-6" style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca;">
            <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
            {{ session('error') }}
            <a href="{{ route('pricing') }}" class="ml-auto font-bold underline">Upgrade →</a>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Left: Add New Application --}}
            <div class="space-y-6">

                {{-- Add Application Form --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100" x-data="{ open: false }">
                    <button @click="open = !open" class="w-full flex items-center justify-between font-black text-gray-900">
                        <span class="flex items-center gap-2">
                            <i data-lucide="plus-circle" class="w-5 h-5 text-blue-500"></i>
                            Add Application
                        </span>
                        <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 transition-transform" :class="open && 'rotate-180'"></i>
                    </button>

                    <div x-show="open" x-transition class="mt-5">
                        <form method="POST" action="{{ route('dashboard.applications.store') }}" class="space-y-4">
                            @csrf

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">University *</label>
                                <input list="universities-list" name="university_id" id="university_input"
                                       placeholder="Search university..."
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none text-sm transition-all"
                                       required>
                                {{-- Hidden select for actual ID submission --}}
                                <select name="university_id" id="university_select" class="hidden">
                                    <option value="">Select</option>
                                    @foreach(\App\Models\University::orderBy('name_en')->take(200)->get() as $uni)
                                    <option value="{{ $uni->id }}">{{ $uni->name_en }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Program (optional)</label>
                                <select name="program_id"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none text-sm transition-all bg-white">
                                    <option value="">Select program...</option>
                                    @foreach(\App\Models\Program::orderBy('name_en')->take(50)->get() as $prog)
                                    <option value="{{ $prog->id }}">{{ $prog->name_en }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Application Deadline</label>
                                <input type="date" name="deadline"
                                       class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none text-sm transition-all">
                            </div>

                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-2">Notes</label>
                                <textarea name="notes" rows="2" placeholder="Any notes..."
                                          class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none text-sm transition-all resize-none"></textarea>
                            </div>

                            <button type="submit"
                                    class="w-full py-3 rounded-2xl font-bold text-white text-sm transition-all hover:scale-105"
                                    style="background: linear-gradient(135deg, #3b82f6, #6366f1);">
                                Add to Tracker
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Status Legend --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <h3 class="font-black text-gray-900 mb-4 text-sm">Status Guide</h3>
                    <div class="space-y-2">
                        @foreach($statuses as $key => $s)
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full flex-shrink-0" style="background: {{ $s['color'] }};"></span>
                            <span class="text-sm text-gray-600">{{ $s['label'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Back to Dashboard --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Back to Dashboard
                </a>

            </div>

            {{-- Right: Applications List --}}
            <div class="lg:col-span-2">

                @if($applications->count())

                {{-- Filter Tabs --}}
                <div class="flex flex-wrap gap-2 mb-6">
                    <a href="{{ request()->url() }}"
                       class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ !request('status') ? 'text-white' : 'text-gray-600 bg-white border border-gray-200 hover:border-gray-300' }}"
                       style="{{ !request('status') ? 'background: linear-gradient(135deg, #3b82f6, #6366f1);' : '' }}">
                        All ({{ $applications->total() }})
                    </a>
                    @foreach($statuses as $key => $s)
                    <a href="{{ request()->url() }}?status={{ $key }}"
                       class="px-4 py-2 rounded-xl text-sm font-bold transition-all {{ request('status') === $key ? 'text-white' : 'text-gray-600 bg-white border border-gray-200 hover:border-gray-300' }}"
                       style="{{ request('status') === $key ? 'background: ' . $s['color'] . ';' : '' }}">
                        {{ $s['label'] }}
                    </a>
                    @endforeach
                </div>

                {{-- Applications Cards --}}
                <div class="space-y-4">
                    @foreach($applications as $app)
                    @php
                        $sc = $statuses[$app->status] ?? $statuses['planning'];
                        $daysLeft = $app->deadline ? now()->diffInDays($app->deadline, false) : null;
                        $isUrgent = $daysLeft !== null && $daysLeft <= 7 && $daysLeft >= 0;
                        $isPast   = $daysLeft !== null && $daysLeft < 0;
                    @endphp
                    <div class="bg-white rounded-2xl p-6 shadow-sm border transition-all hover:shadow-md {{ $isUrgent ? 'border-orange-300' : 'border-gray-100' }}"
                         x-data="{ editing: false }">

                        <div class="flex items-start gap-4">
                            {{-- University Logo --}}
                            <div class="w-14 h-14 rounded-2xl overflow-hidden flex-shrink-0 bg-gray-100 flex items-center justify-center border border-gray-200">
                                @if($app->university?->logo_url)
                                    <img src="{{ $app->university->logo_url }}" class="w-full h-full object-contain p-1" alt="">
                                @else
                                    <i data-lucide="building-2" class="w-6 h-6 text-gray-400"></i>
                                @endif
                            </div>

                            {{-- Main Info --}}
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-start gap-2 mb-1">
                                    <h3 class="font-black text-gray-900 text-base truncate">
                                        {{ $app->university?->name_en ?? 'Unknown University' }}
                                    </h3>
                                    {{-- Urgent badge --}}
                                    @if($isUrgent)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-black text-white flex-shrink-0 animate-pulse" style="background: #f97316;">
                                        ⚠ {{ $daysLeft }}d left!
                                    </span>
                                    @elseif($isPast)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-bold flex-shrink-0" style="background: #fef2f2; color: #ef4444;">
                                        Deadline passed
                                    </span>
                                    @endif
                                </div>

                                @if($app->program)
                                <p class="text-sm text-gray-500 mb-2">{{ $app->program->name }}</p>
                                @endif

                                <div class="flex flex-wrap items-center gap-3">
                                    {{-- Status badge --}}
                                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold"
                                          style="background: {{ $sc['color'] }}15; color: {{ $sc['color'] }}; border: 1px solid {{ $sc['color'] }}30;">
                                        <span class="w-2 h-2 rounded-full" style="background: {{ $sc['color'] }};"></span>
                                        {{ $sc['label'] }}
                                    </span>

                                    {{-- Deadline --}}
                                    @if($app->deadline)
                                    <span class="flex items-center gap-1 text-xs text-gray-400">
                                        <i data-lucide="calendar" class="w-3 h-3"></i>
                                        {{ $app->deadline->format('M d, Y') }}
                                    </span>
                                    @endif

                                    {{-- University country --}}
                                    @if($app->university?->country)
                                    <span class="flex items-center gap-1 text-xs text-gray-400">
                                        <i data-lucide="map-pin" class="w-3 h-3"></i>
                                        {{ $app->university->country->name_en ?? $app->university->country->name ?? '' }}
                                    </span>
                                    @endif
                                </div>

                                @if($app->notes)
                                <p class="text-xs text-gray-400 mt-2 line-clamp-2">{{ $app->notes }}</p>
                                @endif
                            </div>

                            {{-- Actions --}}
                            <button @click="editing = !editing"
                                    class="p-2 rounded-xl text-gray-400 hover:text-blue-600 hover:bg-blue-50 transition-all flex-shrink-0">
                                <i data-lucide="edit-2" class="w-4 h-4"></i>
                            </button>
                        </div>

                        {{-- Inline Edit Form --}}
                        <div x-show="editing" x-transition class="mt-5 pt-5 border-t border-gray-100">
                            <form method="POST" action="{{ route('dashboard.applications.update', $app) }}"
                                  class="flex flex-wrap gap-4 items-end">
                                @csrf
                                @method('PATCH')

                                <div class="flex-1 min-w-32">
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Update Status</label>
                                    <select name="status"
                                            class="w-full px-3 py-2.5 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none text-sm bg-white">
                                        @foreach($statuses as $key => $s)
                                        <option value="{{ $key }}" {{ $app->status === $key ? 'selected' : '' }}>{{ $s['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="flex-1 min-w-48">
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Notes</label>
                                    <input type="text" name="notes" value="{{ $app->notes }}"
                                           placeholder="Add a note..."
                                           class="w-full px-3 py-2.5 rounded-xl border border-gray-200 focus:border-blue-400 focus:ring-2 focus:ring-blue-100 outline-none text-sm">
                                </div>

                                <div class="flex gap-2">
                                    <button type="submit"
                                            class="px-5 py-2.5 rounded-xl font-bold text-white text-sm transition-all hover:scale-105"
                                            style="background: linear-gradient(135deg, #3b82f6, #6366f1);">
                                        Save
                                    </button>
                                    <button type="button" @click="editing = false"
                                            class="px-4 py-2.5 rounded-xl font-bold text-gray-600 text-sm bg-gray-100 hover:bg-gray-200 transition-all">
                                        Cancel
                                    </button>
                                </div>
                            </form>
                        </div>

                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($applications->hasPages())
                <div class="mt-8">
                    {{ $applications->links() }}
                </div>
                @endif

                @else

                {{-- Empty State --}}
                <div class="bg-white rounded-3xl p-16 shadow-sm border border-gray-100 text-center">
                    <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-6" style="background: linear-gradient(135deg, #eff6ff, #dbeafe);">
                        <i data-lucide="file-plus" class="w-10 h-10 text-blue-400"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-2">No Applications Yet</h3>
                    <p class="text-gray-500 text-sm mb-8 max-w-sm mx-auto">
                        Start tracking your university applications to stay organized and never miss a deadline.
                    </p>
                    <div class="flex flex-wrap gap-3 justify-center">
                        <a href="{{ route('universities.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-white text-sm transition-all hover:scale-105"
                           style="background: linear-gradient(135deg, #3b82f6, #6366f1);">
                            <i data-lucide="building-2" class="w-4 h-4"></i>
                            Browse Universities
                        </a>
                        <a href="{{ route('scholarships.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-2xl font-bold text-white text-sm transition-all hover:scale-105"
                           style="background: linear-gradient(135deg, #f97316, #f59e0b);">
                            <i data-lucide="award" class="w-4 h-4"></i>
                            Browse Scholarships
                        </a>
                    </div>
                </div>

                @endif

            </div>
        </div>
    </div>
</div>
@endsection
