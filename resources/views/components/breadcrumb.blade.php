@props([
    'items' => [],
])

@if(count($items) > 0)
<nav aria-label="Breadcrumb" class="mb-6">
    <ol class="flex flex-wrap items-center gap-2 text-sm text-secondary-500" itemscope itemtype="https://schema.org/BreadcrumbList">
        @foreach($items as $index => $item)
            <li class="flex items-center gap-2" itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                @if($index > 0)
                    <i data-lucide="chevron-right" class="h-3.5 w-3.5 text-secondary-300 rtl:rotate-180"></i>
                @endif
                @if(!empty($item['url']) && !$loop->last)
                    <a href="{{ $item['url'] }}" class="hover:text-primary-600 transition-colors" itemprop="item">
                        <span itemprop="name">{{ $item['label'] }}</span>
                    </a>
                @else
                    <span class="font-semibold text-secondary-800" itemprop="name">{{ $item['label'] }}</span>
                    <meta itemprop="item" content="{{ url()->current() }}">
                @endif
                <meta itemprop="position" content="{{ $index + 1 }}">
            </li>
        @endforeach
    </ol>
</nav>
@endif
