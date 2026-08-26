@props(['country'])

@php
    $locale = app()->getLocale();
    $name = $locale === 'ar' && $country->name_ar
        ? $country->name_ar
        : $country->name_en;
    $cover = $country->cover_image
        ?: 'https://images.unsplash.com/photo-1467269204594-9661b134dd2b?w=800&h=500&fit=crop';
    $uniCount = $country->universities_count ?? $country->universities()->count();
    $schCount = $country->scholarships_count ?? $country->scholarships()->count();
    $maxOpps = 50;
    $oppPct = min(100, (int) (($schCount / max($maxOpps, 1)) * 100));
@endphp

<a
    href="{{ route('countries.show', $country->slug) }}"
    x-data="revealOnScroll()"
    :class="shown ? 'animate-fade-in-up' : 'opacity-0'"
    {{ $attributes->merge(['class' => 'group relative block aspect-[4/3] overflow-hidden rounded-2xl shadow-md transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl']) }}
>
    <img
        src="{{ $cover }}"
        alt="{{ $name }}"
        class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-110"
        loading="lazy"
        decoding="async"
    />
    <div class="absolute inset-0 bg-gradient-to-t from-secondary-950/90 via-secondary-900/40 to-transparent"></div>

    <div class="absolute inset-0 flex flex-col justify-end p-5 text-white">
        <div class="mb-3 flex items-center gap-2">
            @if($country->flag_url)
                <img src="{{ $country->flag_url }}" alt="" role="presentation" class="h-6 w-8 rounded object-cover shadow" loading="lazy">
            @endif
            @if($country->region)
                <span class="text-xs font-medium text-white/70">{{ $country->region }}</span>
            @endif
        </div>
        <h3 class="text-xl font-bold">{{ $name }}</h3>
        <div class="mt-2 flex gap-4 text-xs text-white/80">
            <span>{{ $uniCount }} {{ $locale === 'ar' ? 'جامعة' : 'universities' }}</span>
            <span>{{ $schCount }} {{ $locale === 'ar' ? 'منحة' : 'scholarships' }}</span>
        </div>
        <div class="mt-3">
            <div class="mb-1 flex justify-between text-[10px] font-semibold uppercase tracking-wider text-white/60">
                <span>{{ $locale === 'ar' ? 'الفرص' : 'Opportunities' }}</span>
                <span>{{ $oppPct }}%</span>
            </div>
            <div class="h-1.5 overflow-hidden rounded-full bg-white/20">
                <div class="h-full rounded-full bg-primary-500 transition-all duration-500" style="width: {{ $oppPct }}%"></div>
            </div>
        </div>
    </div>
</a>
