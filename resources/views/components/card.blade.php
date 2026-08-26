@props(['interactive' => false, 'padding' => true])

<div {{ $attributes->merge(['class' => ($interactive ? 'card-interactive' : 'card') . ($padding ? ' p-6' : '')]) }}>
    {{ $slot }}
</div>
