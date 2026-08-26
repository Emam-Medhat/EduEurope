@props([
    'type' => 'info',
    'dismissible' => false,
])

@php
$styles = [
    'success' => ['bg' => 'bg-success-50 border-emerald-200 text-success-600', 'icon' => 'check-circle'],
    'error' => ['bg' => 'bg-danger-50 border-red-200 text-danger-600', 'icon' => 'alert-circle'],
    'warning' => ['bg' => 'bg-warning-50 border-amber-200 text-warning-600', 'icon' => 'alert-triangle'],
    'info' => ['bg' => 'bg-primary-50 border-primary-200 text-primary-700', 'icon' => 'info'],
];
$s = $styles[$type] ?? $styles['info'];
@endphp

<div
    x-data="{ show: true }"
    x-show="show"
    x-collapse
    {{ $attributes->merge(['class' => 'flex items-start gap-3 rounded-2xl border px-5 py-4 text-sm font-medium ' . $s['bg'], 'role' => 'alert']) }}
>
    <i data-lucide="{{ $s['icon'] }}" class="mt-0.5 h-5 w-5 shrink-0"></i>
    <div class="flex-1">{{ $slot }}</div>
    @if($dismissible)
        <button type="button" @click="show = false" class="shrink-0 opacity-60 hover:opacity-100" aria-label="Dismiss">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>
    @endif
</div>
