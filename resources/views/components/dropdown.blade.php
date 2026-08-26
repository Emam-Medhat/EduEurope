@props(['align' => 'right'])

@php
$alignClass = $align === 'left' ? 'start-0' : 'end-0';
@endphp

<div
    x-data="{ open: false }"
    @click.away="open = false"
    @keydown.escape.window="open = false"
    class="relative inline-block"
    {{ $attributes }}
>
    <div @click="open = !open" class="cursor-pointer">
        {{ $trigger }}
    </div>

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 scale-95 translate-y-1"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute {{ $alignClass }} z-50 mt-2 min-w-[12rem] rounded-2xl border border-secondary-100 bg-white p-2 shadow-xl"
        role="menu"
    >
        {{ $slot }}
    </div>
</div>
