@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'error' => null,
    'placeholder' => null,
])

@php $id = $id ?? $name ?? 'select-' . uniqid(); @endphp

<div class="space-y-1.5">
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-semibold text-secondary-800">{{ $label }}</label>
    @endif
    <select
        id="{{ $id }}"
        @if($name) name="{{ $name }}" @endif
        {{ $attributes->merge([
            'class' => 'input-field appearance-none cursor-pointer' . ($error ? ' border-danger-600' : ''),
        ]) }}
    >
        @if($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        {{ $slot }}
    </select>
    @if($error)
        <p class="flex items-center gap-1.5 text-sm text-danger-600" role="alert">
            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
            {{ $error }}
        </p>
    @endif
</div>
