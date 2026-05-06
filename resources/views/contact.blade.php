@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-orange-50 via-white to-amber-50">
  <!-- Hero Section -->
  <section class="relative pt-24 pb-16 overflow-hidden">
    <div class="absolute top-0 left-0 w-96 h-96 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
    <div class="absolute top-0 right-0 w-96 h-96 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
    
    <div class="max-w-4xl mx-auto px-6 relative">
      <div class="text-center mb-12">
        <h1 class="text-5xl md:text-6xl font-bold bg-gradient-to-r from-orange-600 via-amber-600 to-yellow-600 bg-clip-text text-transparent mb-6">
          Get in Touch
        </h1>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
          Have questions about studying in Europe? We're here to help you every step of the way.
        </p>
      </div>
    </div>
  </section>

  <div class="max-w-7xl mx-auto px-6 pb-24">
    <div class="grid lg:grid-cols-5 gap-8">
      <!-- Contact Form -->
      <div class="lg:col-span-3">
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-gray-100 shadow-2xl p-8 md:p-10">
          @if(session('success'))
          <div class="mb-6 p-4 bg-gradient-to-r from-orange-50 to-amber-50 border border-orange-200 rounded-2xl text-orange-700 font-semibold flex items-center gap-3">
            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
            {{ session('success') }}
          </div>
          @endif

          <h2 class="text-2xl font-bold text-gray-900 mb-8">Send us a message</h2>
          
          <form method="POST" action="/contact">
            @csrf
            
            <div class="grid md:grid-cols-2 gap-6 mb-6">
              <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">Your Name</label>
                <input 
                  id="name" 
                  name="name" 
                  type="text" 
                  required 
                  class="w-full px-5 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                  placeholder="John Doe"
                >
                @error('name')
                  <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
                @enderror
              </div>

              <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">Email Address</label>
                <input 
                  id="email" 
                  name="email" 
                  type="email" 
                  required 
                  class="w-full px-5 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                  placeholder="your@email.com"
                >
                @error('email')
                  <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <div class="mb-6">
              <label for="subject" class="block text-sm font-semibold text-gray-700 mb-3">Subject</label>
              <input 
                id="subject" 
                name="subject" 
                type="text" 
                required 
                class="w-full px-5 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 focus:bg-white outline-none transition-all hover:border-gray-200"
                placeholder="How can we help you?"
              >
              @error('subject')
                <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
              @enderror
            </div>

            <div class="mb-8">
              <label for="message" class="block text-sm font-semibold text-gray-700 mb-3">Your Message</label>
              <textarea 
                id="message" 
                name="message" 
                rows="6" 
                required 
                class="w-full px-5 py-4 bg-gray-50 border-2 border-gray-100 rounded-2xl text-base focus:ring-4 focus:ring-orange-500/10 focus:border-orange-500 focus:bg-white outline-none transition-all resize-none hover:border-gray-200"
                placeholder="Tell us more about your inquiry..."
              ></textarea>
              @error('message')
                <p class="mt-2 text-sm text-rose-500 font-medium">{{ $message }}</p>
              @enderror
            </div>

            <button type="submit" class="w-full py-4 bg-gradient-to-r from-orange-600 to-amber-600 text-white rounded-2xl font-bold text-lg hover:shadow-xl hover:scale-105 transition-all duration-300">
              Send Message
            </button>
          </form>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="lg:col-span-2 space-y-6">
        <div class="bg-gradient-to-br from-orange-600 to-amber-600 rounded-3xl p-8 text-white shadow-2xl">
          <h3 class="text-2xl font-bold mb-8">Contact Information</h3>
          
          <div class="space-y-6">
            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shrink-0">
                <i data-lucide="mail" class="w-6 h-6"></i>
              </div>
              <div>
                <div class="text-sm font-medium text-white/70 mb-1">Email</div>
                <div class="font-semibold">support@edueurope.com</div>
              </div>
            </div>

            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shrink-0">
                <i data-lucide="phone" class="w-6 h-6"></i>
              </div>
              <div>
                <div class="text-sm font-medium text-white/70 mb-1">Phone</div>
                <div class="font-semibold">+49 30 12345678</div>
              </div>
            </div>

            <div class="flex items-start gap-4">
              <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shrink-0">
                <i data-lucide="map-pin" class="w-6 h-6"></i>
              </div>
              <div>
                <div class="text-sm font-medium text-white/70 mb-1">Address</div>
                <div class="font-semibold">Berlin, Germany</div>
              </div>
            </div>
          </div>
        </div>

        <div class="bg-white rounded-3xl border border-gray-100 shadow-xl p-8">
          <h3 class="text-xl font-bold text-gray-900 mb-6">Office Hours</h3>
          <div class="space-y-4">
            <div class="flex justify-between items-center">
              <span class="text-gray-600 font-medium">Monday - Friday</span>
              <span class="text-gray-900 font-bold">9:00 AM - 6:00 PM</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-gray-600 font-medium">Saturday</span>
              <span class="text-gray-900 font-bold">10:00 AM - 4:00 PM</span>
            </div>
            <div class="flex justify-between items-center">
              <span class="text-gray-600 font-medium">Sunday</span>
              <span class="text-gray-900 font-bold">Closed</span>
            </div>
          </div>
        </div>

        <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-3xl border border-amber-100 p-8">
          <h3 class="text-xl font-bold text-gray-900 mb-3">Need Quick Help?</h3>
          <p class="text-gray-600 mb-4">Check our FAQ section for answers to common questions.</p>
          <a href="#" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 text-white rounded-xl font-semibold hover:shadow-lg transition-all">
            View FAQ
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
          </a>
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
