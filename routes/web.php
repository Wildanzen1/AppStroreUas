<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\User\DownloadController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\AppRequestController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\FeaturedController;
use App\Http\Controllers\Admin\AppRequestController as AdminAppRequestController;

use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\ProfileController;


// ==========================================
// HALAMAN UTAMA
// ==========================================

Route::get('/', function () {
    return redirect()->route('applications.index');
});


// ==========================================
// MARKETPLACE PUBLIK
// ==========================================

Route::get('/applications', [
    ApplicationController::class,
    'index'
])->name('applications.index');

Route::get('/applications/{application:slug}', [
    ApplicationController::class,
    'show'
])->name('applications.show');

Route::get('/search', [ApplicationController::class, 'search'])->name('search');
Route::get('/search/suggest', [ApplicationController::class, 'suggest'])->name('search.suggest');

Route::post('/assistant/chat', [AiAssistantController::class, 'chat'])
    ->middleware('throttle:60,1')
    ->name('assistant.chat');


// ==========================================
// DASHBOARD PENGARAH BERDASARKAN ROLE
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

});


// ==========================================
// ADMIN
// ==========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard Admin (sekaligus daftar aplikasi)
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');

        // CRUD Kategori
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // CRUD Aplikasi
        Route::resource('applications', AdminApplicationController::class)
            ->except(['index', 'show']);

        Route::patch('/featured', [FeaturedController::class, 'update'])
            ->name('featured.update');

        Route::patch('/requests/{appRequest}', [AdminAppRequestController::class, 'update'])
            ->name('requests.update');

    });


// ==========================================
// USER
// ==========================================

Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // Dashboard User
        Route::get('/dashboard', [
            UserDashboardController::class,
            'index'
        ])->name('dashboard');

        Route::post('/requests', [AppRequestController::class, 'store'])
            ->name('requests.store');

        Route::patch('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

    });

// ==========================================
// AKSI PENGGUNA TERAUTENTIKASI (unduh, ulasan)
// ==========================================

Route::middleware(['auth'])->group(function () {

    Route::get('/applications/{application:slug}/download', DownloadController::class)
        ->name('applications.download');

    Route::post('/applications/{application:slug}/review', [ReviewController::class, 'store'])
        ->name('applications.review');

    Route::delete('/applications/{application:slug}/reviews/{review}', [ReviewController::class, 'destroy'])
        ->name('applications.review.destroy');

    Route::get('/applications/{application:slug}/review', function (\App\Models\Application $application) {
        return redirect()->to(route('applications.show', $application->slug) . '#reviews');
    });
});
// ==========================================
// AUTHENTICATION
// ==========================================

require __DIR__.'/auth.php';
