<?php

use App\Http\Controllers\SiteContactController;
use App\Http\Controllers\SitePageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => app(SitePageController::class)('home'))->name('home');
Route::get('/about', fn () => app(SitePageController::class)('about'))->name('site.about');
Route::get('/services', fn () => app(SitePageController::class)('services'))->name('site.services');
Route::get('/services/{slug}', function (string $slug) {
    return app(SitePageController::class)('services/'.$slug);
})->where('slug', 'data-science-analytics|research-policy-advisory|education-training|business-development')
    ->name('site.service');
Route::get('/insights', fn () => app(SitePageController::class)('insights'))->name('site.insights');
Route::get('/insights/{slug}', function (string $slug) {
    return app(SitePageController::class)('insights/'.$slug);
})->where('slug', 'five-questions-before-you-build-a-dashboard|from-survey-to-decision|why-data-training-fails')
    ->name('site.insight');
Route::get('/faq', fn () => app(SitePageController::class)('faq'))->name('site.faq');
Route::get('/privacy-policy', fn () => app(SitePageController::class)('privacy-policy'))->name('site.privacy');
Route::get('/team/{slug}', fn (string $slug) => app(SitePageController::class)('team/placeholder'))
    ->name('site.team');

Route::get('/contact', [SiteContactController::class, 'show'])->name('site.contact');
Route::post('/contact', [SiteContactController::class, 'store'])->name('site.contact.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
