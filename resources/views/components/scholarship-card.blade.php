@props([
    'scholarship',
    'compact' => false,
    'saved' => false,
])

@php
    $locale = app()->getLocale();
    $title = $locale === 'ar' && $scholarship->title_ar
        ? $scholarship->title_ar
        : $scholarship->title;
    $deadline = $scholarship->application_deadline ?? $scholarship->deadline_date ?? null;
    $daysLeft = $deadline ? now()->diffInDays(\Carbon\Carbon::parse($deadline), false) : null;
    $isUrgent = $daysLeft !== null && $daysLeft >= 0 && $daysLeft < 30;
    $funding = $scholarship->funding_type ?? 'partial';
    $fundingVariant = match(strtolower($funding)) {
        'full', 'fully_funded', 'كاملة' => 'success',
        'partial', 'جزئية' => 'warning',
        default => 'neutral',
    };
    $image = $scholarship->image_url
        ?: ($scholarship->university->cover_image ?? null)
        ?: 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&h=400&fit=crop';
@endphp

<article
    x-data="revealOnScroll()"
    :class="shown ? 'animate-fade-in-up' : 'opacity-0'"
    {{ $attributes->merge(['class' => 'card-interactive group relative overflow-hidden ' . ($compact ? 'p-4' : '')]) }}
>
    <a href="{{ route('scholarships.show', $scholarship->slug) }}" class="block">
        @unless($compact)
            <div class="relative aspect-[16/10] overflow-hidden">
                <img
                    src="{{ $image }}"
                    alt="{{ $title }}"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                    loading="lazy"
                    decoding="async"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-secondary-900/60 via-transparent to-transparent"></div>
                <div class="absolute start-3 top-3 flex flex-wrap gap-2">
                    <x-badge :variant="$fundingVariant">{{ ucfirst(str_replace('_', ' ', $funding)) }}</x-badge>
                    @if($isUrgent)
                        <x-badge variant="danger" icon="clock">
                            {{ $locale === 'ar' ? 'ينتهي قريباً' : 'Closing soon' }}
                        </x-badge>
                    @endif
                </div>
            </div>
        @endunless

        <div class="{{ $compact ? '' : 'p-5' }} space-y-3">
            <div>
                <h3 class="line-clamp-2 text-base font-bold text-secondary-900 group-hover:text-primary-600 transition-colors">
                    {{ $title }}
                </h3>
                <p class="mt-1 text-sm text-secondary-500">
                    {{ $scholarship->provider_name ?? $scholarship->university?->name_en ?? '—' }}
                </p>
            </div>

            <div class="flex flex-wrap gap-1.5">
                @if($scholarship->covers_tuition)
                    <span class="badge-neutral">{{ $locale === 'ar' ? 'رسوم' : 'Tuition' }}</span>
                @endif
                @if($scholarship->covers_living)
                    <span class="badge-neutral">{{ $locale === 'ar' ? 'معيشة' : 'Living' }}</span>
                @endif
                @if($scholarship->covers_airfare)
                    <span class="badge-neutral">{{ $locale === 'ar' ? 'طيران' : 'Airfare' }}</span>
                @endif
                @if($scholarship->covers_health_insurance)
                    <span class="badge-neutral">{{ $locale === 'ar' ? 'تأمين' : 'Insurance' }}</span>
                @endif
            </div>

            @if($deadline)
                <div class="flex items-center gap-2 text-xs font-medium {{ $isUrgent ? 'text-danger-600' : 'text-secondary-500' }}">
                    <i data-lucide="calendar" class="h-3.5 w-3.5"></i>
                    <span>{{ \Carbon\Carbon::parse($deadline)->format('M d, Y') }}</span>
                    @if($daysLeft !== null && $daysLeft >= 0)
                        <span>· {{ (int) $daysLeft }} {{ $locale === 'ar' ? 'يوم' : 'days left' }}</span>
                    @endif
                </div>
            @endif
        </div>
    </a>

    @auth
        <button
            type="button"
            class="absolute end-3 top-3 z-10 flex h-10 w-10 items-center justify-center rounded-xl bg-white/90 shadow-md backdrop-blur transition hover:bg-white"
            x-data="{ saved: {{ $saved || (auth()->check() && auth()->user()->hasSavedScholarship($scholarship->id) ? 'true' : 'false') }}, loading: false }"
            @click.prevent="
                loading = true;
                const was = saved;
                saved = !saved;
                $el.querySelector('i')?.classList.add('animate-bookmark-pop');
                fetch('{{ route('dashboard.scholarships.toggle-save', $scholarship->id) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    }
                }).then(r => r.json()).then(d => {
                    saved = d.saved ?? saved;
                    $store.toast.show(saved ? '{{ $locale === 'ar' ? 'تم الحفظ' : 'Saved' }}' : '{{ $locale === 'ar' ? 'تم الإلغاء' : 'Removed' }}');
                }).catch(() => { saved = was; }).finally(() => loading = false);
            "
            :aria-label="saved ? 'Unsave' : 'Save scholarship'"
        >
            <i data-lucide="bookmark" class="h-4 w-4 transition-colors" :class="saved ? 'fill-primary-600 text-primary-600' : 'text-secondary-400'"></i>
        </button>
    @endauth
</article>
