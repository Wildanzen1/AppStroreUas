
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\User\PurchaseController;
use App\Http\Controllers\User\DownloadController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;

use App\Http\Controllers\User\DashboardController as UserDashboardController;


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

        // Dashboard Admin
        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ])->name('dashboard');

        // CRUD Kategori
        Route::resource('categories', CategoryController::class)
            ->except(['show']);

        // CRUD Aplikasi
        Route::resource('applications', AdminApplicationController::class)
            ->except(['show']);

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

    });

// ==========================================
// AKSI USER (beli, unduh, ulasan)
// ==========================================

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::post('/applications/{application:slug}/purchase', [PurchaseController::class, 'store'])
        ->name('applications.purchase');

    Route::post('/purchases/{purchase}/pay', [PurchaseController::class, 'pay'])
        ->name('purchases.pay');

    Route::get('/applications/{application:slug}/download', DownloadController::class)
        ->name('applications.download');

    Route::post('/applications/{application:slug}/review', [ReviewController::class, 'store'])
        ->name('applications.review');
});
// ==========================================
// AUTHENTICATION
// ==========================================

require __DIR__.'/auth.php';
