@extends('layouts.app')

@section('content')
<div class="container mx-auto p-8">
    <h1>Translation Test</h1>
    
    <div class="bg-white p-6 rounded-lg shadow">
        <h2>English Translations:</h2>
        <ul>
            <li>Countries: {{ __('navbar.countries') }}</li>
            <li>Universities: {{ __('navbar.universities') }}</li>
            <li>Scholarships: {{ __('navbar.scholarships') }}</li>
            <li>Home: {{ __('navbar.home') }}</li>
        </ul>
    </div>
    
    <div class="bg-gray-100 p-6 rounded-lg shadow mt-4">
        <h2>Current Locale: {{ app()->getLocale() }}</h2>
        <h2>Config Locale: {{ config('app.locale') }}</h2>
    </div>
    
    <div class="bg-blue-100 p-6 rounded-lg shadow mt-4">
        <h2>Direct Arabic Test:</h2>
        <ul>
            <li>Countries (AR): {{ __('navbar.countries', [], 'ar') }}</li>
            <li>Universities (AR): {{ __('navbar.universities', [], 'ar') }}</li>
        </ul>
    </div>
    
    <div class="mt-4">
        <a href="?locale=en" class="bg-blue-500 text-white px-4 py-2 rounded">English</a>
        <a href="?locale=ar" class="bg-green-500 text-white px-4 py-2 rounded">العربية</a>
    </div>
</div>
@endsection
