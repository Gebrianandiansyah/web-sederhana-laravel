<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\NilaiAkademikController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LaporanLabController;
use App\Http\Controllers\KeamananController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/status/{status?}', [LaboratoriumController::class, 'statusLab']);
    Route::get('/simulasi/{kode}/{jumlah_kelompok}', [LaboratoriumController::class, 'simulasiKelompok']);
});

Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);

Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'register']);
    Route::post('/register', [PerpusAuthController::class, 'simpanRegister']);

    Route::get('/login', [PerpusAuthController::class, 'login']);
    Route::post('/login', [PerpusAuthController::class, 'cekLogin']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout']);

        Route::get('/kelola-buku', function () {
            return "<h1>Halaman Kelola Buku</h1><p>Selamat datang Pustakawan! Kamu dapat menambah, mengubah, dan menghapus koleksi buku di sini.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:pustakawan');

        Route::get('/pinjam-buku', function () {
            return "<h1>Halaman Peminjaman Buku</h1><p>Selamat datang Anggota! Silakan pilih buku yang ingin dipinjam.</p><a href='/perpus/dashboard'>Kembali ke Dashboard</a>";
        })->middleware('role:anggota');
    });
});

Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

// Halaman Client Latihan
Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

// Halaman Client Tugas
Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
});

Route::prefix('laboratorium/laporan')->group(function () {
    Route::get('/', [LaporanLabController::class, 'index']);
    Route::get('/pdf', [LaporanLabController::class, 'exportPdf']);
    Route::get('/excel', [LaporanLabController::class, 'exportExcel']);
});

Route::get('/kontak', function () {
    return view('kontak');
});

Route::prefix('lab-keamanan')->group(function () {
    Route::get('/', [KeamananController::class, 'index']);
    Route::post('/komentar', [KeamananController::class, 'simpanKomentar']);
});