<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\UniversityController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\DashboardController;

// ─── Locale switch ────────────────────────────────────────────────────────────
Route::get('/lang/{locale}', function (string $locale) {
    if (! in_array($locale, ['en', 'ar'], true)) {
        abort(404);
    }
    session(['locale' => $locale]);
    app()->setLocale($locale);

    return redirect()->back();
})->name('lang.switch');

// ─── Public Routes ────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Pricing (public)
Route::get('/pricing', [SubscriptionController::class, 'index'])->name('pricing');

// Browse routes (public discovery)
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/programs', [ProgramController::class, 'index'])->name('programs');
Route::get('/compare', [CompareController::class, 'index'])->name('compare');
Route::get('/compare/data', [CompareController::class, 'data'])->name('compare.data');
Route::get('/countries', [CountryController::class, 'index'])->name('countries.index');
Route::get('/countries/{slug}', [CountryController::class, 'show'])->name('countries.show');
Route::get('/universities', [UniversityController::class, 'index'])->name('universities.index');
Route::get('/universities/{slug}', [UniversityController::class, 'show'])->name('universities.show');
Route::get('/scholarships', [ScholarshipController::class, 'index'])->name('scholarships.index');
Route::get('/scholarships/{slug}', [ScholarshipController::class, 'show'])->name('scholarships.show');

// ─── Auth Routes ──────────────────────────────────────────────────────────────
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Protected Routes (require auth) ─────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('home');
        Route::get('/applications', [DashboardController::class, 'applications'])->name('applications');
        Route::post('/applications', [DashboardController::class, 'storeApplication'])->name('applications.store');
        Route::patch('/applications/{application}', [DashboardController::class, 'updateApplication'])->name('applications.update');
        Route::get('/saved', [DashboardController::class, 'saved'])->name('saved');
        Route::post('/scholarships/{id}/toggle-save', [DashboardController::class, 'toggleSaveScholarship'])->name('scholarships.toggle-save');
        Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
        Route::post('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::get('/deadlines', [DashboardController::class, 'deadlines'])->name('deadlines');
        Route::post('/notifications/read', [DashboardController::class, 'markNotificationsRead'])->name('notifications.read');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('subscription')->name('subscription.')->group(function () {
        Route::get('/checkout/{plan}', [SubscriptionController::class, 'checkout'])->name('checkout');
        Route::post('/subscribe/{plan}', [SubscriptionController::class, 'subscribe'])->name('subscribe');
        Route::post('/cancel', [SubscriptionController::class, 'cancel'])->name('cancel');
        Route::get('/billing', [SubscriptionController::class, 'billing'])->name('billing');
    });
});

// Test translation
Route::get('/test-translation', function () {
    return view('test-translation');
});
