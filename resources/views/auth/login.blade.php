@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-amber-50 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
  <!-- Background Elements -->
  <div class="absolute top-20 left-20 w-72 h-72 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
  <div class="absolute bottom-20 right-20 w-72 h-72 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
  <div class="absolute top-1/2 left-1/2 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>

  <div class="max-w-md w-full relative">
    <div class="text-center mb-10">
      <div class="w-20 h-20 bg-gradient-to-br from-orange-600 to-amber-600 rounded-3xl flex items-center justify-center text-white mx-auto mb-6 shadow-2xl">
        <i data-lucide="graduation-cap" class="w-10 h-10"></i>
      </div>
      <h1 class="text-4xl font-bold bg-gradient-to-r from-orange-600 via-amber-600 to-yellow-600 bg-clip-text text-transparent mb-3">{{ \App\Helpers\TranslationHelper::translate('auth.login_title') }}</h1>
      <p class="text-gray-600 text-lg">{{ \App\Helpers\TranslationHelper::translate('auth.login_description') }}</p>
    </div>

    <div class="bg-white/80 backdrop-blur-xl p-10 rounded-3xl border border-gray-100 shadow-2xl">

      @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-2xl flex items-center gap-3 text-green-700">
          <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
          <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
      @endif

      <form method="POST" action="/login">
        @csrf
        
        <div class="space-y-6">
          <div>
            <label for="email" class="block text-sm font-bold text-gray-700 mb-3">{{ \App\Helpers\TranslationHelper::translate('auth.email') }}</label>
            <div class="relative">
              <i data-lucide="mail" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
              <input 
                id="email" 
                name="email" 
                type="email" 
                autocomplete="email" 
                required 
                class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                placeholder="{{ \App\Helpers\TranslationHelper::translate('auth.email_placeholder') }}"
              >
            </div>
            @error('email')
              <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="password" class="block text-sm font-bold text-gray-700 mb-3">{{ \App\Helpers\TranslationHelper::translate('auth.password') }}</label>
            <div class="relative">
              <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
              <input 
                id="password" 
                name="password" 
                type="password" 
                autocomplete="current-password" 
                required 
                class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                placeholder="{{ \App\Helpers\TranslationHelper::translate('auth.password_placeholder') }}"
              >
            </div>
            @error('password')
              <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
            @enderror
          </div>

          <div class="flex items-center justify-between">
            <label class="flex items-center gap-3 cursor-pointer">
              <input type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-2 border-gray-300 text-orange-600 focus:ring-orange-500">
              <span class="text-sm font-medium text-gray-600">{{ \App\Helpers\TranslationHelper::translate('auth.remember_me') }}</span>
            </label>
            <a href="#" class="text-sm font-bold text-orange-600 hover:text-amber-600 transition-colors">{{ \App\Helpers\TranslationHelper::translate('auth.forgot_password') }}</a>
          </div>

          <button type="submit" class="w-full py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
            {{ \App\Helpers\TranslationHelper::translate('auth.sign_in') }}
          </button>
        </div>
      </form>

      <div class="mt-8 text-center">
        <p class="text-gray-600">
          {{ \App\Helpers\TranslationHelper::translate('auth.no_account') }} 
          <a href="/register" class="font-bold text-orange-600 hover:text-amber-600 transition-colors">{{ \App\Helpers\TranslationHelper::translate('auth.sign_up_free') }}</a>
        </p>
      </div>
    </div>
  </div>
</div>

<style>
@keyframes blob {
    0%, 100% {
        transform: translate(0, 0) scale(1);
    }
    33% {
        transform: translate(30px, -50px) scale(1.1);
    }
    66% {
        transform: translate(-20px, 20px) scale(0.9);
    }
}
.animate-blob {
    animation: blob 7s infinite;
}
.animation-delay-2000 {
    animation-delay: 2s;
}
.animation-delay-4000 {
    animation-delay: 4s;
}
</style>
@endsection
