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
      <h1 class="text-4xl font-bold bg-gradient-to-r from-orange-600 via-amber-600 to-yellow-600 bg-clip-text text-transparent mb-3">{{ \App\Helpers\TranslationHelper::translate('auth.register_title') }}</h1>
      <p class="text-gray-600 text-lg">{{ \App\Helpers\TranslationHelper::translate('auth.register_description') }}</p>
    </div>

    <div class="bg-white/80 backdrop-blur-xl p-10 rounded-3xl border border-gray-100 shadow-2xl">
      <form method="POST" action="/register">
        @csrf
        
        <div class="space-y-5">
          <div>
            <label for="name" class="block text-sm font-bold text-gray-700 mb-3">{{ \App\Helpers\TranslationHelper::translate('auth.full_name') }}</label>
            <div class="relative">
              <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
              <input 
                id="name" 
                name="name" 
                type="text" 
                autocomplete="name" 
                required 
                class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                placeholder="{{ \App\Helpers\TranslationHelper::translate('auth.name_placeholder') }}"
              >
            </div>
            @error('name')
              <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
            @enderror
          </div>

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
                autocomplete="new-password" 
                required 
                class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                placeholder="{{ \App\Helpers\TranslationHelper::translate('auth.password_placeholder') }}"
              >
            </div>
            @error('password')
              <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-3">{{ \App\Helpers\TranslationHelper::translate('auth.confirm_password') }}</label>
            <div class="relative">
              <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400"></i>
              <input 
                id="password_confirmation" 
                name="password_confirmation" 
                type="password" 
                autocomplete="new-password" 
                required 
                class="w-full pl-12 pr-4 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                placeholder="{{ \App\Helpers\TranslationHelper::translate('auth.password_placeholder') }}"
              >
            </div>
          </div>

          <div class="flex items-start gap-3">
            <input type="checkbox" name="terms" required class="w-5 h-5 mt-0.5 rounded-lg border-2 border-gray-300 text-orange-600 focus:ring-orange-500">
            <label for="terms" class="text-sm text-gray-600">
              {!! \App\Helpers\TranslationHelper::translate('auth.terms_agreement', [
                'terms' => '<a href="#" class="font-bold text-orange-600 hover:text-amber-600 transition-colors">' . \App\Helpers\TranslationHelper::translate('auth.terms') . '</a>', 
                'privacy' => '<a href="#" class="font-bold text-orange-600 hover:text-amber-600 transition-colors">' . \App\Helpers\TranslationHelper::translate('auth.privacy_policy') . '</a>'
              ]) !!}
            </label>
          </div>

          <button type="submit" class="w-full py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
            {{ \App\Helpers\TranslationHelper::translate('auth.create_account') }}
          </button>
        </div>
      </form>

      <div class="mt-8 text-center">
        <p class="text-gray-600">
          {{ \App\Helpers\TranslationHelper::translate('auth.already_have_account') }} 
          <a href="/login" class="font-bold text-orange-600 hover:text-amber-600 transition-colors">{{ \App\Helpers\TranslationHelper::translate('auth.sign_in') }}</a>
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
