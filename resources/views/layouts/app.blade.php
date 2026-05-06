<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ \App\Helpers\TranslationHelper::translate('seo.default_title') }}</title>
    <meta name="description" content="{{ \App\Helpers\TranslationHelper::translate('seo.default_description') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    @if(app()->getLocale() === 'ar')
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;900&display=swap" rel="stylesheet">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @endif

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        @keyframes fade-in {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .animate-fade-in {
            animation: fade-in 0.2s ease-out forwards;
        }
        
        /* RTL Support */
        [dir="rtl"] {
            font-family: 'Cairo', sans-serif;
        }
        [dir="ltr"] {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="min-h-screen bg-white font-sans text-gray-700 selection:bg-orange-100 selection:text-orange-700 antialiased {{ app()->getLocale() === 'ar' ? 'font-cairo' : 'font-inter' }}">
    <div x-data="{ isMenuOpen: false, isSearchFocused: false, isScrolled: false, isProfileOpen: false }" 
         @scroll.window="isScrolled = window.scrollY > 10">
        
        <!-- Navbar -->
        <nav 
            class="sticky top-0 z-[100] transition-all duration-300"
            :class="isScrolled ? 'bg-white/90 backdrop-blur-xl border-b border-gray-100 shadow-lg' : 'bg-transparent border-b border-transparent'"
        >
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex justify-between items-center h-20">
                    <!-- Logo -->
                    <a href="/" class="flex items-center gap-3 shrink-0">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-600 to-amber-600 rounded-2xl flex items-center justify-center text-white shadow-xl">
                            <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <span class="text-xl font-bold text-gray-900">EduEurope</span>
                            <div class="text-xs text-orange-600 font-medium">{{ \App\Helpers\TranslationHelper::translate('home.subtitle') }}</div>
                        </div>
                    </a>
                    
                    <!-- Desktop Nav -->
                    <div class="hidden lg:flex items-center gap-1">
                        <a href="/countries" 
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('countries*') ? 'text-white bg-gradient-to-r from-orange-600 to-amber-600 shadow-lg' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50' }} transition-all duration-300">
                            {{ \App\Helpers\TranslationHelper::translate('navbar.countries') }}
                        </a>
                        <a href="/universities" 
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('universities*') ? 'text-white bg-gradient-to-r from-orange-600 to-amber-600 shadow-lg' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50' }} transition-all duration-300">
                            {{ \App\Helpers\TranslationHelper::translate('navbar.universities') }}
                        </a>
                        <a href="/scholarships" 
                           class="px-5 py-2.5 rounded-xl text-sm font-semibold {{ request()->is('scholarships*') ? 'text-white bg-gradient-to-r from-orange-600 to-amber-600 shadow-lg' : 'text-gray-600 hover:text-orange-600 hover:bg-orange-50' }} transition-all duration-300">
                            {{ \App\Helpers\TranslationHelper::translate('navbar.scholarships') }}
                        </a>
                    </div>

                    <!-- Actions & Auth -->
                    <div class="flex items-center gap-3">
                        <button @click="isSearchFocused = !isSearchFocused" class="p-3 text-gray-500 hover:text-orange-600 hover:bg-orange-50 rounded-xl transition-all duration-300">
                            <i data-lucide="search" class="w-5 h-5"></i>
                        </button>

                        <!-- Language Switcher -->
                        <div class="relative" @click.away="isLangOpen = false" x-data="{ isLangOpen: false }">
                            <button @click="isLangOpen = !isLangOpen" class="flex items-center gap-2 px-3 py-2 text-sm font-semibold text-gray-600 hover:text-orange-600 hover:bg-orange-50 rounded-xl transition-all duration-300">
                                <span class="text-lg">{{ app()->getLocale() === 'ar' ? '🇸🇦' : '🇬🇧' }}</span>
                                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform" :class="isLangOpen ? 'rotate-180' : ''"></i>
                            </button>
                            
                            <div x-show="isLangOpen" x-transition class="absolute top-full right-0 mt-2 w-32 bg-white rounded-xl border border-gray-100 shadow-xl overflow-hidden">
                                <a href="?locale=en" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 text-sm font-semibold text-gray-700 hover:text-orange-600 transition-colors {{ app()->getLocale() === 'en' ? 'bg-orange-50 text-orange-600' : '' }}">
                                    <span class="text-lg">🇬🇧</span>
                                    {{ \App\Helpers\TranslationHelper::translate('navbar.english') }}
                                </a>
                                <a href="?locale=ar" class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 text-sm font-semibold text-gray-700 hover:text-orange-600 transition-colors {{ app()->getLocale() === 'ar' ? 'bg-orange-50 text-orange-600' : '' }}">
                                    <span class="text-lg">🇸🇦</span>
                                    {{ \App\Helpers\TranslationHelper::translate('navbar.arabic') }}
                                </a>
                            </div>
                        </div>

                        <div class="h-6 w-px bg-gray-200 hidden sm:block"></div>
                        
                        @auth
                            <div class="relative" @click.away="isProfileOpen = false">
                                <button @click="isProfileOpen = !isProfileOpen" class="flex items-center gap-3 p-2 rounded-xl hover:bg-gray-50 transition-all">
                                    <div class="w-10 h-10 rounded-xl overflow-hidden bg-gradient-to-br from-orange-500 to-amber-500 p-0.5">
                                        <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name) }}" class="w-full h-full object-cover rounded-[10px]" />
                                    </div>
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-gray-400 transition-transform" :class="isProfileOpen ? 'rotate-180' : ''"></i>
                                </button>

                                <div x-show="isProfileOpen" x-transition class="absolute top-full right-0 mt-3 w-64 bg-white rounded-2xl border border-gray-100 shadow-2xl p-2">
                                    <div class="px-4 py-3 mb-2 bg-gradient-to-r from-orange-50 to-amber-50 rounded-xl">
                                        <p class="text-sm font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                                        <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                                    </div>
                                    <a href="/profile" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 text-sm font-semibold text-gray-700 hover:text-orange-600 transition-colors">
                                        <i data-lucide="user" class="w-5 h-5"></i>
                                        {{ \App\Helpers\TranslationHelper::translate('navbar.profile') }}
                                    </a>
                                    @if(auth()->user()->is_admin)
                                        <a href="/admin" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-gray-50 text-sm font-semibold text-gray-700 hover:text-orange-600 transition-colors">
                                            <i data-lucide="settings" class="w-5 h-5"></i>
                                            {{ \App\Helpers\TranslationHelper::translate('navbar.admin') }}
                                        </a>
                                    @endif
                                    <div class="h-px bg-gray-100 my-2"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-50 text-sm font-semibold text-red-600 hover:text-red-700 transition-colors text-left">
                                            <i data-lucide="log-out" class="w-5 h-5"></i>
                                            {{ \App\Helpers\TranslationHelper::translate('navbar.sign_out') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center gap-3">
                                <a href="/login" class="px-5 py-2.5 text-sm font-semibold text-gray-600 hover:text-orange-600 transition-colors">{{ \App\Helpers\TranslationHelper::translate('auth.sign_in') }}</a>
                                <a href="/register" class="px-6 py-2.5 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-xl text-sm font-semibold hover:shadow-xl hover:scale-105 transition-all duration-300">
                                    {{ \App\Helpers\TranslationHelper::translate('navbar.get_started') }}
                                </a>
                            </div>
                        @endauth

                        <button @click="isMenuOpen = !isMenuOpen" class="lg:hidden p-3 text-gray-500 hover:bg-gray-50 rounded-xl transition-all">
                            <i data-lucide="menu" x-show="!isMenuOpen" class="w-6 h-6"></i>
                            <i data-lucide="x" x-show="isMenuOpen" class="w-6 h-6"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Search Overlay -->
          
            <!-- Mobile Nav -->
            <div x-show="isMenuOpen" x-transition class="fixed inset-0 z-[110] bg-white lg:hidden flex flex-col">
                <div class="flex justify-between items-center p-6 border-b border-gray-100">
                    <a href="/" class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-orange-600 to-amber-600 rounded-2xl flex items-center justify-center text-white shadow-xl">
                            <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <span class="text-xl font-bold text-gray-900">EduEurope</span>
                            <div class="text-xs text-orange-600 font-medium">Study in Europe</div>
                        </div>
                    </a>
                    <button @click="isMenuOpen = false" class="p-3 text-gray-500 hover:bg-gray-50 rounded-xl">
                        <i data-lucide="x" class="w-6 h-6"></i>
                    </button>
                </div>
                
                <div class="p-6 space-y-2 flex-1 overflow-auto">
                    <a href="/countries" class="flex items-center px-5 py-4 rounded-2xl text-lg font-semibold text-gray-700 hover:bg-gradient-to-r hover:from-orange-50 hover:to-amber-50 hover:text-orange-600 transition-all">
                        {{ \App\Helpers\TranslationHelper::translate('navbar.countries') }}
                    </a>
                    <a href="/universities" class="flex items-center px-5 py-4 rounded-2xl text-lg font-semibold text-gray-700 hover:bg-gradient-to-r hover:from-orange-50 hover:to-amber-50 hover:text-orange-600 transition-all">
                        {{ \App\Helpers\TranslationHelper::translate('navbar.universities') }}
                    </a>
                    <a href="/scholarships" class="flex items-center px-5 py-4 rounded-2xl text-lg font-semibold text-gray-700 hover:bg-gradient-to-r hover:from-orange-50 hover:to-amber-50 hover:text-orange-600 transition-all">
                        {{ \App\Helpers\TranslationHelper::translate('navbar.scholarships') }}
                    </a>
                </div>

                <div class="p-6 border-t border-gray-100 bg-gradient-to-t from-orange-50/50 to-white">
                    @guest
                        <a href="/register" class="w-full py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-bold text-center shadow-xl mb-3 block hover:shadow-2xl transition-all">{{ \App\Helpers\TranslationHelper::translate('navbar.get_started_free') }}</a>
                        <a href="/login" class="w-full py-4 bg-gray-100 text-gray-700 rounded-2xl font-bold text-center block hover:bg-gray-200 transition-all">{{ \App\Helpers\TranslationHelper::translate('auth.sign_in') }}</a>
                    @else
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full py-4 bg-gray-100 text-gray-700 rounded-2xl font-bold text-center hover:bg-gray-200 transition-all">{{ \App\Helpers\TranslationHelper::translate('navbar.sign_out') }}</button>
                        </form>
                    @endguest
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main class="relative">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-white border-t border-neutral-200 pt-16 pb-8">
            <div class="max-w-7xl mx-auto px-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                    <div class="md:col-span-1">
                        <a href="/" class="flex items-center gap-2 mb-4">
                            <div class="w-8 h-8 bg-primary rounded-lg flex items-center justify-center text-white">
                                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                            </div>
                            <span class="text-base font-semibold tracking-tight text-neutral-900">EduEurope</span>
                        </a>
                        <p class="text-neutral-500 text-sm leading-relaxed mb-4">
                            {{ \App\Helpers\TranslationHelper::translate('footer.description') }}
                        </p>
                    </div>

                    <div>
                        <h4 class="font-medium text-neutral-900 text-sm mb-4">{{ \App\Helpers\TranslationHelper::translate('footer.platform') }}</h4>
                        <ul class="space-y-3">
                            <li>
                                <a href="/countries" class="text-neutral-500 hover:text-neutral-900 text-sm transition-colors">{{ \App\Helpers\TranslationHelper::translate('navbar.countries') }}</a>
                            </li>
                            <li>
                                <a href="/universities" class="text-neutral-500 hover:text-neutral-900 text-sm transition-colors">{{ \App\Helpers\TranslationHelper::translate('navbar.universities') }}</a>
                            </li>
                            <li>
                                <a href="/scholarships" class="text-neutral-500 hover:text-neutral-900 text-sm transition-colors">{{ \App\Helpers\TranslationHelper::translate('navbar.scholarships') }}</a>
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-medium text-neutral-900 text-sm mb-4">{{ \App\Helpers\TranslationHelper::translate('footer.company') }}</h4>
                        <ul class="space-y-3">
                            @foreach([\App\Helpers\TranslationHelper::translate('footer.about'), \App\Helpers\TranslationHelper::translate('footer.contact'), \App\Helpers\TranslationHelper::translate('footer.privacy_policy'), \App\Helpers\TranslationHelper::translate('footer.terms_of_service')] as $item)
                                <li>
                                    <a href="#" class="text-neutral-500 hover:text-neutral-900 text-sm transition-colors">{{ $item }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-medium text-neutral-900 text-sm mb-4">{{ \App\Helpers\TranslationHelper::translate('footer.stay_updated') }}</h4>
                        <p class="text-neutral-500 text-sm mb-4">{{ \App\Helpers\TranslationHelper::translate('footer.newsletter_description') }}</p>
                        <div class="flex gap-2">
                            <input type="email" placeholder="{{ \App\Helpers\TranslationHelper::translate('footer.email_placeholder') }}" class="flex-1 px-4 py-2 bg-neutral-50 border border-neutral-200 rounded-lg text-sm focus:ring-2 focus:ring-primary/10 focus:border-primary outline-none transition-all" />
                            <button class="px-4 py-2 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary/90 transition-colors shadow-soft">
                                <i data-lucide="arrow-right" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="pt-8 border-t border-neutral-100 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-neutral-400 text-sm">{{ \App\Helpers\TranslationHelper::translate('footer.copyright') }}</p>
                    <div class="flex gap-6">
                        <a href="#" class="text-neutral-400 hover:text-neutral-600 text-sm transition-colors">{{ \App\Helpers\TranslationHelper::translate('footer.twitter') }}</a>
                        <a href="#" class="text-neutral-400 hover:text-neutral-600 text-sm transition-colors">{{ \App\Helpers\TranslationHelper::translate('footer.linkedin') }}</a>
                        <a href="#" class="text-neutral-400 hover:text-neutral-600 text-sm transition-colors">{{ \App\Helpers\TranslationHelper::translate('footer.github') }}</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
