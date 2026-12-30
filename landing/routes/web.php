<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\BriefController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');
Route::get('/offer', OfferController::class)->name('offer');
Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::post('/brief', [BriefController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('brief.store');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('admin.login.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/', fn () => redirect()->route('admin.content.edit', 'texts'))->name('home');

    Route::get('/{group}', [SiteContentController::class, 'edit'])
        ->whereIn('group', ['texts', 'contacts', 'seo'])
        ->name('content.edit');
    Route::put('/{group}', [SiteContentController::class, 'update'])
        ->whereIn('group', ['texts', 'contacts', 'seo'])
        ->name('content.update');
});
