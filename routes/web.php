<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PendudukController;
use App\Http\Controllers\KategoriSuratController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Sisi User (publik, tidak perlu login)
Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::post('/validasi-nik', [UserController::class, 'validasiNik'])->name('user.validasi-nik');
Route::get('/pilih-surat', [UserController::class, 'pilihSurat'])->name('user.pilih-surat');
Route::get('/form-pengajuan/{jenisSuratId}', [UserController::class, 'formPengajuan'])->name('user.form-pengajuan');
Route::post('/submit-pengajuan/{jenisSuratId}', [UserController::class, 'submitPengajuan'])->name('user.submit-pengajuan');
Route::get('/sukses', [UserController::class, 'sukses'])->name('user.sukses');
// Ubah route sukses dari tidak ada param menjadi ada param
Route::get('/sukses/{pengajuanId}', [UserController::class, 'sukses'])->name('user.sukses');

// Tambah route cek status
Route::post('/cek-status', [UserController::class, 'cekStatus'])->name('user.cek-status');
// Sisi Admin (perlu login)
Route::get('/admin', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/penduduk/import', [PendudukController::class, 'importForm'])->name('penduduk.import.form');
    Route::post('/penduduk/import', [PendudukController::class, 'import'])->name('penduduk.import');
    Route::resource('penduduk', PendudukController::class);
    Route::resource('kategori-surat', KategoriSuratController::class);
    Route::resource('jenis-surat', JenisSuratController::class);
});

require __DIR__ . '/auth.php';
