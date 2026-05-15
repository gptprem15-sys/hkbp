<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\Cms\CmsDashboardController;
use App\Http\Controllers\Cms\CmsPostController;
use App\Http\Controllers\Cms\CmsGalleryController;
use App\Http\Controllers\Cms\CmsEventController;
use App\Http\Controllers\Cms\CmsFaqController;
use App\Http\Controllers\Cms\CmsCategoryController;
use App\Http\Controllers\Cms\CmsHeroSliderController;
use App\Http\Controllers\Cms\CmsHighlightController;
use App\Http\Controllers\Cms\CmsTeamController;
use App\Http\Controllers\Cms\CmsStatisticController;
use App\Http\Controllers\Cms\CmsSettingsController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/tentang-kami', [LandingController::class, 'about'])->name('landing.about');
Route::get('/galeri', [LandingController::class, 'gallery'])->name('landing.gallery');
Route::get('/galeri/{slug}', [LandingController::class, 'galleryDetail'])->name('landing.gallery.detail');
Route::get('/berita', [LandingController::class, 'posts'])->name('landing.posts');
Route::get('/berita/{slug}', [LandingController::class, 'post'])->name('landing.post');

// ═══ CMS Routes (auth required) ═══
Route::middleware(['auth', 'verified'])->prefix('cms')->name('cms.')->group(function () {
    Route::get('/', [CmsDashboardController::class, 'index'])->name('dashboard');
    Route::resource('posts', CmsPostController::class);
    Route::resource('gallery', CmsGalleryController::class);
    Route::resource('events', CmsEventController::class);
    Route::resource('faqs', CmsFaqController::class);
    Route::resource('categories', CmsCategoryController::class);
    Route::resource('hero-sliders', CmsHeroSliderController::class);
    Route::resource('highlights', CmsHighlightController::class);
    Route::resource('team', CmsTeamController::class);
    Route::resource('statistics', CmsStatisticController::class);
    Route::resource('media', \App\Http\Controllers\CMS\CmsMediaController::class)->except(['edit', 'show']);
    Route::get('settings', [CmsSettingsController::class, 'index'])->name('settings');
    Route::get('settings/security', [CmsSettingsController::class, 'security'])->name('settings.security');
    Route::put('settings', [CmsSettingsController::class, 'update'])->name('settings.update');
    Route::put('settings/security', [CmsSettingsController::class, 'updateSecurity'])->name('settings.security.update');
});

// Dashboard Routes (auth required)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/users', [UserManagementController::class, 'index'])->name('dashboard.users');
    Route::delete('/dashboard/users/{user}', [UserManagementController::class, 'destroy'])->name('dashboard.users.destroy');
    Route::get('/dashboard/analytics', [AnalyticsController::class, 'index'])->name('dashboard.analytics');
    Route::get('/dashboard/orders', [OrderController::class, 'index'])->name('dashboard.orders');
    Route::get('/dashboard/settings', [SettingsController::class, 'index'])->name('dashboard.settings');
    Route::put('/dashboard/settings', [SettingsController::class, 'update'])->name('dashboard.settings.update');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
