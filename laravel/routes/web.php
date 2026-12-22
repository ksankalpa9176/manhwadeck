<?php

use App\Http\Controllers\FeedController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserTrackingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ScrapeController;
use App\Http\Controllers\Admin\SitesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public feed (read-only)
|--------------------------------------------------------------------------
*/
Route::get('/', [FeedController::class, 'index'])->name('feed');

/*
|--------------------------------------------------------------------------
| Logged-in user area
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Reading list / tracking
    Route::get('/dashboard', fn () => redirect()->route('tracking.index'))->name('dashboard');
    Route::get('/my-tracking',               [UserTrackingController::class, 'index'])->name('tracking.index');
    //Route::get('/my-tracking/add',           [UserTrackingController::class, 'create'])->name('tracking.create');
    //Route::post('/my-tracking',              [UserTrackingController::class, 'store'])->name('tracking.store');
    Route::post('/track/{manhwa}/progress', [UserTrackingController::class, 'setProgress'])->name('tracking.setProgress');

    Route::post('/track/{manhwa}',           [UserTrackingController::class, 'track'])->name('tracking.track');
    Route::delete('/track/{manhwa}',         [UserTrackingController::class, 'untrack'])->name('tracking.untrack');
    Route::post('/track/{manhwa}/mark-read', [UserTrackingController::class, 'markRead'])->name('tracking.markRead');
    Route::post('/track/{manhwa}/mark-seen', [UserTrackingController::class, 'markSeen'])->name('tracking.markSeen');
    Route::post('/track/{manhwa}/favorite',  [UserTrackingController::class, 'toggleFavorite'])->name('tracking.favorite');
    Route::get('/open/{manhwa}',             [UserTrackingController::class, 'open'])->name('tracking.open');

    Route::post('/tracking/clear-new',       [UserTrackingController::class, 'clearAllNew'])->name('tracking.clearNew');

    // Breeze: profile
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin area  (auth + admin middleware)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/',                     [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/logs',                 [DashboardController::class, 'logs'])->name('logs');
    Route::get('/catalog',              [DashboardController::class, 'catalog'])->name('catalog');
    Route::post('/catalog/{manhwa}/toggle-safe', [DashboardController::class, 'toggleSafe'])->name('manhwa.toggleSafe');
    Route::get('/sites',                [SitesController::class, 'index'])->name('sites.index');
    Route::post('/sites/{site}/toggle', [SitesController::class, 'toggle'])->name('sites.toggle');
});

/*
|--------------------------------------------------------------------------
| Breeze auth routes (/login, /register, /logout, ...)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';