<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpkController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Welcome (Landing Page)
Route::get('/', function () {
    return view('welcome_spk');
})->name('welcome');

// 2. Dashboard Utama (Menampilkan Ranking & Form)
Route::get('/dashboard', [SpkController::class, 'index'])->name('spk.index');

// 3. Proses Simpan Data (Create)
Route::post('/store', [SpkController::class, 'store'])->name('spk.store');

// 4. Edit & Update Data
Route::get('/edit/{id}', [SpkController::class, 'edit'])->name('spk.edit');
Route::put('/update/{id}', [SpkController::class, 'update'])->name('spk.update');

// 5. Hapus Data (Delete)
Route::delete('/destroy/{id}', [SpkController::class, 'destroy'])->name('spk.destroy');

// 6. Laporan Detail (Halaman Web)
Route::get('/report', [SpkController::class, 'report'])->name('spk.report');

// 7. Download Laporan (PDF)
Route::get('/report/download', [SpkController::class, 'downloadReport'])->name('spk.download');
