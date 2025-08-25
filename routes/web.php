<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\homeController;
use App\Http\Controllers\DonationController;

Route::get('/', [homeController::class, 'index'])->name('home');

// routes/web.php

// Publik (tampil + export)
Route::get('/laporan-donasi', [DonationController::class, 'publicIndex'])->name('donations.public');
Route::get('/laporan-donasi/export-excel', [DonationController::class, 'exportExcel'])->name('donations.export.excel');
Route::get('/laporan-donasi/export-pdf',   [DonationController::class, 'exportPdf'])->name('donations.export.pdf');
Route::get('/admin/donations', [DonationController::class, 'adminIndex'])->name('donations.admin');
Route::post('/admin/donations/import', [DonationController::class, 'import'])->name('donations.import');
// Admin (upload)
Route::middleware(['auth']) // opsional: batasi ke admin
    ->group(function () {});
