<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', \App\Helpers\TranslationHelper::translate('seo.default_title'))</title>
    <meta name="description" content="@yield('meta_description', \App\Helpers\TranslationHelper::translate('seo.default_description'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/focus@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>[x-cloak]{display:none!important}</style>
    @stack('head')
</head>
<body class="min-h-screen bg-surface text-secondary-700 antialiased {{ app()->getLocale() === 'ar' ? 'font-arabic' : 'font-sans' }}">
    @php $isAr = app()->getLocale() === 'ar'; @endphp

    <a href="#main-content" class="skip-link">{{ $isAr ? 'تخطي إلى المحتوى' : 'Skip to main content' }}</a>

    <div
        x-data="{
            isMenuOpen: false,
            isScrolled: false,
            isProfileOpen: false,
            isNotifOpen: false,
            unreadCount: {{ auth()->check() ? auth()->user()->unreadNotificationsCount() : 0 }},
            darkMode: localStorage.getItem('edugate_theme') === 'dark' || (!localStorage.getItem('edugate_theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
            toggleDark() {
                this.darkMode = !this.darkMode;
                localStorage.setItem('edugate_theme', this.darkMode ? 'dark' : 'light');
                document.documentElement.classList.toggle('dark', this.darkMode);
            }
        }"
        x-init="
            document.documentElement.classList.toggle('dark', darkMode);
            @auth
            setInterval(async () => {
                try {
                    const r = await fetch('{{ route('dashboard.notifications.read') }}'.replace('/read', '/count').catch?.() || '#');
                } catch(e) {}
            }, 60000);
            @endauth
        "
        @scroll.window="isScrolled = window.scrollY > 80"
        @keydown.escape.window="isMenuOpen = false; isProfileOpen = false; isNotifOpen = false"
    >
        {{-- Navbar --}}
        <header class="sticky top-0 z-50">
            <nav
                class="transition-all duration-300"
                :class="isScrolled ? 'bg-white/90 backdrop-blur-xl shadow-lg border-b border-secondary-100' : 'bg-transparent border-b border-transparent'"
                aria-label="{{ $isAr ? 'التنقل الرئيسي' : 'Main navigation' }}"
            >
                <div class="container-app px-4 sm:px-6">
                    <div class="flex h-20 items-center justify-between gap-4">
                        {{-- Logo --}}
                        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3 group">
                            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-primary-600 text-white shadow-brand transition group-hover:scale-105">
                                <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                            </div>
                            <div class="leading-tight">
                                <span class="block text-lg font-extrabold tracking-tight text-secondary-900">EduGate</span>
                                <span class="hidden text-[11px] font-medium text-primary-600 sm:block">
                                    {{ \App\Helpers\TranslationHelper::translate('home.subtitle') }}
                                </span>
                            </div>
                        </a>

                        {{-- Desktop links --}}
                        <div class="hidden items-center gap-1 lg:flex">
                            @php
                                $navLinks = [
                                    ['route' => 'scholarships.index', 'pattern' => 'scholarships*', 'key' => 'navbar.scholarships', 'icon' => 'award'],
                                    ['route' => 'universities.index', 'pattern' => 'universities*', 'key' => 'navbar.universities', 'icon' => 'building-2'],
                                    ['route' => 'countries.index', 'pattern' => 'countries*', 'key' => 'navbar.countries', 'icon' => 'globe'],
                                    ['route' => 'search', 'pattern' => 'search*', 'label' => $isAr ? 'البحث' : 'Search', 'icon' => 'search'],
                                    ['route' => 'compare', 'pattern' => 'compare*', 'label' => $isAr ? 'المقارنة' : 'Compare', 'icon' => 'git-compare'],
                                ];
                            @endphp
                            @foreach($navLinks as $link)
                                @php $active = request()->is($link['pattern']); @endphp
                                <a
                                    href="{{ Route::has($link['route']) ? route($link['route']) : '#' }}"
                                    class="{{ $active ? 'nav-link-active' : 'nav-link' }} inline-flex items-center gap-1.5"
                                    @if($active) aria-current="page" @endif
                                >
                                    {{ $link['label'] ?? \App\Helpers\TranslationHelper::translate($link['key']) }}
                                </a>
                            @endforeach
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            {{-- Dark mode --}}
                            <button type="button" @click="toggleDark()" class="btn-ghost !p-2.5" :aria-label="darkMode ? 'Light mode' : 'Dark mode'">
                                <i data-lucide="sun" class="h-5 w-5" x-show="darkMode"></i>
                                <i data-lucide="moon" class="h-5 w-5" x-show="!darkMode"></i>
                            </button>

                            {{-- Language --}}
                            <a
                                href="{{ route('lang.switch', $isAr ? 'en' : 'ar') }}"
                                class="btn-ghost !px-3 text-sm font-bold"
                                aria-label="{{ $isAr ? 'Switch to English' : 'التبديل للعربية' }}"
                            >
                                {{ $isAr ? 'EN' : 'ع' }}
                            </a>

                            @auth
                                {{-- Notifications --}}
                                <div class="relative" @click.away="isNotifOpen = false">
                                    <button
                                        type="button"
                                        @click="isNotifOpen = !isNotifOpen"
                                        class="btn-ghost relative !p-2.5"
                                        aria-label="{{ $isAr ? 'الإشعارات' : 'Notifications' }}"
                                    >
                                        <i
                                            data-lucide="bell"
                                            class="h-5 w-5"
                                            :class="unreadCount > 0 ? 'animate-bounce text-primary-600' : ''"
                                        ></i>
                                        <span
                                            x-show="unreadCount > 0"
                                            x-cloak
                                            class="absolute -end-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-danger-600 px-1 text-[10px] font-black text-white"
                                            x-text="unreadCount > 9 ? '9+' : unreadCount"
                                        ></span>
                                    </button>
                                    <div
                                        x-show="isNotifOpen"
                                        x-cloak
                                        x-transition
                                        class="absolute end-0 mt-2 w-80 overflow-hidden rounded-2xl border border-secondary-100 bg-white shadow-xl"
                                    >
                                        <div class="flex items-center justify-between border-b border-secondary-100 px-4 py-3">
                                            <span class="text-sm font-bold text-secondary-900">{{ $isAr ? 'الإشعارات' : 'Notifications' }}</span>
                                            <form method="POST" action="{{ route('dashboard.notifications.read') }}">
                                                @csrf
                                                <button type="submit" class="text-xs font-semibold text-primary-600 hover:underline">
                                                    {{ $isAr ? 'تحديد الكل كمقروء' : 'Mark all read' }}
                                                </button>
                                            </form>
                                        </div>
                                        <div class="max-h-72 overflow-y-auto">
                                            @forelse(auth()->user()->notifications()->latest()->take(5)->get() as $n)
                                                <div class="border-b border-secondary-50 px-4 py-3 {{ $n->read_at ? '' : 'bg-primary-50/50' }}">
                                                    <p class="text-sm font-semibold text-secondary-900">{{ $n->title }}</p>
                                                    <p class="mt-0.5 line-clamp-2 text-xs text-secondary-500">{{ $n->body }}</p>
                                                </div>
                                            @empty
                                                <p class="px-4 py-8 text-center text-sm text-secondary-400">
                                                    {{ $isAr ? 'لا توجد إشعارات' : 'No notifications yet' }}
                                                </p>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>

                                {{-- Profile --}}
                                <div class="relative" @click.away="isProfileOpen = false">
                                    <button type="button" @click="isProfileOpen = !isProfileOpen" class="flex items-center gap-2 rounded-xl p-1.5 hover:bg-secondary-50" aria-haspopup="true" :aria-expanded="isProfileOpen">
                                        <x-avatar :src="auth()->user()->avatar_url" :name="auth()->user()->name" size="sm" />
                                        <i data-lucide="chevron-down" class="hidden h-4 w-4 text-secondary-400 sm:block transition" :class="isProfileOpen && 'rotate-180'"></i>
                                    </button>
                                    <div x-show="isProfileOpen" x-cloak x-transition class="absolute end-0 mt-2 w-64 rounded-2xl border border-secondary-100 bg-white p-2 shadow-xl">
                                        <div class="mb-2 rounded-xl bg-primary-50 px-4 py-3">
                                            <p class="text-sm font-bold text-secondary-900">{{ auth()->user()->name }}</p>
                                            <p class="truncate text-xs text-secondary-500">{{ auth()->user()->email }}</p>
                                        </div>
                                        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold text-secondary-700 hover:bg-primary-50 hover:text-primary-700">
                                            <i data-lucide="layout-dashboard" class="h-4 w-4"></i>
                                            {{ $isAr ? 'لوحة التحكم' : 'Dashboard' }}
                                        </a>
                                        <a href="{{ route('dashboard.profile') }}" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold text-secondary-700 hover:bg-primary-50 hover:text-primary-700">
                                            <i data-lucide="user" class="h-4 w-4"></i>
                                            {{ \App\Helpers\TranslationHelper::translate('navbar.profile') }}
                                        </a>
                                        <a href="{{ route('pricing') }}" class="flex items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold text-secondary-700 hover:bg-primary-50 hover:text-primary-700">
                                            <i data-lucide="credit-card" class="h-4 w-4"></i>
                                            {{ $isAr ? 'الأسعار' : 'Pricing' }}
                                        </a>
                                        <div class="my-1 h-px bg-secondary-100"></div>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-4 py-2.5 text-sm font-semibold text-danger-600 hover:bg-danger-50">
                                                <i data-lucide="log-out" class="h-4 w-4"></i>
                                                {{ \App\Helpers\TranslationHelper::translate('navbar.sign_out') }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="hidden btn-ghost text-sm sm:inline-flex">
                                    {{ \App\Helpers\TranslationHelper::translate('auth.sign_in') }}
                                </a>
                                <x-btn-primary href="{{ route('register') }}" size="sm" class="hidden sm:inline-flex">
                                    {{ $isAr ? 'ابدأ مجاناً' : 'Start free' }}
                                </x-btn-primary>
                            @endauth

                            <button type="button" @click="isMenuOpen = true" class="btn-ghost !p-2.5 lg:hidden" aria-label="{{ $isAr ? 'فتح القائمة' : 'Open menu' }}">
                                <i data-lucide="menu" class="h-6 w-6"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </nav>

            {{-- Mobile drawer --}}
            <div
                x-show="isMenuOpen"
                x-cloak
                class="fixed inset-0 z-[110] lg:hidden"
                role="dialog"
                aria-modal="true"
                aria-label="{{ $isAr ? 'قائمة الجوال' : 'Mobile menu' }}"
            >
                <div x-show="isMenuOpen" x-transition.opacity class="absolute inset-0 bg-secondary-900/50" @click="isMenuOpen = false"></div>
                <div
                    x-show="isMenuOpen"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="{{ $isAr ? 'translate-x-full' : '-translate-x-full' }}"
                    x-transition:enter-end="translate-x-0"
                    x-transition:leave="transition ease-in duration-200"
                    x-transition:leave-start="translate-x-0"
                    x-transition:leave-end="{{ $isAr ? 'translate-x-full' : '-translate-x-full' }}"
                    class="absolute inset-y-0 {{ $isAr ? 'end-0' : 'start-0' }} flex w-[min(100%,20rem)] flex-col bg-white shadow-2xl"
                >
                    <div class="flex items-center justify-between border-b border-secondary-100 p-5">
                        <span class="text-lg font-extrabold text-secondary-900">EduGate</span>
                        <button type="button" @click="isMenuOpen = false" class="btn-ghost !p-2" aria-label="Close">
                            <i data-lucide="x" class="h-5 w-5"></i>
                        </button>
                    </div>
                    <div class="flex-1 space-y-1 overflow-y-auto p-4">
                        @foreach($navLinks as $link)
                            <a href="{{ Route::has($link['route']) ? route($link['route']) : '#' }}" class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-base font-semibold text-secondary-700 hover:bg-primary-50 hover:text-primary-700 {{ request()->is($link['pattern']) ? 'bg-primary-50 text-primary-700' : '' }}">
                                <i data-lucide="{{ $link['icon'] }}" class="h-5 w-5"></i>
                                {{ $link['label'] ?? \App\Helpers\TranslationHelper::translate($link['key']) }}
                            </a>
                        @endforeach
                        <a href="{{ route('pricing') }}" class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-base font-semibold text-secondary-700 hover:bg-primary-50 hover:text-primary-700">
                            <i data-lucide="credit-card" class="h-5 w-5"></i>
                            {{ $isAr ? 'الأسعار' : 'Pricing' }}
                        </a>
                        <a href="{{ route('about') }}" class="flex items-center gap-3 rounded-xl px-4 py-3.5 text-base font-semibold text-secondary-700 hover:bg-primary-50 hover:text-primary-700">
                            <i data-lucide="info" class="h-5 w-5"></i>
                            {{ \App\Helpers\TranslationHelper::translate('navbar.about') }}
                        </a>
                    </div>
                    <div class="space-y-2 border-t border-secondary-100 p-4">
                        @guest
                            <x-btn-primary href="{{ route('register') }}" class="w-full">{{ \App\Helpers\TranslationHelper::translate('navbar.get_started_free') }}</x-btn-primary>
                            <x-btn-secondary href="{{ route('login') }}" class="w-full">{{ \App\Helpers\TranslationHelper::translate('auth.sign_in') }}</x-btn-secondary>
                        @else
                            <x-btn-primary href="{{ route('dashboard') }}" class="w-full">{{ $isAr ? 'لوحة التحكم' : 'Dashboard' }}</x-btn-primary>
                        @endguest
                    </div>
                </div>
            </div>
        </header>

        <main id="main-content" class="relative min-h-[60vh] animate-page-enter">
            @if(session('success'))
                <div class="container-app px-4 pt-4 sm:px-6">
                    <x-alert type="success" dismissible>{{ session('success') }}</x-alert>
                </div>
            @endif
            @if(session('error'))
                <div class="container-app px-4 pt-4 sm:px-6">
                    <x-alert type="error" dismissible>{{ session('error') }}</x-alert>
                </div>
            @endif
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="mt-auto border-t border-secondary-200 bg-secondary-900 text-secondary-300">
            <div class="container-app px-4 py-16 sm:px-6">
                <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <div class="mb-4 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-600 text-white">
                                <i data-lucide="graduation-cap" class="h-5 w-5"></i>
                            </div>
                            <span class="text-lg font-extrabold text-white">EduGate</span>
                        </div>
                        <p class="text-sm leading-relaxed text-secondary-400">
                            {{ \App\Helpers\TranslationHelper::translate('footer.description') }}
                        </p>
                        <div class="mt-6 flex gap-3">
                            <a href="#" class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary-800 text-secondary-400 hover:bg-primary-600 hover:text-white transition" aria-label="Twitter">
                                <i data-lucide="twitter" class="h-4 w-4"></i>
                            </a>
                            <a href="#" class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary-800 text-secondary-400 hover:bg-primary-600 hover:text-white transition" aria-label="LinkedIn">
                                <i data-lucide="linkedin" class="h-4 w-4"></i>
                            </a>
                            <a href="#" class="flex h-10 w-10 items-center justify-center rounded-xl bg-secondary-800 text-secondary-400 hover:bg-primary-600 hover:text-white transition" aria-label="GitHub">
                                <i data-lucide="github" class="h-4 w-4"></i>
                            </a>
                        </div>
                    </div>

                    <div>
                        <h4 class="mb-4 text-sm font-bold uppercase tracking-wider text-white">{{ \App\Helpers\TranslationHelper::translate('footer.platform') }}</h4>
                        <ul class="space-y-3 text-sm">
                            <li><a href="{{ route('scholarships.index') }}" class="hover:text-primary-400 transition">{{ \App\Helpers\TranslationHelper::translate('navbar.scholarships') }}</a></li>
                            <li><a href="{{ route('universities.index') }}" class="hover:text-primary-400 transition">{{ \App\Helpers\TranslationHelper::translate('navbar.universities') }}</a></li>
                            <li><a href="{{ route('countries.index') }}" class="hover:text-primary-400 transition">{{ \App\Helpers\TranslationHelper::translate('navbar.countries') }}</a></li>
                            <li><a href="{{ route('compare') }}" class="hover:text-primary-400 transition">{{ $isAr ? 'المقارنة' : 'Compare' }}</a></li>
                            <li><a href="{{ route('pricing') }}" class="hover:text-primary-400 transition">{{ $isAr ? 'الأسعار' : 'Pricing' }}</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="mb-4 text-sm font-bold uppercase tracking-wider text-white">{{ \App\Helpers\TranslationHelper::translate('footer.company') }}</h4>
                        <ul class="space-y-3 text-sm">
                            <li><a href="{{ route('about') }}" class="hover:text-primary-400 transition">{{ \App\Helpers\TranslationHelper::translate('footer.about') }}</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-primary-400 transition">{{ \App\Helpers\TranslationHelper::translate('footer.contact') }}</a></li>
                            <li><a href="#" class="hover:text-primary-400 transition">{{ \App\Helpers\TranslationHelper::translate('footer.privacy_policy') }}</a></li>
                            <li><a href="#" class="hover:text-primary-400 transition">{{ \App\Helpers\TranslationHelper::translate('footer.terms_of_service') }}</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="mb-4 text-sm font-bold uppercase tracking-wider text-white">{{ \App\Helpers\TranslationHelper::translate('footer.stay_updated') }}</h4>
                        <p class="mb-4 text-sm text-secondary-400">{{ \App\Helpers\TranslationHelper::translate('footer.newsletter_description') }}</p>
                        <form class="flex gap-2" onsubmit="event.preventDefault(); $store.toast.show('{{ $isAr ? 'شكراً لاشتراكك!' : 'Thanks for subscribing!' }}')">
                            <label for="footer-email" class="sr-only">Email</label>
                            <input id="footer-email" type="email" required placeholder="{{ \App\Helpers\TranslationHelper::translate('footer.email_placeholder') }}" class="input-field !bg-secondary-800 !border-secondary-700 !text-white placeholder:!text-secondary-500" />
                            <button type="submit" class="btn-primary !px-4" aria-label="Subscribe">
                                <i data-lucide="send" class="h-4 w-4"></i>
                            </button>
                        </form>
                        <div class="mt-6 flex gap-2">
                            <a href="{{ route('lang.switch', 'en') }}" class="rounded-lg px-3 py-1.5 text-xs font-bold {{ !$isAr ? 'bg-primary-600 text-white' : 'bg-secondary-800 text-secondary-400' }}">EN</a>
                            <a href="{{ route('lang.switch', 'ar') }}" class="rounded-lg px-3 py-1.5 text-xs font-bold {{ $isAr ? 'bg-primary-600 text-white' : 'bg-secondary-800 text-secondary-400' }}">ع</a>
                        </div>
                    </div>
                </div>

                <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-secondary-800 pt-8 sm:flex-row">
                    <p class="text-sm text-secondary-500">{{ \App\Helpers\TranslationHelper::translate('footer.copyright') }}</p>
                    <p class="text-xs text-secondary-600">EduGate · {{ $isAr ? 'منصة المنح الدراسية' : 'Scholarship Platform' }}</p>
                </div>
            </div>
        </footer>

        <x-toast />
        <x-compare-bar />
    </div>

    <script>document.addEventListener('DOMContentLoaded', () => lucide.createIcons());</script>
    @stack('scripts')
</body>
</html>
