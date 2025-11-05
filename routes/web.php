<?php

use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StatusController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [KaryawanController::class, 'index'])->name('dashboard');
    Route::post('/dashboard', [KaryawanController::class, 'store']);
    Route::get('/dashboard/{karywan:slug}/edit', [KaryawanController::class, 'edit']);
    Route::patch('/dashboard/{karywan:slug}', [KaryawanController::class, 'update']);
    Route::delete('/dashboard/{karywan:slug}', [KaryawanController::class, 'destroy']);
    Route::get('/dashboard/{karywan:slug}', [KaryawanController::class, 'show']);


    Route::get('/jabatan', [JabatanController::class, 'index'])->name('jabatan');
    Route::post('/jabatan', [JabatanController::class, 'store']);
    Route::get('/jabatan/{jabatan:jabatan}/edit', [JabatanController::class, 'edit']);
    Route::patch('/jabatan/{jabatan}', [JabatanController::class, 'update']);
    Route::delete('/jabatan/{jabatan}', [JabatanController::class, 'destroy']);

    Route::get('/status', [StatusController::class, 'index'])->name('status');
    Route::post('/status', [StatusController::class, 'store']);
    Route::get('/status/{status}/edit', [StatusController::class, 'edit']);
    Route::patch('/status/{status}', [StatusController::class, 'update']);
    Route::delete('/status/{status}', [StatusController::class, 'destroy']);

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
