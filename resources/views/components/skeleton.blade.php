@props([
    'variant' => 'card',
    'count' => 1,
])

@for($i = 0; $i < $count; $i++)
    @if($variant === 'card')
        <div {{ $attributes->merge(['class' => 'card p-5 space-y-4']) }} aria-hidden="true">
            <div class="skeleton h-40 w-full"></div>
            <div class="skeleton h-4 w-3/4"></div>
            <div class="skeleton h-3 w-1/2"></div>
            <div class="flex gap-2">
                <div class="skeleton h-6 w-16"></div>
                <div class="skeleton h-6 w-20"></div>
            </div>
        </div>
    @elseif($variant === 'list')
        <div class="card flex gap-4 p-4" aria-hidden="true">
            <div class="skeleton h-20 w-28 shrink-0"></div>
            <div class="flex-1 space-y-3">
                <div class="skeleton h-4 w-2/3"></div>
                <div class="skeleton h-3 w-1/2"></div>
                <div class="skeleton h-3 w-1/3"></div>
            </div>
        </div>
    @elseif($variant === 'stat')
        <div class="card p-6 space-y-3" aria-hidden="true">
            <div class="skeleton h-8 w-16"></div>
            <div class="skeleton h-3 w-24"></div>
        </div>
    @else
        <div class="skeleton h-4 w-full" aria-hidden="true"></div>
    @endif
@endfor
