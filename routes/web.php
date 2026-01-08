<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PasporController;
use App\Models\Pendaftaran;

// HALAMAN 1: DAFTAR
Route::get('/', function () {
    // Kirim data pendaftar ke view agar tabel terisi
    $data = Pendaftaran::all(); 
    return view('daftar', ['pendaftarans' => $data]);
});

// PROSES SIMPAN
Route::post('/simpan-daftar', [PasporController::class, 'storePendaftaran']);

// HALAMAN 2: DAFTAR ULANG
Route::get('/daftar-ulang', function () {
    $data = Pendaftaran::all(); 
    return view('daftar_ulang', ['pendaftarans' => $data]);
});

Route::post('/proses-daftar-ulang', [PasporController::class, 'prosesDaftarUlang']);

// Halaman Pengurusan (Laporan)
Route::get('/pengurusan', [PasporController::class, 'pengurusan']);


// Route untuk Edit (Tampilkan Form)
Route::get('/edit/{id}', [PasporController::class, 'edit']);

// Route untuk Proses Update Data (Simpan Edit)
Route::post('/update/{id}', [PasporController::class, 'update']);

// Route untuk Hapus Data
Route::get('/hapus/{id}', [PasporController::class, 'destroy']);

// Route untuk mengambil data pendaftar via AJAX
Route::get('/get-pendaftar/{no_daftar}', [PasporController::class, 'getPendaftar']);