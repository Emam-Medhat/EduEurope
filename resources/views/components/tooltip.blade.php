@props(['text' => '', 'position' => 'top'])

@php
$pos = [
    'top' => 'bottom-full left-1/2 -translate-x-1/2 mb-2',
    'bottom' => 'top-full left-1/2 -translate-x-1/2 mt-2',
    'left' => 'right-full top-1/2 -translate-y-1/2 me-2',
    'right' => 'left-full top-1/2 -translate-y-1/2 ms-2',
];
@endphp

<span x-data="{ show: false }" class="relative inline-flex" @mouseenter="show = true" @mouseleave="show = false" @focusin="show = true" @focusout="show = false">
    {{ $slot }}
    <span
        x-show="show"
        x-cloak
        x-transition.opacity
        class="pointer-events-none absolute {{ $pos[$position] ?? $pos['top'] }} z-50 whitespace-nowrap rounded-lg bg-secondary-900 px-2.5 py-1.5 text-xs font-medium text-white shadow-lg"
        role="tooltip"
    >
        {{ $text }}
    </span>
</span>
