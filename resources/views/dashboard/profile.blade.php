@extends('layouts.app')

@section('content')
<div class="min-h-screen" style="background: #f8fafc;">

    {{-- Page Header --}}
    <div class="relative overflow-hidden" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 50%, #1e1b4b 100%);">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute -top-20 -right-20 w-80 h-80 rounded-full opacity-20 blur-3xl" style="background: radial-gradient(circle, #f97316, transparent);"></div>
        </div>
        <div class="relative max-w-4xl mx-auto px-6 py-10">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl overflow-hidden ring-2 ring-white/30">
                    <img src="{{ $user->avatar_url }}" class="w-full h-full object-cover" alt="{{ $user->name }}">
                </div>
                <div>
                    <h1 class="text-2xl font-black text-white">Academic Profile</h1>
                    <p class="text-white/50 text-sm">Complete your profile to get better AI scholarship matches</p>
                </div>
                @if($profile->profile_completion ?? 0)
                <div class="ml-auto text-right">
                    <p class="text-3xl font-black text-white">{{ $profile->profile_completion }}%</p>
                    <p class="text-white/50 text-xs">Profile complete</p>
                </div>
                @endif
            </div>

            {{-- Completion bar --}}
            <div class="mt-6 w-full h-2 rounded-full" style="background: rgba(255,255,255,0.1);">
                <div class="h-2 rounded-full transition-all duration-1000"
                     style="width: {{ $profile->profile_completion ?? 0 }}%; background: linear-gradient(90deg, #f97316, #f59e0b);"></div>
            </div>
        </div>
    </div>

    <div class="max-w-4xl mx-auto px-6 py-8">

        {{-- Alerts --}}
        @if(session('success'))
        <div class="flex items-center gap-3 px-5 py-4 rounded-2xl text-sm font-semibold mb-6" style="background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0"></i>
            {{ session('success') }}
        </div>
        @endif

        <form method="POST" action="{{ route('dashboard.profile.update') }}" class="space-y-6">
            @csrf

            {{-- Section 1: Personal Info --}}
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                <h2 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                    <i data-lucide="user" class="w-5 h-5 text-orange-500"></i>
                    Personal Information
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                        <input type="text" value="{{ $user->name }}" disabled
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 text-sm">
                        <p class="text-xs text-gray-400 mt-1">Name is managed in account settings</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-gray-500 text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}"
                               placeholder="+20 100 000 0000"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Date of Birth</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $profile->date_of_birth?->format('Y-m-d')) }}"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Gender</label>
                        <select name="gender" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all bg-white">
                            <option value="">Select gender</option>
                            @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other', 'prefer_not' => 'Prefer not to say'] as $val => $label)
                            <option value="{{ $val }}" {{ old('gender', $profile->gender) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nationality</label>
                        <input type="text" name="nationality" value="{{ old('nationality', $profile->nationality) }}"
                               placeholder="e.g. Egyptian"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Country of Residence</label>
                        <input type="text" name="country_of_residence" value="{{ old('country_of_residence', $profile->country_of_residence) }}"
                               placeholder="e.g. Egypt"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">City</label>
                        <input type="text" name="city" value="{{ old('city', $profile->city) }}"
                               placeholder="e.g. Cairo"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                </div>
            </div>

            {{-- Section 2: Academic Info --}}
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                <h2 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                    <i data-lucide="graduation-cap" class="w-5 h-5 text-blue-500"></i>
                    Academic Background
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Education Level</label>
                        <select name="education_level" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all bg-white">
                            <option value="">Select level</option>
                            @foreach(['high_school' => 'High School', 'bachelors' => "Bachelor's", 'masters' => "Master's", 'phd' => 'PhD'] as $val => $label)
                            <option value="{{ $val }}" {{ old('education_level', $profile->education_level) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Current University</label>
                        <input type="text" name="current_university" value="{{ old('current_university', $profile->current_university) }}"
                               placeholder="e.g. Cairo University"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Field of Study</label>
                        <input type="text" name="field_of_study" value="{{ old('field_of_study', $profile->field_of_study) }}"
                               placeholder="e.g. Computer Science"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Graduation Year</label>
                        <input type="number" name="graduation_year" value="{{ old('graduation_year', $profile->graduation_year) }}"
                               placeholder="{{ date('Y') }}" min="2000" max="2035"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">GPA</label>
                        <input type="number" name="gpa" value="{{ old('gpa', $profile->gpa) }}"
                               placeholder="e.g. 3.75" min="0" max="5" step="0.01"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">GPA Scale</label>
                        <select name="gpa_scale" class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all bg-white">
                            @foreach(['4.0' => 'Out of 4.0', '5.0' => 'Out of 5.0', '100' => 'Out of 100'] as $val => $label)
                            <option value="{{ $val }}" {{ old('gpa_scale', $profile->gpa_scale ?? '4.0') === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Section 3: Links & Statement --}}
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                <h2 class="text-lg font-black text-gray-900 mb-6 flex items-center gap-2">
                    <i data-lucide="link" class="w-5 h-5 text-purple-500"></i>
                    Links & Statement
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">LinkedIn URL</label>
                        <input type="url" name="linkedin_url" value="{{ old('linkedin_url', $profile->linkedin_url) }}"
                               placeholder="https://linkedin.com/in/..."
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2">Portfolio / Website</label>
                        <input type="url" name="portfolio_url" value="{{ old('portfolio_url', $profile->portfolio_url) }}"
                               placeholder="https://yoursite.com"
                               class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Statement of Purpose</label>
                    <textarea name="statement_of_purpose" rows="5"
                              placeholder="Briefly describe your academic goals, research interests, and why you want to study in Europe..."
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-400 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all resize-none">{{ old('statement_of_purpose', $profile->statement_of_purpose) }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">Used by the AI Matcher to find the best scholarships for you</p>
                </div>
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('dashboard') }}" class="px-6 py-3 rounded-xl text-sm font-bold text-gray-600 hover:text-gray-900 transition-colors flex items-center gap-2">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Back to Dashboard
                </a>
                <button type="submit"
                        class="px-8 py-3 rounded-2xl font-black text-white text-sm transition-all hover:scale-105 hover:shadow-xl"
                        style="background: linear-gradient(135deg, #f97316, #f59e0b); box-shadow: 0 10px 30px rgba(249,115,22,0.3);">
                    Save Profile →
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
