@props([
    'src' => null,
    'name' => 'User',
    'size' => 'md',
])

@php
$sizes = [
    'sm' => 'w-8 h-8 text-xs',
    'md' => 'w-10 h-10 text-sm',
    'lg' => 'w-14 h-14 text-base',
    'xl' => 'w-20 h-20 text-xl',
];
$initials = collect(explode(' ', $name))->take(2)->map(fn($p) => mb_substr($p, 0, 1))->join('');
$avatar = $src ?: 'https://ui-avatars.com/api/?name=' . urlencode($name) . '&background=EA580C&color=fff';
@endphp

<div {{ $attributes->merge(['class' => ($sizes[$size] ?? $sizes['md']) . ' relative overflow-hidden rounded-xl bg-primary-100 ring-2 ring-white']) }}>
    <img
        src="{{ $avatar }}"
        alt="{{ $name }}"
        class="h-full w-full object-cover"
        loading="lazy"
        decoding="async"
        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'"
    />
    <span class="hidden h-full w-full items-center justify-center bg-primary-600 font-bold text-white">{{ $initials }}</span>
</div>
