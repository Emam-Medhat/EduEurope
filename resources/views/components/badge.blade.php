@props(['variant' => 'primary', 'icon' => null])

@php
$variants = [
    'primary' => 'badge-primary',
    'success' => 'badge-success',
    'warning' => 'badge-warning',
    'danger' => 'badge-danger',
    'neutral' => 'badge-neutral',
];
@endphp

<span {{ $attributes->merge(['class' => $variants[$variant] ?? 'badge-primary']) }}>
    @if($icon)<i data-lucide="{{ $icon }}" class="w-3 h-3"></i>@endif
    {{ $slot }}
</span>
