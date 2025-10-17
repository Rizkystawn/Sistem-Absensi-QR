<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrController;
use App\Http\Controllers\AbsensiController;
use Illuminate\Http\Request;
use App\Models\Absensi;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;

// ==========================
Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('login.admin.post');
Route::post('/login/karyawan', [AuthController::class, 'loginKaryawan'])->name('login.karyawan.post');

Route::get('/', [HomeController::class, 'index'])->name('home');

// ==========================
// 🏠 HALAMAN UTAMA
// ==========================
Route::get('/', function () {
    return view('welcome'); // nanti bisa diganti ke halaman login utama
});

// ==========================
// 🧑‍💼 DASHBOARD ADMIN & KARYAWAN
// ==========================
Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');
Route::view('/karyawan/dashboard', 'karyawan.dashboard')->name('karyawan.dashboard');


// ==========================
// 📸 QR CODE (GENERATE / SCAN)
// ==========================
Route::get('/scan-qr', [QrController::class, 'index'])->name('qr.index');
Route::get('/generate-qr/{id}', [QrController::class, 'generate'])->name('qr.generate');
Route::get('/show-qr/{id}', [QrController::class, 'show'])->name('qr.show');
Route::post('/absen', [QrController::class, 'absen'])->name('qr.absen');


// ==========================
// 🧾 ABSENSI CONTROLLER
// ==========================
Route::get('/rekap', [AbsensiController::class, 'rekap'])->name('absensi.rekap');

// QR untuk absensi dari AbsensiController
Route::get('/generate-qr/{id}', [AbsensiController::class, 'generateQr'])->name('absensi.qr');
Route::get('/scan/{id}', [AbsensiController::class, 'scan'])->name('absen.scan');

// Scan page & API
Route::get('/absen/scan', [AbsensiController::class, 'scanPage'])->name('absen.scan.page');
Route::post('/api/absen/scan', [AbsensiController::class, 'scan'])->name('api.absen.scan');

// Route GET langsung absen via QR link
Route::get('/absen/scan/{id}', [AbsensiController::class, 'absenGet'])->name('absen.scan.get');

// Halaman scan manual
Route::get('/scan', [AbsensiController::class, 'scanPage'])->name('scan.page');
Route::post('/scan', [AbsensiController::class, 'scan'])->name('scan.post');


// ==========================
// 🔧 API ABSEN MANUAL
// ==========================
Route::post('/absen', function (Request $request) {
    $kode = $request->qrcode;

    // Cek apakah sudah pernah absen
    $cek = Absensi::where('kode_qr', $kode)->first();

    if (!$cek) {
        Absensi::create([
            'nama' => 'Pengguna ' . rand(100, 999),
            'kode_qr' => $kode,
            'waktu_hadir' => now(),
            'status' => 'Hadir',
        ]);

        return response()->json(['message' => 'Absensi berhasil disimpan ✅']);
    }

    return response()->json(['message' => 'Sudah absen sebelumnya ⚠️']);
});


// ==========================
// 🧩 UJI COBA
// ==========================
Route::get('/test-hello', fn() => 'HELLO LARAVEL');

