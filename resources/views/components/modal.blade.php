@props([
    'name' => 'modal',
    'title' => '',
    'size' => 'md',
])

@php
$sizes = [
    'sm' => 'max-w-md',
    'md' => 'max-w-lg',
    'lg' => 'max-w-2xl',
    'xl' => 'max-w-4xl',
];
@endphp

<div
    x-data="{ open: false }"
    x-on:open-modal.window="if ($event.detail === '{{ $name }}') open = true"
    x-on:close-modal.window="if ($event.detail === '{{ $name }}') open = false"
    x-on:keydown.escape.window="open = false"
    {{ $attributes }}
>
    <template x-teleport="body">
        <div
            x-show="open"
            x-cloak
            class="fixed inset-0 z-[150] flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modal-title-{{ $name }}"
        >
            <div
                x-show="open"
                x-transition.opacity
                class="absolute inset-0 bg-secondary-900/60 backdrop-blur-sm"
                @click="open = false"
            ></div>

            <div
                x-show="open"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                class="relative w-full {{ $sizes[$size] ?? $sizes['md'] }} rounded-2xl bg-white shadow-2xl"
                @click.stop
                x-trap.noscroll="open"
            >
                <div class="flex items-center justify-between border-b border-secondary-100 px-6 py-4">
                    <h2 id="modal-title-{{ $name }}" class="text-lg font-bold text-secondary-900">{{ $title }}</h2>
                    <button type="button" @click="open = false" class="btn-ghost !min-w-10 !p-2" aria-label="Close">
                        <i data-lucide="x" class="w-5 h-5"></i>
                    </button>
                </div>
                <div class="px-6 py-5">
                    {{ $slot }}
                </div>
                @isset($footer)
                    <div class="flex justify-end gap-3 border-t border-secondary-100 px-6 py-4">
                        {{ $footer }}
                    </div>
                @endisset
            </div>
        </div>
    </template>
</div>
