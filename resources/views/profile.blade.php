@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-amber-50 pb-20">
  <!-- Header -->
  <section class="relative pt-24 pb-16 overflow-hidden">
    <div class="absolute top-0 left-0 w-96 h-96 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    
    <div class="max-w-6xl mx-auto px-6 relative">
      <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
          <h1 class="text-4xl md:text-5xl font-bold bg-gradient-to-r from-orange-600 via-amber-600 to-yellow-600 bg-clip-text text-transparent mb-3">
            {{ \App\Helpers\TranslationHelper::translate('profile.title') }}
          </h1>
          <p class="text-gray-600 text-lg">{{ \App\Helpers\TranslationHelper::translate('profile.description') }}</p>
        </div>
        <form method="POST" action="/logout" class="flex items-center gap-3">
          @csrf
          <button type="submit" class="px-6 py-3 bg-white text-gray-700 rounded-xl text-sm font-bold border border-gray-200 hover:border-red-300 hover:text-red-600 transition-all flex items-center gap-2 shadow-lg">
            <i data-lucide="log-out" class="w-4 h-4"></i>
            {{ \App\Helpers\TranslationHelper::translate('navbar.sign_out') }}
          </button>
        </form>
      </div>
    </div>
  </section>

  <div class="max-w-6xl mx-auto px-6">
    <div class="grid lg:grid-cols-3 gap-8">
      <!-- Profile Info -->
      <div class="lg:col-span-2 space-y-8">
        <!-- Personal Information -->
        <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-gray-100 shadow-2xl">
          @if(session('success'))
          <div class="mb-6 p-4 bg-gradient-to-r from-orange-50 to-amber-50 border border-orange-200 rounded-2xl text-orange-700 font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            {{ session('success') }}
          </div>
          @endif

          <h2 class="text-2xl font-bold text-gray-900 mb-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-orange-600 to-amber-600 rounded-xl flex items-center justify-center">
              <i data-lucide="user" class="w-5 h-5 text-white"></i>
            </div>
            {{ \App\Helpers\TranslationHelper::translate('profile.personal_information') }}
          </h2>

          <form method="POST" action="/profile">
            @csrf
            @method('PUT')
            
            <div class="grid md:grid-cols-2 gap-6 mb-8">
              <div>
                <label for="name" class="block text-sm font-bold text-gray-700 mb-3">{{ \App\Helpers\TranslationHelper::translate('profile.full_name') }}</label>
                <input 
                  id="name" 
                  name="name" 
                  type="text" 
                  value="{{ old('name', $user->name) }}"
                  required 
                  class="w-full px-5 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                >
                @error('name')
                  <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label for="email" class="block text-sm font-bold text-gray-700 mb-3">{{ \App\Helpers\TranslationHelper::translate('profile.email_address') }}</label>
                <input 
                  id="email" 
                  name="email" 
                  type="email" 
                  value="{{ old('email', $user->email) }}"
                  required 
                  class="w-full px-5 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                >
                @error('email')
                  <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <button type="submit" class="px-8 py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
              {{ \App\Helpers\TranslationHelper::translate('profile.save_changes') }}
            </button>
          </form>
        </div>

        <!-- Account Settings -->
        <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-gray-100 shadow-2xl">
          <h2 class="text-2xl font-bold text-gray-900 mb-8 flex items-center gap-3">
            <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-orange-500 rounded-xl flex items-center justify-center">
              <i data-lucide="settings" class="w-5 h-5 text-white"></i>
            </div>
            {{ \App\Helpers\TranslationHelper::translate('profile.preferences') }}
          </h2>

          <div class="space-y-4">
            <div class="flex items-center justify-between p-6 bg-gradient-to-r from-gray-50 to-white rounded-2xl border border-gray-100 hover:shadow-lg transition-all">
              <div>
                <div class="font-bold text-gray-900 mb-1">{{ \App\Helpers\TranslationHelper::translate('profile.email_notifications') }}</div>
                <div class="text-sm text-gray-500">{{ \App\Helpers\TranslationHelper::translate('profile.email_notifications_description') }}</div>
              </div>
              <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" checked class="sr-only peer">
                <div class="w-14 h-7 bg-gray-200 peer-focus:ring-4 peer-focus:ring-orange-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-gradient-to-r peer-checked:from-orange-600 peer-checked:to-amber-600"></div>
              </label>
            </div>

            <div class="flex items-center justify-between p-6 bg-gradient-to-r from-gray-50 to-white rounded-2xl border border-gray-100 hover:shadow-lg transition-all">
              <div>
                <div class="font-bold text-gray-900 mb-1">{{ \App\Helpers\TranslationHelper::translate('profile.profile_visibility') }}</div>
                <div class="text-sm text-gray-500">{{ \App\Helpers\TranslationHelper::translate('profile.profile_visibility_description') }}</div>
              </div>
              <label class="relative inline-flex items-center cursor-pointer">
                <input type="checkbox" class="sr-only peer">
                <div class="w-14 h-7 bg-gray-200 peer-focus:ring-4 peer-focus:ring-orange-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-gradient-to-r peer-checked:from-orange-600 peer-checked:to-amber-600"></div>
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar -->
      <div class="space-y-8">
        <!-- Account Overview -->
        <div class="bg-gradient-to-br from-orange-600 to-amber-600 p-8 rounded-3xl text-white shadow-2xl">
          <div class="flex items-center gap-4 mb-8">
            <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-2xl font-bold">
              {{ substr($user->name, 0, 1) }}
            </div>
            <div>
              <div class="font-bold text-xl">{{ $user->name }}</div>
              <div class="text-white/70 text-sm">{{ $user->email }}</div>
            </div>
          </div>

          <div class="space-y-4">
            <div class="flex items-center justify-between py-3 border-b border-white/20">
              <span class="text-white/70 text-sm font-medium">{{ \App\Helpers\TranslationHelper::translate('profile.member_since') }}</span>
              <span class="font-bold">{{ $user->created_at->format('M Y') }}</span>
            </div>
            <div class="flex items-center justify-between py-3 border-b border-white/20">
              <span class="text-white/70 text-sm font-medium">{{ \App\Helpers\TranslationHelper::translate('profile.saved_universities') }}</span>
              <span class="font-bold">0</span>
            </div>
            <div class="flex items-center justify-between py-3">
              <span class="text-white/70 text-sm font-medium">{{ \App\Helpers\TranslationHelper::translate('profile.applications') }}</span>
              <span class="font-bold">0</span>
            </div>
          </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white/80 backdrop-blur-xl p-8 rounded-3xl border border-gray-100 shadow-2xl">
          <h3 class="font-bold text-gray-900 text-xl mb-6">{{ \App\Helpers\TranslationHelper::translate('profile.quick_links') }}</h3>
          <div class="space-y-3">
            <a href="/universities" class="flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-white rounded-2xl hover:from-orange-50 hover:to-amber-50 transition-all group border border-gray-100 hover:border-orange-200">
              <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <i data-lucide="graduation-cap" class="w-5 h-5 text-white"></i>
              </div>
              <span class="font-bold text-gray-700 group-hover:text-orange-600 transition-colors">{{ \App\Helpers\TranslationHelper::translate('profile.browse_universities') }}</span>
            </a>
            <a href="/scholarships" class="flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-white rounded-2xl hover:from-orange-50 hover:to-amber-50 transition-all group border border-gray-100 hover:border-orange-200">
              <div class="w-10 h-10 bg-gradient-to-br from-amber-500 to-yellow-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <i data-lucide="award" class="w-5 h-5 text-white"></i>
              </div>
              <span class="font-bold text-gray-700 group-hover:text-orange-600 transition-colors">{{ \App\Helpers\TranslationHelper::translate('profile.find_scholarships') }}</span>
            </a>
            <a href="/compare" class="flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-white rounded-2xl hover:from-orange-50 hover:to-amber-50 transition-all group border border-gray-100 hover:border-orange-200">
              <div class="w-10 h-10 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform">
                <i data-lucide="scale" class="w-5 h-5 text-white"></i>
              </div>
              <span class="font-bold text-gray-700 group-hover:text-orange-600 transition-colors">{{ \App\Helpers\TranslationHelper::translate('profile.compare_institutions') }}</span>
            </a>
          </div>
        </div>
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
</style>
@endsection
