@extends('layouts.app')

@section('content')
<div class="min-h-screen" style="background: #f8fafc;">

    {{-- Page Header --}}
    <div class="relative overflow-hidden" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e1b4b 100%);">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full opacity-20 blur-3xl" style="background: radial-gradient(circle, #f97316, transparent);"></div>
        </div>
        <div class="relative max-w-4xl mx-auto px-6 py-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center" style="background: rgba(255,255,255,0.1);">
                    <i data-lucide="credit-card" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-black text-white">Billing & Subscription</h1>
                    <p class="text-white/50 text-sm">Manage your plan and view payment history</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 py-8 space-y-6">

        {{-- Current Subscription --}}
        @if($sub)
        <div class="rounded-3xl p-8 shadow-sm"
             style="background: linear-gradient(135deg, #1e1b4b, #312e81); border: 1px solid rgba(139,92,246,0.3);">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <span class="text-3xl">{{ $sub->plan->icon }}</span>
                        <div>
                            <h2 class="text-xl font-black text-white">{{ $sub->plan->name }} Plan</h2>
                            <div class="flex items-center gap-2">
                                @php $badge = $sub->statusBadge; @endphp
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold"
                                      style="background: rgba(34,197,94,0.2); color: #4ade80; border: 1px solid rgba(34,197,94,0.3);">
                                    ● {{ $badge['label'] }}
                                </span>
                                <span class="text-white/40 text-xs">{{ ucfirst($sub->billing_cycle) }} billing</span>
                            </div>
                        </div>
                    </div>

                    @if($sub->current_period_end)
                    <p class="text-white/60 text-sm">
                        @if($sub->isCancelled())
                            Access until <span class="text-white font-bold">{{ $sub->ends_at?->format('M d, Y') ?? $sub->current_period_end->format('M d, Y') }}</span>
                        @else
                            Renews on <span class="text-white font-bold">{{ $sub->current_period_end->format('M d, Y') }}</span>
                            ({{ $sub->daysUntilRenewal() }} days)
                        @endif
                    </p>
                    @endif

                    @if($sub->isOnTrial())
                    <div class="flex items-center gap-2 mt-2 px-3 py-1.5 rounded-full inline-flex w-fit" style="background: rgba(251,191,36,0.2); border: 1px solid rgba(251,191,36,0.3);">
                        <i data-lucide="gift" class="w-4 h-4 text-yellow-400"></i>
                        <span class="text-yellow-400 text-xs font-bold">Trial ends {{ $sub->trial_ends_at->format('M d') }}</span>
                    </div>
                    @endif
                </div>

                <div class="flex flex-col gap-3">
                    <a href="{{ route('pricing') }}"
                       class="px-6 py-3 rounded-2xl font-bold text-sm text-white text-center transition-all hover:scale-105"
                       style="background: linear-gradient(135deg, #f97316, #f59e0b);">
                        ⚡ Change Plan
                    </a>
                    @if(!$sub->isCancelled())
                    <form method="POST" action="{{ route('subscription.cancel') }}"
                          onsubmit="return confirm('Are you sure you want to cancel? You can still use the platform until {{ $sub->current_period_end?->format("M d, Y") }}.')">
                        @csrf
                        <button type="submit"
                                class="w-full px-6 py-3 rounded-2xl font-bold text-sm transition-all hover:scale-105"
                                style="background: rgba(239,68,68,0.15); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3);">
                            Cancel Subscription
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            {{-- Features of current plan --}}
            @if($sub->plan->features)
            <div class="mt-6 pt-6 border-t border-white/10">
                <p class="text-white/40 text-xs font-bold uppercase tracking-wider mb-3">Included in your plan</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach(array_slice($sub->plan->features, 0, 4) as $feature)
                    <div class="flex items-center gap-2 text-xs text-white/70">
                        <i data-lucide="check" class="w-4 h-4 flex-shrink-0" style="color: #4ade80;"></i>
                        {{ $feature }}
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        @else
        {{-- No active subscription --}}
        <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 text-center">
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background: #f8fafc;">
                <i data-lucide="credit-card" class="w-8 h-8 text-gray-300"></i>
            </div>
            <h3 class="font-black text-gray-900 text-lg mb-2">No Active Subscription</h3>
            <p class="text-gray-500 text-sm mb-6">You're on the Free plan. Upgrade to unlock all features.</p>
            <a href="{{ route('pricing') }}"
               class="inline-block px-8 py-3 rounded-2xl font-black text-white text-sm transition-all hover:scale-105 hover:shadow-xl"
               style="background: linear-gradient(135deg, #f97316, #f59e0b); box-shadow: 0 10px 30px rgba(249,115,22,0.3);">
                ⚡ View Plans
            </a>
        </div>
        @endif

        {{-- Plan Comparison quick view --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-black text-gray-900 mb-4 flex items-center gap-2">
                <i data-lucide="zap" class="w-5 h-5 text-orange-500"></i>
                Compare Plans
            </h3>
            <div class="grid grid-cols-3 gap-4 text-sm">
                @foreach([
                    ['icon' => '🆓', 'name' => 'Free', 'price' => '$0', 'slug' => 'free'],
                    ['icon' => '⭐', 'name' => 'Pro', 'price' => '$19/mo', 'slug' => 'pro'],
                    ['icon' => '💎', 'name' => 'Elite', 'price' => '$49/mo', 'slug' => 'elite'],
                ] as $p)
                <div class="rounded-2xl p-4 text-center border-2 transition-all
                            {{ ($sub?->plan->slug ?? 'free') === $p['slug'] ? 'border-orange-400' : 'border-gray-100' }}"
                     style="{{ ($sub?->plan->slug ?? 'free') === $p['slug'] ? 'background: #fff7ed;' : '' }}">
                    <div class="text-2xl mb-1">{{ $p['icon'] }}</div>
                    <div class="font-black text-gray-900">{{ $p['name'] }}</div>
                    <div class="text-gray-500 text-xs mt-1">{{ $p['price'] }}</div>
                    @if(($sub?->plan->slug ?? 'free') === $p['slug'])
                    <div class="mt-2 text-xs font-bold text-orange-600">✓ Current</div>
                    @endif
                </div>
                @endforeach
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('pricing') }}" class="text-sm font-bold text-orange-600 hover:text-orange-700">See full comparison →</a>
            </div>
        </div>

        {{-- Invoice History --}}
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100">
            <h3 class="font-black text-gray-900 mb-6 flex items-center gap-2">
                <i data-lucide="receipt" class="w-5 h-5 text-blue-500"></i>
                Payment History
            </h3>

            @if($invoices->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs text-gray-400 uppercase tracking-wider border-b border-gray-100">
                            <th class="pb-3 pr-4">Date</th>
                            <th class="pb-3 pr-4">Plan</th>
                            <th class="pb-3 pr-4">Amount</th>
                            <th class="pb-3 pr-4">Status</th>
                            <th class="pb-3">Invoice</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($invoices as $invoice)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 pr-4 text-gray-600">{{ $invoice->created_at->format('M d, Y') }}</td>
                            <td class="py-4 pr-4 font-semibold text-gray-900">{{ $invoice->subscription->plan->name ?? 'N/A' }}</td>
                            <td class="py-4 pr-4 font-bold text-gray-900">{{ $invoice->formattedAmount() }}</td>
                            <td class="py-4 pr-4">
                                @php
                                    $statusStyles = [
                                        'paid'   => ['bg' => '#dcfce7', 'text' => '#166534'],
                                        'open'   => ['bg' => '#fef9c3', 'text' => '#854d0e'],
                                        'void'   => ['bg' => '#f1f5f9', 'text' => '#64748b'],
                                    ];
                                    $ss = $statusStyles[$invoice->status] ?? $statusStyles['void'];
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-bold"
                                      style="background: {{ $ss['bg'] }}; color: {{ $ss['text'] }};">
                                    {{ ucfirst($invoice->status) }}
                                </span>
                            </td>
                            <td class="py-4">
                                @if($invoice->invoice_pdf)
                                <a href="{{ $invoice->invoice_pdf }}" target="_blank"
                                   class="flex items-center gap-1 text-xs font-bold text-blue-600 hover:text-blue-700">
                                    <i data-lucide="download" class="w-4 h-4"></i> PDF
                                </a>
                                @else
                                <span class="text-xs text-gray-300">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $invoices->links() }}
            </div>

            @else
            <div class="text-center py-10 text-gray-400">
                <i data-lucide="file-x" class="w-10 h-10 mx-auto mb-3 opacity-30"></i>
                <p class="font-semibold text-gray-600 mb-1">No invoices yet</p>
                <p class="text-sm">Your payment history will appear here after your first payment.</p>
            </div>
            @endif
        </div>

        {{-- Back link --}}
        <div class="pb-4">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm font-bold text-gray-500 hover:text-gray-700 transition-colors">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to Dashboard
            </a>
        </div>

    </div>
</div>
@endsection
