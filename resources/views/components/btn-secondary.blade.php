@props([
    'type' => 'button',
    'href' => null,
    'size' => 'md',
    'loading' => false,
    'icon' => null,
])

@php
$sizes = [
    'sm' => 'px-4 py-2 text-sm',
    'md' => 'px-6 py-2.5 text-sm',
    'lg' => 'px-8 py-3.5 text-base',
];
$classes = 'btn-secondary ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)<i data-lucide="{{ $icon }}" class="w-4 h-4"></i>@endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes, 'disabled' => $loading]) }}>
        @if($loading)
            <i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i>
        @elseif($icon)
            <i data-lucide="{{ $icon }}" class="w-4 h-4"></i>
        @endif
        {{ $slot }}
    </button>
@endif
