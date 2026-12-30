<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\GoogleOAuthController;
use App\Http\Controllers\Admin\SiteContentController;
use App\Http\Controllers\BookingController;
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

Route::get('/booking/slots', [BookingController::class, 'slots'])->name('booking.slots');
Route::get('/booking/calendar', [BookingController::class, 'calendar'])->name('booking.calendar');
Route::post('/booking', [BookingController::class, 'store'])
    ->middleware('throttle:8,1')
    ->name('booking.store');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'create'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('admin.login.store');
});

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/google/connect', [GoogleOAuthController::class, 'connect'])->name('google.connect');
    Route::get('/google/callback', [GoogleOAuthController::class, 'callback'])->name('google.callback');

    Route::get('/', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::patch('/bookings/{booking}', [AdminBookingController::class, 'update'])->name('bookings.update');
    Route::delete('/bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('bookings.destroy');

    Route::get('/{group}', [SiteContentController::class, 'edit'])
        ->whereIn('group', ['texts', 'contacts', 'seo'])
        ->name('content.edit');
    Route::put('/{group}', [SiteContentController::class, 'update'])
        ->whereIn('group', ['texts', 'contacts', 'seo'])
        ->name('content.update');
});
