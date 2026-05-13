<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('kriteria', KriteriaController::class)->middleware('auth');
    Route::resource('produk', ProdukController::class)->middleware('auth');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('/ranking', [App\Http\Controllers\RankingController::class, 'index'])->name('ranking.index');
    Route::get('/perhitungan', [App\Http\Controllers\RankingController::class, 'perhitungan'])->name('perhitungan.index');
    Route::get('/ranking/pdf', [App\Http\Controllers\RankingController::class, 'exportPDF'])->name('ranking.pdf');
});

require __DIR__ . '/auth.php';
