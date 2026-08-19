<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PresensiController;
use App\Http\Controllers\KaryawanController;


Route::middleware(['guest:karyawan'])->group(function () {
    Route::get('/', function () {
        return view('auth.login');
    })->name('login');
    Route::post('/proseslogin', [AuthController::class, 'proseslogin']);
});
Route::middleware(['guest:user'])->group(function () {
    Route::get('/panel', function () {
        return view('auth.loginadmin');
    })->name('loginadmin');
    Route::post('/prosesloginadmin', [AuthController::class, 'prosesloginadmin']);
});

Route::middleware(['auth:karyawan'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/proseslogout', [AuthController::class, 'proseslogout']);

    //presensi
    Route::get('/presensi/create', [PresensiController::class, 'create']);
    Route::post('/presensi/store', [PresensiController::class, 'store']);

    //edit profile
    Route::get('/editprofile', [PresensiController::class, 'editprofile']);
    Route::post('/presensi/{nik}/updateprofile', [PresensiController::class, 'updateprofile']);

    //histori
    Route::get('/presensi/histori', [PresensiController::class, 'histori']);
    Route::post('/gethistori', [PresensiController::class, 'gethistori']);

    //izin
    // =========================================================
    // IZIN KARYAWAN
    // =========================================================

    Route::get('/presensi/izin', [PresensiController::class, 'izin'])
        ->name('presensi.izin');

    Route::get('/presensi/buatizin', [PresensiController::class, 'buatizin'])
        ->name('presensi.buatizin');

    Route::post('/presensi/storeizin', [PresensiController::class, 'storeizin'])
        ->name('presensi.storeizin');

    Route::get('/presensi/editizin/{id}', [PresensiController::class, 'editizin'])
        ->name('presensi.editizin');

    Route::put('/presensi/updateizin/{id}', [PresensiController::class, 'updateizin'])
        ->name('presensi.updateizin');
});

Route::middleware(['auth:user'])->group(function () {

    // Logout admin
    Route::get('/proseslogoutadmin', [AuthController::class, 'proseslogoutadmin']);

    // Dashboard admin
    Route::get('/panel/dashboardadmin', [DashboardController::class, 'dashboardadmin'])
        ->name('panel.dashboardadmin');

    // Data karyawan
    Route::get('/karyawan', [KaryawanController::class, 'index']);

    // Form tambah karyawan
    Route::get('/karyawan/tambah', [KaryawanController::class, 'create']);

    // Proses simpan karyawan
    Route::post('/karyawan/store', [KaryawanController::class, 'store']);

    // Edit Data Karyawan
    Route::get('/karyawan/edit/{nik}', [KaryawanController::class, 'edit']);
    Route::put('/karyawan/update/{nik}', [KaryawanController::class, 'update']);

    // Hapus Data Karyawan
    Route::delete('/karyawan/{nik}', [KaryawanController::class, 'destroy']);

    // Monitoring Presensi
    Route::get('/presensi/monitoring', [PresensiController::class, 'monitoring']);

    // Detail Monitoring
    Route::get('/presensi/monitoring/detail/{nik}/{tanggal}', [PresensiController::class, 'detail']);

    // KonfigurasiLokasi
    Route::get(
        '/presensi/konfigurasilokasi',
        [PresensiController::class, 'konfigurasiLokasi']
    )->name('konfigurasi.lokasi');

    Route::post(
        '/presensi/konfigurasi-lokasi',
        [PresensiController::class, 'updateKonfigurasiLokasi']
    )->name('konfigurasi.lokasi.update');

    // Laporan Presensi
    Route::get('/presensi/laporan', [PresensiController::class, 'laporan']);
    Route::get('/presensi/laporan/download', [PresensiController::class, 'downloadLaporan']);

    // PERSETUJUAN IZIN / SAKIT

    Route::get('/presensi/persetujuanizin', [PresensiController::class, 'persetujuanIzin'])
        ->name('presensi.persetujuanizin');

    Route::put('/presensi/persetujuanizin/{id}/setujui', [PresensiController::class, 'setujuiIzin'])
        ->name('presensi.setujuiizin');

    Route::put('/presensi/persetujuanizin/{id}/tolak', [PresensiController::class, 'tolakIzin'])
        ->name('presensi.tolakizin');
});
