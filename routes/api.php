<?php

use App\Http\Controllers\Api\V1\CountryController;
use App\Http\Controllers\Api\V1\UniversityController;
use App\Http\Controllers\Api\V1\ScholarshipController;
use App\Http\Controllers\Api\V1\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    // Countries
    Route::get('/countries', [CountryController::class, 'index']);
    Route::get('/countries/{slug}', [CountryController::class, 'show']);
    
    // Universities
    Route::get('/universities', [UniversityController::class, 'index']);
    Route::get('/universities/{slug}', [UniversityController::class, 'show']);
    
    // Scholarships
    Route::get('/scholarships', [ScholarshipController::class, 'index']);
    Route::get('/scholarships/{slug}', [ScholarshipController::class, 'show']);
    
    // Search
    Route::get('/search', [SearchController::class, 'search']);
});
