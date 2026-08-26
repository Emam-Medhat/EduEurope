@extends('layouts.app')

@section('content')
<div class="min-h-screen" style="background: linear-gradient(135deg, #0f0c29 0%, #302b63 50%, #24243e 100%);">

    {{-- Hero Section --}}
    <div class="relative pt-24 pb-16 px-6 text-center overflow-hidden">
        {{-- Animated background orbs --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-40 -left-40 w-96 h-96 rounded-full opacity-20 blur-3xl animate-pulse" style="background: radial-gradient(circle, #f97316, transparent);"></div>
            <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full opacity-20 blur-3xl animate-pulse" style="background: radial-gradient(circle, #8b5cf6, transparent); animation-delay: 1s;"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] rounded-full opacity-10 blur-3xl" style="background: radial-gradient(circle, #3b82f6, transparent);"></div>
        </div>

        {{-- Badge --}}
        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-semibold mb-6 border"
             style="background: rgba(249,115,22,0.15); border-color: rgba(249,115,22,0.3); color: #fb923c;">
            <span class="w-2 h-2 rounded-full bg-orange-400 animate-ping inline-block"></span>
            Simple, Transparent Pricing
        </div>

        <h1 class="text-5xl md:text-6xl font-black text-white mb-6 leading-tight">
            Invest in Your
            <span class="relative">
                <span class="text-transparent bg-clip-text" style="background: linear-gradient(135deg, #f97316, #f59e0b);">Future</span>
            </span>
        </h1>
        <p class="text-xl text-white/60 max-w-2xl mx-auto mb-4">
            Join thousands of students who found their dream scholarship in Europe using EduEurope.
        </p>

        {{-- Billing Toggle --}}
        <div class="flex items-center justify-center gap-4 mt-8" x-data="{ yearly: false }">
            <span class="text-white/60 text-sm font-medium" :class="!yearly && 'text-white'">Monthly</span>
            <button @click="yearly = !yearly"
                    class="relative w-14 h-7 rounded-full transition-all duration-300 focus:outline-none"
                    :style="yearly ? 'background: linear-gradient(135deg, #f97316, #f59e0b)' : 'background: rgba(255,255,255,0.2)'">
                <div class="absolute top-1 left-1 w-5 h-5 bg-white rounded-full shadow transition-transform duration-300"
                     :class="yearly && 'translate-x-7'"></div>
            </button>
            <span class="text-white/60 text-sm font-medium" :class="yearly && 'text-white'">
                Yearly
                <span class="ml-1 px-2 py-0.5 text-xs font-bold rounded-full" style="background: rgba(34,197,94,0.2); color: #4ade80;">Save 20%</span>
            </span>

            {{-- Upgrade Prompt from middleware --}}
            @if(session('upgrade_prompt'))
                <div class="fixed top-24 inset-x-0 z-50 flex justify-center px-4">
                    <div class="px-6 py-4 rounded-2xl text-white font-semibold shadow-2xl border flex items-center gap-3"
                         style="background: rgba(239,68,68,0.9); border-color: rgba(239,68,68,0.5); backdrop-filter: blur(12px);">
                        <i data-lucide="lock" class="w-5 h-5 flex-shrink-0"></i>
                        {{ session('upgrade_prompt')['message'] }}
                    </div>
                </div>
            @endif
        </div>

        {{-- Pricing Cards --}}
        <div class="max-w-5xl mx-auto mt-12 grid grid-cols-1 md:grid-cols-3 gap-6" x-data="{ yearly: false }">

            @foreach($plans as $plan)
            <div class="relative rounded-3xl p-8 flex flex-col transition-all duration-500 hover:-translate-y-2 hover:shadow-2xl
                        {{ $plan->is_popular ? 'scale-105 shadow-2xl' : '' }}"
                 style="{{ $plan->is_popular
                    ? 'background: linear-gradient(135deg, rgba(59,130,246,0.3), rgba(139,92,246,0.3)); border: 2px solid rgba(59,130,246,0.6); backdrop-filter: blur(20px);'
                    : 'background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(20px);' }}">

                {{-- Popular Badge --}}
                @if($plan->is_popular)
                <div class="absolute -top-4 left-1/2 -translate-x-1/2 px-4 py-1.5 rounded-full text-xs font-black text-white shadow-lg"
                     style="background: linear-gradient(135deg, #3b82f6, #8b5cf6);">
                    ⭐ MOST POPULAR
                </div>
                @endif

                {{-- Current Plan Badge --}}
                @auth
                @if($currentPlan && $currentPlan->slug === $plan->slug)
                <div class="absolute -top-4 right-4 px-3 py-1 rounded-full text-xs font-bold"
                     style="background: rgba(34,197,94,0.2); color: #4ade80; border: 1px solid rgba(34,197,94,0.3);">
                    ✓ Current Plan
                </div>
                @endif
                @endauth

                {{-- Plan Icon & Name --}}
                <div class="text-4xl mb-4">{{ $plan->icon }}</div>
                <h3 class="text-2xl font-black text-white mb-2">{{ $plan->name }}</h3>
                <p class="text-white/50 text-sm mb-8">{{ $plan->description }}</p>

                {{-- Price --}}
                <div class="mb-8">
                    <div x-show="!yearly" class="flex items-end gap-2">
                        <span class="text-5xl font-black text-white">{{ $plan->formattedMonthly() }}</span>
                        @if(!$plan->isFree())<span class="text-white/50 text-sm mb-2">/month</span>@endif
                    </div>
                    <div x-show="yearly" class="flex items-end gap-2">
                        <span class="text-5xl font-black text-white">{{ $plan->formattedYearly() }}</span>
                        @if(!$plan->isFree())<span class="text-white/50 text-sm mb-2">/year</span>@endif
                    </div>
                    @if($plan->getYearlySavingsPercentage() > 0)
                    <p x-show="yearly" class="text-sm mt-2" style="color: #4ade80;">
                        Save ${{ number_format($plan->getYearlySavings(), 0) }}/year
                    </p>
                    @endif
                </div>

                {{-- CTA Button --}}
                @auth
                    @if($currentPlan && $currentPlan->slug === $plan->slug)
                        <div class="w-full py-4 rounded-2xl text-center font-bold text-sm mb-8 opacity-60 cursor-default"
                             style="background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2);">
                            ✓ Current Plan
                        </div>
                    @elseif($plan->isFree())
                        <a href="{{ route('dashboard') }}"
                           class="w-full py-4 rounded-2xl text-center font-bold text-sm mb-8 block transition-all hover:scale-105"
                           style="background: rgba(255,255,255,0.1); color: white; border: 1px solid rgba(255,255,255,0.2);">
                            Continue Free
                        </a>
                    @else
                        <form method="POST" action="{{ route('subscription.subscribe', $plan) }}" class="mb-8">
                            @csrf
                            <input type="hidden" name="billing_cycle" x-bind:value="yearly ? 'yearly' : 'monthly'">
                            <button type="submit"
                                    class="w-full py-4 rounded-2xl font-black text-sm text-white transition-all hover:scale-105 hover:shadow-xl"
                                    style="{{ $plan->is_popular
                                        ? 'background: linear-gradient(135deg, #3b82f6, #8b5cf6);'
                                        : 'background: linear-gradient(135deg, #f97316, #f59e0b);' }}">
                                Upgrade to {{ $plan->name }}
                            </button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('register') }}"
                       class="w-full py-4 rounded-2xl text-center font-black text-sm text-white mb-8 block transition-all hover:scale-105 hover:shadow-xl"
                       style="{{ $plan->is_popular
                           ? 'background: linear-gradient(135deg, #3b82f6, #8b5cf6);'
                           : ($plan->isFree() ? 'background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);'
                                             : 'background: linear-gradient(135deg, #f97316, #f59e0b);') }}">
                        {{ $plan->isFree() ? 'Get Started Free' : 'Start Free Trial' }}
                    </a>
                @endauth

                {{-- Features List --}}
                <ul class="space-y-3 flex-1">
                    @foreach($plan->features ?? [] as $feature)
                    <li class="flex items-start gap-3 text-sm text-white/80">
                        <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5"
                             style="{{ $plan->is_popular ? 'background: rgba(59,130,246,0.3);' : 'background: rgba(249,115,22,0.2);' }}">
                            <i data-lucide="check" class="w-3 h-3" style="{{ $plan->is_popular ? 'color: #93c5fd;' : 'color: #fb923c;' }}"></i>
                        </div>
                        {{ $feature }}
                    </li>
                    @endforeach
                </ul>

                {{-- Limits display --}}
                <div class="mt-6 pt-6 border-t border-white/10 space-y-2">
                    <div class="flex justify-between text-xs text-white/40">
                        <span>Saved Scholarships</span>
                        <span class="font-bold text-white/70">{{ $plan->max_saved_scholarships === -1 ? 'Unlimited' : $plan->max_saved_scholarships }}</span>
                    </div>
                    <div class="flex justify-between text-xs text-white/40">
                        <span>Applications Tracked</span>
                        <span class="font-bold text-white/70">{{ $plan->max_applications === -1 ? 'Unlimited' : $plan->max_applications }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Trust Section --}}
        <div class="max-w-4xl mx-auto mt-20">
            <p class="text-white/30 text-sm mb-8">Trusted by students from 50+ countries</p>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach([['🔒', 'Secure Payments', 'SSL encrypted'], ['🔄', 'Cancel Anytime', 'No lock-ins'], ['🎁', '14-Day Trial', 'For paid plans'], ['💬', '24/7 Support', 'We\'re here']] as $trust)
                <div class="rounded-2xl p-5 text-center" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
                    <div class="text-3xl mb-2">{{ $trust[0] }}</div>
                    <div class="text-white text-sm font-bold">{{ $trust[1] }}</div>
                    <div class="text-white/40 text-xs mt-1">{{ $trust[2] }}</div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- FAQ --}}
        <div class="max-w-3xl mx-auto mt-20 text-left" x-data="{ open: null }">
            <h2 class="text-3xl font-black text-white text-center mb-10">Frequently Asked Questions</h2>

            @foreach([
                ['Can I change plans later?', 'Yes! You can upgrade or downgrade at any time. Changes take effect immediately.'],
                ['Is there a free trial?', 'Yes, all paid plans include a 14-day free trial. No credit card required to start.'],
                ['What payment methods do you accept?', 'We accept all major credit/debit cards, PayPal, and bank transfers.'],
                ['Can I cancel anytime?', 'Absolutely. Cancel your subscription at any time from your dashboard with one click.'],
                ['Do universities pay separately?', 'Yes, universities have a separate portal with different pricing. Contact us for details.'],
            ] as $i => $faq)
            <div class="rounded-2xl mb-3 overflow-hidden" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08);">
                <button @click="open = open === {{ $i }} ? null : {{ $i }}"
                        class="w-full flex items-center justify-between p-6 text-left text-white font-semibold">
                    <span>{{ $faq[0] }}</span>
                    <i data-lucide="chevron-down" class="w-5 h-5 text-white/40 transition-transform flex-shrink-0"
                       :class="open === {{ $i }} && 'rotate-180'"></i>
                </button>
                <div x-show="open === {{ $i }}" x-transition class="px-6 pb-6 text-white/60 text-sm leading-relaxed">
                    {{ $faq[1] }}
                </div>
            </div>
            @endforeach
        </div>

        {{-- Bottom CTA --}}
        <div class="max-w-2xl mx-auto mt-20 rounded-3xl p-12 text-center"
             style="background: linear-gradient(135deg, rgba(249,115,22,0.2), rgba(245,158,11,0.2)); border: 1px solid rgba(249,115,22,0.3);">
            <div class="text-5xl mb-4">🎓</div>
            <h3 class="text-3xl font-black text-white mb-4">Ready to Find Your Scholarship?</h3>
            <p class="text-white/60 mb-8">Join 50,000+ students already using EduEurope to pursue their dreams.</p>
            <a href="{{ route('register') }}"
               class="inline-block px-10 py-4 rounded-2xl font-black text-white text-lg transition-all hover:scale-105 hover:shadow-2xl"
               style="background: linear-gradient(135deg, #f97316, #f59e0b); box-shadow: 0 20px 40px rgba(249,115,22,0.4);">
                Start Free Today →
            </a>
        </div>

        <div class="pb-24"></div>
    </div>
</div>

<style>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}
</style>
@endsection
