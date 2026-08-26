@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'type' => 'text',
    'error' => null,
    'hint' => null,
])

@php
$id = $id ?? $name ?? 'input-' . uniqid();
@endphp

<div {{ $attributes->only('class')->merge(['class' => 'space-y-1.5']) }}>
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-semibold text-secondary-800">{{ $label }}</label>
    @endif
    <input
        type="{{ $type }}"
        id="{{ $id }}"
        @if($name) name="{{ $name }}" @endif
        {{ $attributes->except('class')->merge([
            'class' => 'input-field' . ($error ? ' border-danger-600 focus:border-danger-600 focus:ring-danger-600/20' : ''),
        ]) }}
        @if($error) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
    />
    @if($error)
        <p id="{{ $id }}-error" class="flex items-center gap-1.5 text-sm text-danger-600" role="alert">
            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
            {{ $error }}
        </p>
    @elseif($hint)
        <p class="text-xs text-secondary-400">{{ $hint }}</p>
    @endif
</div>
