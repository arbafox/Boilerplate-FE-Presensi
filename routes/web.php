<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/', 'dashboard.index');
Route::view('/presensi', 'presensi.index');
Route::view('/presensi/create', 'presensi.create');
Route::view('/laporan', 'laporan.index');
Route::view('/profil', 'profile.index');

Route::get('/scan-qr', [ScanController::class, 'index'])->name('scan.qr');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

