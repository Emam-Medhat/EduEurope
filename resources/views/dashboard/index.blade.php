@extends('layouts.app')

@section('content')
<div class="min-h-screen" style="background: #f8fafc;">

    {{-- Dashboard Header --}}
    <div class="relative overflow-hidden" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e1b4b 100%);">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full opacity-30 blur-3xl" style="background: radial-gradient(circle, #f97316, transparent);"></div>
            <div class="absolute -bottom-20 -left-20 w-96 h-96 rounded-full opacity-20 blur-3xl" style="background: radial-gradient(circle, #8b5cf6, transparent);"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-6 py-10">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                {{-- Welcome --}}
                <div>
                    <div class="flex items-center gap-3 mb-2">
                        <div class="w-14 h-14 rounded-2xl overflow-hidden ring-2 ring-white/30 flex-shrink-0">
                            <img src="{{ $user->avatar_url }}" class="w-full h-full object-cover" alt="{{ $user->name }}">
                        </div>
                        <div>
                            <p class="text-white/60 text-sm">Welcome back 👋</p>
                            <h1 class="text-2xl font-black text-white">{{ $user->name }}</h1>
                        </div>
                    </div>
                </div>

                {{-- Plan Badge + Upgrade --}}
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-2 px-5 py-3 rounded-2xl"
                         style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); backdrop-filter: blur(10px);">
                        <span class="text-2xl">{{ $plan->icon }}</span>
                        <div>
                            <p class="text-white/60 text-xs">Current Plan</p>
                            <p class="text-white font-bold text-sm">{{ $plan->name }}</p>
                        </div>
                    </div>
                    @if($plan->slug === 'free')
                    <a href="{{ route('pricing') }}"
                       class="px-6 py-3 rounded-2xl font-bold text-sm text-white transition-all hover:scale-105"
                       style="background: linear-gradient(135deg, #f97316, #f59e0b); box-shadow: 0 10px 30px rgba(249,115,22,0.4);">
                        ⚡ Upgrade
                    </a>
                    @endif
                </div>
            </div>

            {{-- Stats Bar --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-8">
                @foreach([
                    ['icon' => 'bookmark', 'value' => $stats['saved_scholarships'], 'label' => 'Saved Scholarships', 'color' => '#f97316'],
                    ['icon' => 'building-2', 'value' => $stats['saved_universities'], 'label' => 'Saved Universities', 'color' => '#8b5cf6'],
                    ['icon' => 'file-text', 'value' => $stats['applications'], 'label' => 'Applications', 'color' => '#3b82f6'],
                    ['icon' => 'clock', 'value' => $stats['pending_deadlines'], 'label' => 'Upcoming Deadlines', 'color' => '#ef4444'],
                ] as $stat)
                <div class="rounded-2xl p-5 flex items-center gap-4"
                     style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); backdrop-filter: blur(10px);">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background: {{ $stat['color'] }}22; border: 1px solid {{ $stat['color'] }}44;">
                        <i data-lucide="{{ $stat['icon'] }}" class="w-6 h-6" style="color: {{ $stat['color'] }};"></i>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-white">{{ $stat['value'] }}</p>
                        <p class="text-white/50 text-xs">{{ $stat['label'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Success/Error Messages --}}
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-6 mt-4">
        <div class="flex items-center gap-3 px-5 py-4 rounded-2xl text-sm font-semibold" style="background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
            {{ session('success') }}
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="max-w-7xl mx-auto px-6 mt-4">
        <div class="flex items-center gap-3 px-5 py-4 rounded-2xl text-sm font-semibold" style="background: #fef2f2; color: #991b1b; border: 1px solid #fecaca;">
            <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
            {{ session('error') }}
            <a href="{{ route('pricing') }}" class="ml-auto font-bold underline">Upgrade →</a>
        </div>
    </div>
    @endif

    {{-- Main Content --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Left Column: Profile Completion + Notifications + Deadlines --}}
            <div class="space-y-6">

                {{-- Profile Completion Card --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-bold text-gray-900">Profile Strength</h3>
                        <span class="text-2xl font-black" style="color: {{ $profileCompletion >= 80 ? '#22c55e' : ($profileCompletion >= 50 ? '#f59e0b' : '#ef4444') }};">
                            {{ $profileCompletion }}%
                        </span>
                    </div>
                    <div class="w-full h-3 rounded-full mb-4" style="background: #f1f5f9;">
                        <div class="h-3 rounded-full transition-all duration-1000"
                             style="width: {{ $profileCompletion }}%; background: {{ $profileCompletion >= 80 ? 'linear-gradient(90deg, #22c55e, #4ade80)' : ($profileCompletion >= 50 ? 'linear-gradient(90deg, #f59e0b, #fbbf24)' : 'linear-gradient(90deg, #ef4444, #f97316)') }};"></div>
                    </div>
                    <p class="text-sm text-gray-500 mb-4">
                        @if($profileCompletion < 50)
                            Complete your profile to get better AI scholarship matches.
                        @elseif($profileCompletion < 80)
                            You're making progress! Add more details for better recommendations.
                        @else
                            Great profile! You're ready to get personalized scholarship matches.
                        @endif
                    </p>
                    <a href="{{ route('dashboard.profile') }}"
                       class="w-full py-3 rounded-xl text-center text-sm font-bold block transition-all hover:scale-105"
                       style="background: linear-gradient(135deg, #f97316, #f59e0b); color: white;">
                        Complete Profile →
                    </a>
                </div>

                {{-- Upcoming Deadlines --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-gray-900 flex items-center gap-2">
                            <i data-lucide="clock" class="w-5 h-5 text-red-500"></i>
                            Deadlines
                        </h3>
                        <a href="{{ route('dashboard.deadlines') }}" class="text-xs font-bold text-orange-600 hover:text-orange-700">View All</a>
                    </div>

                    @if($plan->has_deadline_alerts)
                        @forelse($upcomingDeadlines as $deadline)
                        <div class="flex items-start gap-3 py-3 border-b border-gray-50 last:border-0">
                            @php
                                $daysLeft = now()->diffInDays($deadline->deadline_date, false);
                                $urgency = $daysLeft <= 3 ? 'red' : ($daysLeft <= 7 ? 'orange' : 'blue');
                            @endphp
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center flex-shrink-0 text-xs font-black"
                                 style="background: {{ $urgency === 'red' ? '#fef2f2' : ($urgency === 'orange' ? '#fff7ed' : '#eff6ff') }};
                                        color: {{ $urgency === 'red' ? '#ef4444' : ($urgency === 'orange' ? '#f97316' : '#3b82f6') }};">
                                {{ $daysLeft }}d
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $deadline->title }}</p>
                                <p class="text-xs text-gray-400">{{ $deadline->deadline_date->format('M d, Y') }}</p>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-6 text-gray-400 text-sm">
                            <i data-lucide="calendar-check" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                            No upcoming deadlines
                        </div>
                        @endforelse
                    @else
                    <div class="rounded-2xl p-4 text-center" style="background: linear-gradient(135deg, #fff7ed, #fef3c7); border: 1px dashed #f97316;">
                        <div class="text-2xl mb-2">⏰</div>
                        <p class="text-sm font-bold text-gray-800 mb-1">Deadline Alerts</p>
                        <p class="text-xs text-gray-500 mb-3">Never miss a scholarship deadline. Available on Pro+</p>
                        <a href="{{ route('pricing') }}" class="text-xs font-black text-orange-600">Upgrade to Pro →</a>
                    </div>
                    @endif
                </div>

                {{-- Notifications --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="font-bold text-gray-900 flex items-center gap-2">
                            <i data-lucide="bell" class="w-5 h-5 text-blue-500"></i>
                            Notifications
                            @if($user->unreadNotificationsCount() > 0)
                            <span class="w-5 h-5 rounded-full text-xs font-black flex items-center justify-center text-white" style="background: #ef4444;">{{ $user->unreadNotificationsCount() }}</span>
                            @endif
                        </h3>
                        <form method="POST" action="{{ route('dashboard.notifications.read') }}">
                            @csrf
                            <button class="text-xs font-bold text-gray-400 hover:text-gray-600">Mark all read</button>
                        </form>
                    </div>

                    @forelse($notifications as $notif)
                    <div class="flex items-start gap-3 py-3 border-b border-gray-50 last:border-0">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-sm"
                             style="background: #eff6ff;">
                            {{ $notif->icon ?? '🔔' }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900">{{ $notif->title }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $notif->body }}</p>
                            <p class="text-xs text-gray-300 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-6 text-gray-400 text-sm">
                        <i data-lucide="bell-off" class="w-8 h-8 mx-auto mb-2 opacity-40"></i>
                        No new notifications
                    </div>
                    @endforelse
                </div>
            </div>

            {{-- Right Column: Applications + Saved Scholarships + AI Match --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Application Tracker --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-bold text-gray-900 flex items-center gap-2 text-lg">
                            <i data-lucide="file-text" class="w-5 h-5 text-blue-500"></i>
                            Application Tracker
                        </h3>
                        <a href="{{ route('dashboard.applications') }}"
                           class="px-4 py-2 rounded-xl text-sm font-bold transition-all hover:scale-105"
                           style="background: #eff6ff; color: #3b82f6;">
                            View All →
                        </a>
                    </div>

                    @forelse($recentApplications as $app)
                    <div class="flex items-center gap-4 p-4 rounded-2xl mb-3 border transition-all hover:shadow-md"
                         style="border-color: #f1f5f9; background: #fafafa;">
                        {{-- University Logo --}}
                        <div class="w-12 h-12 rounded-xl overflow-hidden flex-shrink-0 bg-gray-100 flex items-center justify-center">
                            @if($app->university?->logo_url)
                                <img src="{{ $app->university->logo_url }}" class="w-full h-full object-contain p-1">
                            @else
                                <i data-lucide="building-2" class="w-6 h-6 text-gray-400"></i>
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="font-bold text-gray-900 text-sm truncate">{{ $app->university?->name ?? 'Unknown University' }}</p>
                            <p class="text-xs text-gray-400 truncate">{{ $app->program?->name ?? 'General Application' }}</p>
                        </div>
                        {{-- Status Badge --}}
                        @php
                        $statusColors = [
                            'planning'     => ['bg' => '#f0fdf4', 'text' => '#166534', 'dot' => '#22c55e'],
                            'applied'      => ['bg' => '#eff6ff', 'text' => '#1e40af', 'dot' => '#3b82f6'],
                            'under_review' => ['bg' => '#fefce8', 'text' => '#854d0e', 'dot' => '#f59e0b'],
                            'accepted'     => ['bg' => '#f0fdf4', 'text' => '#14532d', 'dot' => '#22c55e'],
                            'rejected'     => ['bg' => '#fef2f2', 'text' => '#991b1b', 'dot' => '#ef4444'],
                            'waitlisted'   => ['bg' => '#faf5ff', 'text' => '#6b21a8', 'dot' => '#a855f7'],
                        ];
                        $sc = $statusColors[$app->status] ?? $statusColors['planning'];
                        @endphp
                        <div class="flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-bold flex-shrink-0"
                             style="background: {{ $sc['bg'] }}; color: {{ $sc['text'] }};">
                            <span class="w-2 h-2 rounded-full" style="background: {{ $sc['dot'] }};"></span>
                            {{ ucwords(str_replace('_', ' ', $app->status)) }}
                        </div>
                        @if($app->deadline)
                        <div class="text-xs text-gray-400 flex-shrink-0 hidden md:block">
                            {{ $app->deadline->format('M d') }}
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-10 text-gray-400">
                        <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background: #f8fafc;">
                            <i data-lucide="file-plus" class="w-8 h-8 text-gray-300"></i>
                        </div>
                        <p class="font-semibold text-gray-600 mb-1">No applications yet</p>
                        <p class="text-sm text-gray-400 mb-4">Start tracking your university applications</p>
                        <a href="{{ route('universities.index') }}"
                           class="inline-block px-6 py-2.5 rounded-xl text-sm font-bold text-white transition-all hover:scale-105"
                           style="background: linear-gradient(135deg, #f97316, #f59e0b);">
                            Browse Universities
                        </a>
                    </div>
                    @endforelse
                </div>

                {{-- AI Scholarship Matcher --}}
                @if($plan->has_ai_matcher)
                <div class="rounded-3xl p-6 shadow-sm"
                     style="background: linear-gradient(135deg, #1e1b4b, #312e81); border: 1px solid rgba(139,92,246,0.3);">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background: rgba(139,92,246,0.3);">
                                    <i data-lucide="sparkles" class="w-4 h-4 text-purple-300"></i>
                                </div>
                                <span class="text-xs font-bold text-purple-300 uppercase tracking-wider">AI Feature</span>
                            </div>
                            <h3 class="text-xl font-black text-white">AI Scholarship Matcher</h3>
                            <p class="text-white/60 text-sm mt-1">Scholarships curated specifically for your profile</p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-bold" style="background: rgba(139,92,246,0.2); color: #c4b5fd; border: 1px solid rgba(139,92,246,0.3);">⭐ Pro</span>
                    </div>

                    <div class="grid grid-cols-3 gap-4 mb-6">
                        @foreach([['A+', 'Erasmus Mundus', '96%'], ['A', 'DAAD Scholarship', '91%'], ['B+', 'Swedish Institute', '85%']] as $match)
                        <div class="rounded-2xl p-4 text-center" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.1);">
                            <div class="text-2xl font-black text-white mb-1">{{ $match[0] }}</div>
                            <div class="text-xs text-white/70 font-semibold mb-2">{{ $match[1] }}</div>
                            <div class="text-xs text-purple-300">{{ $match[2] }} match</div>
                        </div>
                        @endforeach
                    </div>
                    <a href="{{ route('scholarships.index') }}"
                       class="w-full py-3 rounded-2xl text-center font-bold text-white text-sm block transition-all hover:scale-105"
                       style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
                        View All AI Matches →
                    </a>
                </div>
                @else
                <div class="rounded-3xl p-6"
                     style="background: linear-gradient(135deg, #1e1b4b, #312e81); border: 1px solid rgba(139,92,246,0.3);">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background: rgba(139,92,246,0.3);">
                            <i data-lucide="sparkles" class="w-5 h-5 text-purple-300"></i>
                        </div>
                        <div>
                            <h3 class="font-black text-white">AI Scholarship Matcher</h3>
                            <p class="text-white/50 text-xs">Requires Pro plan</p>
                        </div>
                        <span class="ml-auto px-3 py-1 rounded-full text-xs font-bold" style="background: rgba(249,115,22,0.2); color: #fb923c; border: 1px solid rgba(249,115,22,0.3);">🔒 Locked</span>
                    </div>
                    <p class="text-white/50 text-sm mb-4">Let our AI analyze your profile and find the best matching scholarships automatically.</p>
                    <a href="{{ route('pricing') }}"
                       class="w-full py-3 rounded-2xl text-center font-bold text-white text-sm block transition-all hover:scale-105"
                       style="background: linear-gradient(135deg, #f97316, #f59e0b);">
                        ⚡ Upgrade to Pro →
                    </a>
                </div>
                @endif

                {{-- Saved Scholarships --}}
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-bold text-gray-900 flex items-center gap-2 text-lg">
                            <i data-lucide="bookmark" class="w-5 h-5 text-orange-500"></i>
                            Saved Scholarships
                        </h3>
                        <div class="flex items-center gap-3">
                            <span class="text-xs text-gray-400">
                                {{ $stats['saved_scholarships'] }} /
                                {{ $plan->max_saved_scholarships === -1 ? '∞' : $plan->max_saved_scholarships }}
                            </span>
                            <a href="{{ route('dashboard.saved') }}" class="px-4 py-2 rounded-xl text-sm font-bold text-orange-600" style="background: #fff7ed;">View All →</a>
                        </div>
                    </div>

                    @if($savedScholarships->count())
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($savedScholarships->take(4) as $scholarship)
                        <a href="{{ route('scholarships.show', $scholarship->slug) }}"
                           class="group block rounded-2xl p-4 border transition-all hover:shadow-md hover:-translate-y-1"
                           style="border-color: #f1f5f9; background: #fafafa;">
                            @if($scholarship->image_url)
                            <div class="w-full h-28 rounded-xl overflow-hidden mb-3 bg-gray-200">
                                <img src="{{ $scholarship->image_url }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            </div>
                            @endif
                            <p class="font-bold text-gray-900 text-sm leading-tight line-clamp-2 mb-2">{{ $scholarship->name }}</p>
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-400">{{ $scholarship->country?->name ?? 'Europe' }}</span>
                                @if($scholarship->amount)
                                <span class="text-xs font-bold text-green-600">€{{ number_format($scholarship->amount) }}</span>
                                @endif
                            </div>
                        </a>
                        @endforeach
                    </div>

                    {{-- Limit Progress --}}
                    @if($plan->max_saved_scholarships !== -1)
                    <div class="mt-4 pt-4 border-t border-gray-50">
                        <div class="flex justify-between text-xs text-gray-400 mb-2">
                            <span>Scholarship slots used</span>
                            <span class="font-bold">{{ $stats['saved_scholarships'] }}/{{ $plan->max_saved_scholarships }}</span>
                        </div>
                        <div class="w-full h-2 rounded-full" style="background: #f1f5f9;">
                            <div class="h-2 rounded-full" style="width: {{ min(100, ($stats['saved_scholarships'] / $plan->max_saved_scholarships) * 100) }}%; background: linear-gradient(90deg, #f97316, #f59e0b);"></div>
                        </div>
                        @if($stats['saved_scholarships'] >= $plan->max_saved_scholarships)
                        <a href="{{ route('pricing') }}" class="text-xs font-bold text-orange-600 mt-2 block text-center">⚡ Upgrade for unlimited saves</a>
                        @endif
                    </div>
                    @endif

                    @else
                    <div class="text-center py-10 text-gray-400">
                        <i data-lucide="bookmark-x" class="w-10 h-10 mx-auto mb-3 opacity-30"></i>
                        <p class="font-semibold text-gray-600 mb-1">No saved scholarships</p>
                        <p class="text-sm text-gray-400 mb-4">Bookmark scholarships to track them here</p>
                        <a href="{{ route('scholarships.index') }}"
                           class="inline-block px-6 py-2.5 rounded-xl text-sm font-bold text-white"
                           style="background: linear-gradient(135deg, #f97316, #f59e0b);">
                            Browse Scholarships
                        </a>
                    </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
