<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/kegiatan', function () {
    return view('kegiatan');
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::get('/masuk', function () {
    return view('masuk');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

use App\Http\Controllers\AuthController;

Route::get('/masuk', [AuthController::class, 'showLogin'])->name('masuk');
Route::post('/masuk', [AuthController::class, 'login'])->name('masuk.proses');

Route::prefix('anggota')->middleware('auth')->group(function () {

    Route::get('/dashboard', fn() => view('anggota.dashboard'))
        ->name('anggota.dashboard');

    Route::get('/profile', fn() => view('anggota.profile'))
        ->name('anggota.profile');

    Route::get('/riwayat', fn() => view('anggota.riwayat'))
        ->name('anggota.riwayat');

    Route::get('/pengaturan', fn() => view('anggota.pengaturan'))
        ->name('anggota.pengaturan');

});

Route::middleware('auth')->prefix('anggota')->group(function () {
    Route::get('/dashboard', fn() => view('anggota.dashboard'))->name('anggota.dashboard');
    Route::get('/profile', fn() => view('anggota.profile'))->name('anggota.profile');
    Route::get('/riwayat', fn() => view('anggota.riwayat'))->name('anggota.riwayat');
    Route::get('/pengaturan', fn() => view('anggota.pengaturan'))->name('anggota.pengaturan');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
