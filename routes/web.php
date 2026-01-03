<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TOPSISController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\AlternativeController;
use App\Http\Controllers\Admin\CriteriaController;
use App\Http\Controllers\Admin\AlternativeValueController;


// ========================= USER AREA =========================

// Landing Page (tanpa layout user)
Route::get('/', function () {
    return view('user.landing');
})->name('landing');

// Form input
Route::get('/user/form', [TOPSISController::class, 'showForm'])->name('user.form');

// Proses TOPSIS
Route::post('/user/process', [TOPSISController::class, 'process'])->name('user.process');

// Halaman hasil ranking (TIDAK boleh kena middleware auth)
Route::get('/user/results/{userInput}', [TOPSISController::class, 'showResult'])
    ->name('user.result');

// Redundant route (boleh dihapus, tapi aman)
Route::get('/user', function () {
    return view('user.landing');
})->name('user.landing');



// ========================= ADMIN AREA =========================

Route::middleware(['auth', 'is_admin'])
    ->prefix('admin')
    ->group(function () {

        // Dashboard admin
        Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // CRUD alternatif
        Route::resource('alternatives', AlternativeController::class)->names('alternatives');

        // CRUD kriteria
        Route::resource('criteria', CriteriaController::class)->names('criteria');

        // Nilai alternatif
        Route::get('values', [AlternativeValueController::class, 'index'])->name('admin.values.index');
        Route::get('values/{alternative}/edit', [AlternativeValueController::class, 'edit'])->name('admin.values.edit');
        Route::post('values/{alternative}/update', [AlternativeValueController::class, 'update'])->name('admin.values.update');

        // Proses TOPSIS detail (admin)
        Route::get('topsis/process/{userInputId}', [AdminController::class, 'showTopsisProcess'])
            ->name('admin.topsis.process');

        // Daftar submission user
        Route::get('submissions', [AdminController::class, 'submissions'])
            ->name('admin.submissions.index');

        Route::get('/bobot', [CriteriaController::class, 'editWeight'])
            ->name('criteria.weight.edit');

        Route::post('/bobot', [CriteriaController::class, 'updateWeight'])
            ->name('criteria.weight.update');


    });



// ========================= AUTO-REDIRECT =========================

// Jika membuka /profile maka redirect ke /admin
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        return redirect('/admin');
    })->name('profile.edit');
});

// Redirect /dashboard → /admin
Route::get('/dashboard', function () {
    return redirect('/admin');
})->name('dashboard');


// Route login/register bawaan Breeze
require __DIR__.'/auth.php';
