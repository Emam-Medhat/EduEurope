<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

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

Route::get('/', [HomeController::class, 'index'])->name('home')->middleware('guest');
Route::get('/test-translation', function() {
    return view('test-translation');
});
Route::get('/about', [AboutController::class, 'index'])->name('about')->middleware('auth');
Route::get('/search', [SearchController::class, 'index'])->name('search')->middleware('auth');
Route::get('/programs', [ProgramController::class, 'index'])->name('programs')->middleware('auth');
Route::get('/compare', [CompareController::class, 'index'])->name('compare')->middleware('auth');
Route::get('/compare/data', [CompareController::class, 'data'])->name('compare.data')->middleware('auth');
Route::get('/contact', [ContactController::class, 'index'])->name('contact')->middleware('auth');
Route::post('/contact', [ContactController::class, 'submit'])->middleware('auth');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile')->middleware('auth');
});

// Scholarship Routes (Protected)
Route::get('/countries', [CountryController::class, 'index'])->name('countries.index')->middleware('auth');
Route::get('/countries/{slug}', [CountryController::class, 'show'])->name('countries.show')->middleware('auth');

Route::get('/universities', [UniversityController::class, 'index'])->name('universities.index')->middleware('auth');
Route::get('/universities/{slug}', [UniversityController::class, 'show'])->name('universities.show')->middleware('auth');

Route::get('/scholarships', [ScholarshipController::class, 'index'])->name('scholarships.index')->middleware('auth');
Route::get('/scholarships/{slug}', [ScholarshipController::class, 'show'])->name('scholarships.show')->middleware('auth');

