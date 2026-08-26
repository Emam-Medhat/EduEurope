@props([
    'university',
    'compact' => false,
    'comparable' => true,
])

@php
    $locale = app()->getLocale();
    $name = $locale === 'ar' && $university->name_ar
        ? $university->name_ar
        : $university->name_en;
    $cover = $university->cover_image
        ?: 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=800&h=500&fit=crop';
    $logo = $university->logo_url;
    $countryName = $locale === 'ar'
        ? ($university->country->name_ar ?? $university->country->name_en ?? '')
        : ($university->country->name_en ?? '');
@endphp

<article
    x-data="revealOnScroll()"
    :class="shown ? 'animate-fade-in-up' : 'opacity-0'"
    {{ $attributes->merge(['class' => 'card-interactive group relative overflow-hidden']) }}
>
    <a href="{{ route('universities.show', $university->slug) }}" class="block">
        <div class="relative aspect-[16/10] overflow-hidden">
            <img
                src="{{ $cover }}"
                alt="{{ $name }}"
                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                loading="lazy"
                decoding="async"
            />
            <div class="absolute inset-0 bg-gradient-to-t from-secondary-900/70 via-secondary-900/20 to-transparent"></div>

            @if($logo)
                <div class="absolute -bottom-6 start-4 h-14 w-14 overflow-hidden rounded-xl border-2 border-white bg-white shadow-lg">
                    <img src="{{ $logo }}" alt="" role="presentation" class="h-full w-full object-contain p-1" loading="lazy">
                </div>
            @endif

            @if($university->qs_ranking)
                <div class="absolute end-3 top-3">
                    <x-badge variant="primary">QS #{{ $university->qs_ranking }}</x-badge>
                </div>
            @endif
        </div>

        <div class="space-y-2 p-5 {{ $logo ? 'pt-8' : '' }}">
            <h3 class="line-clamp-2 text-base font-bold text-secondary-900 group-hover:text-primary-600 transition-colors">
                {{ $name }}
            </h3>
            <p class="flex items-center gap-1.5 text-sm text-secondary-500">
                @if($university->country?->flag_url)
                    <img src="{{ $university->country->flag_url }}" alt="" class="h-4 w-4 rounded-sm object-cover" loading="lazy">
                @endif
                {{ $university->city }}{{ $countryName ? ', ' . $countryName : '' }}
            </p>
            <div class="flex flex-wrap items-center gap-2 pt-1">
                @if($university->type)
                    <x-badge variant="neutral">{{ ucfirst($university->type) }}</x-badge>
                @endif
                @if(!$compact)
                    <span class="text-xs text-secondary-400">
                        {{ $university->scholarships_count ?? $university->scholarships()->count() }}
                        {{ $locale === 'ar' ? 'منحة' : 'scholarships' }}
                    </span>
                @endif
            </div>
        </div>
    </a>

    @if($comparable)
        <label class="absolute end-3 bottom-3 z-10 flex cursor-pointer items-center gap-2 rounded-xl bg-white/95 px-3 py-2 text-xs font-semibold text-secondary-700 shadow-md backdrop-blur hover:bg-primary-50 hover:text-primary-700">
            <input
                type="checkbox"
                class="rounded border-secondary-300 text-primary-600 focus:ring-primary-500"
                x-data
                :checked="$store.compare.has({{ $university->id }})"
                @change="
                    if ($event.target.checked) {
                        $store.compare.add({
                            id: {{ $university->id }},
                            name: @js($name),
                            slug: @js($university->slug),
                            image: @js($cover),
                        }, 'universities');
                    } else {
                        $store.compare.remove({{ $university->id }});
                    }
                "
            />
            {{ $locale === 'ar' ? 'قارن' : 'Compare' }}
        </label>
    @endif
</article>
