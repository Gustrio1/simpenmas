<?php

use App\Http\Controllers\ArsipController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\authController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\LuaranController;
use App\Http\Controllers\PenelitianSteper;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\BiayakelController;
use App\Http\Controllers\biayakomController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PenelitianController;
use App\Http\Controllers\ScopusSintaController;

Route::get('/', [authController::class, 'show'])->name('auth.show');
Route::post('/login', [authController::class, 'login'])->name('auth.login');
Route::post('/logout', [authController::class, 'logout'])->name('auth.logout');



// Route fakultas
Route::middleware(['auth', 'role:Admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard-admin');
    Route::get('/administrator/fakultas/data', [FakultasController::class, 'index'])->name('view-fakultas');
    Route::get('/administator/fakultas/data/tambah', [FakultasController::class, 'create'])->name('create.fakultas');
    Route::post('/administator/fakultas/data/tambah/baru', [FakultasController::class, 'store'])->name('store.fakultas');
    Route::get('/administator/fakultas/data/{fakultas}/edit', [FakultasController::class, 'edit'])->name('edit.fakultas');
    Route::put('/administator/fakultas/data/edit/{fakultas}/ubah', [FakultasController::class, 'ubah'])->name('ubah.fakultas');
    Route::delete('/administator/fakultas/data/hapus/{fakultas}', [FakultasController::class, 'hapus'])->name('hapus.fakultas');

    // Route Prodi
    Route::get('/administrator/prodi/data', [ProdiController::class, 'index'])->name('view-prodi');
    Route::get('/administrator/prodi/data/tambah', [ProdiController::class, 'create'])->name('create.prodi');
    Route::post('/administrator/prodi/data/tambah/baru', [ProdiController::class, 'store'])->name('store.prodi');
    Route::get('/administrator/prodi/data/{prodi}/edit', [ProdiController::class, 'edit'])->name('edit.prodi');
    Route::put('/administrator/prodi/data/edit/{prodi}/ubah', [ProdiController::class, 'ubah'])->name('ubah.prodi');
    Route::delete('/administrator/prodi/data/hapus/{prodi}', [ProdiController::class, 'hapus'])->name('hapus.prodi');

    // Route Pengajuan
    Route::get('/administrator/pengajuan/data', [PengajuanController::class, 'index'])->name('view-pengajuan');
    Route::get('/administrator/pengajuan/data/tambah', [PengajuanController::class, 'create'])->name('create.pengajuan');
    Route::post('/administrator/pengajuan/data/tambah/baru', [PengajuanController::class, 'store'])->name('store.pengajuan');
    Route::get('/administrator/pengajuan/data/{pengajuan}/edit', [PengajuanController::class, 'edit'])->name('edit.pengajuan');
    Route::put('/administrator/pengajuan/data/edit/{pengajuan}/ubah', [PengajuanController::class, 'ubah'])->name('ubah.pengajuan');
    Route::delete('/administrator/pengajuan/data/hapus/{pengajuan}', [PengajuanController::class, 'hapus'])->name('hapus.pengajuan');

    // Route Luaran
    Route::get('/administrator/luaran/data', [LuaranController::class, 'index'])->name('view-luaran');
    Route::get('/administrator/luaran/data/tambah', [LuaranController::class, 'create'])->name('create.luaran');
    Route::post('/administrator/luaran/data/tambah/baru', [LuaranController::class, 'store'])->name('store.luaran');
    Route::get('/administrator/luaran/data/{luaran}/edit', [LuaranController::class, 'edit'])->name('edit.luaran');
    Route::put('/administrator/luaran/data/edit/{luaran}/ubah', [LuaranController::class, 'ubah'])->name('ubah.luaran');
    Route::delete('/administrator/luaran/data/hapus/{luaran}', [LuaranController::class, 'hapus'])->name('hapus.luaran');

    // biaya kelompok
    Route::get('/administrator/biaya-kelompok/data', [BiayakelController::class, 'index'])->name('view-biayakel');
    Route::get('/administrator/biaya-kelompok/data/tambah', [BiayakelController::class, 'create'])->name('create.biayakel');
    Route::post('/administrator/biaya-kelompok/data/tambah/baru', [BiayakelController::class, 'store'])->name('store.biayakel');
    Route::get('/administrator/biaya-kelompok/data/{biayakel}/edit', [BiayakelController::class, 'edit'])->name('edit.biayakel');
    Route::put('/administrator/biaya-kelompok/data/edit/{biayakel}/ubah', [BiayakelController::class, 'ubah'])->name('ubah.biayakel');
    Route::delete('/administrator/biaya-kelompok/data/hapus/{biayakel}', [BiayakelController::class, 'hapus'])->name('hapus.biayakel');

    // biaya komponen
    Route::get('/administrator/biaya-komponen/data', [biayakomController::class, 'index'])->name('view-biayakom');
    Route::get('/administrator/biaya-komponen/data/tambah', [biayakomController::class, 'create'])->name('create.biayakom');
    Route::post('/administrator/biaya-komponen/data/tambah/baru', [biayakomController::class, 'store'])->name('store.biayakom');
    Route::get('/administrator/biaya-komponen/data/{biayakom}/edit', [biayakomController::class, 'edit'])->name('edit.biayakom');
    Route::put('/administrator/biaya-komponen/data/edit/{biayakom}/ubah', [biayakomController::class, 'ubah'])->name('ubah.biayakom');
    Route::delete('/administrator/biaya-komponen/data/hapus/{biayakom}', [biayakomController::class, 'hapus'])->name('hapus.biayakom');

    // Route Dosen
    Route::get('administrator/dosen/data', [DosenController::class, 'index'])->name('dosen-view');
    Route::get('administrator/dosen/data/identitas/{identitas}', [DosenController::class, 'identitas'])->name('identitas');
    Route::get('administrator/dosen/data/tambah', [DosenController::class, 'create'])->name('create.dosen');
    Route::post('administrator/dosen/data/tambah/baru', [DosenController::class, 'store'])->name('store.dosen');
    Route::get('administrator/dosen/data/{dosen}/edit', [DosenController::class, 'edit'])->name('edit.dosen');
    Route::put('administrator/dosen/data/edit/{dosen}/ubah', [DosenController::class, 'ubah'])->name('ubah.dosen');
    Route::delete('administrator/dosen/data/hapus', [DosenController::class, 'hapus'])->name('hapus.dosen');

    // route users
    Route::get('/administrator/users/data', [UsersController::class, 'index'])->name('users-view');
    Route::get('/administrator/users/tambah', [UsersController::class, 'create'])->name('create.users');
    Route::post('/administrator/users/tambah/baru', [UsersController::class, 'store'])->name('store.users');
    Route::get('/administrator/users/data/{users}/edit', [UsersController::class, 'edit'])->name('edit.users');
    Route::put('/administrator/users/data/{users}/ubah', [UsersController::class, 'ubah'])->name('ubah.users');
    Route::delete('/administrator/users/data/{users}/ubah', [UsersController::class, 'hapus'])->name('hapus.users');

    Route::get('/administrator/mitra/data', [MitraController::class, 'index'])->name('view-mitra');
    Route::get('/administrator/mitra/tambah', [MitraController::class, 'create'])->name('create.mitra');
    Route::post('/administrator/mitra/tambah/baru', [MitraController::class, 'store'])->name('store.mitra');
    Route::get('/administrator/mitra/data/{mitra}/edit', [MitraController::class, 'edit'])->name('edit.mitra');
    Route::put('/administrator/mitra/data/{mitra}/ubah', [MitraController::class, 'ubah'])->name('ubah.mitra');
    Route::delete('/administrator/mitra/data/{mitra}/ubah', [MitraController::class, 'hapus'])->name('hapus.mitra');

    Route::get('/administrator/periode/data', [PeriodeController::class, 'index'])->name('view-periode');
    Route::get('/administrator/periode/tambah', [PeriodeController::class, 'create'])->name('create.periode');
    Route::post('/administrator/periode/tambah/baru', [PeriodeController::class, 'store'])->name('store.periode');
    Route::get('/administrator/periode/data/{periode}/edit', [PeriodeController::class, 'edit'])->name('edit.periode');
    Route::put('/administrator/periode/data/{periode}/ubah', [PeriodeController::class, 'ubah'])->name('ubah.periode');
    Route::delete('/administrator/periode/data/{periode}/ubah', [PeriodeController::class, 'hapus'])->name('hapus.periode');

    Route::get('/administrator/scopus-sinta/data', [ScopusSintaController::class, 'index'])->name('view-artikel');
    Route::get('/administrator/scopus-sinta/tambah', [ScopusSintaController::class, 'create'])->name('create.artikel');
    Route::post('/administrator/scopus-sinta/tambah/baru', [ScopusSintaController::class, 'store'])->name('store.artikel');
    Route::get('/administrator/scopus-sinta/data/{artikel}/edit', [ScopusSintaController::class, 'edit'])->name('edit.artikel');
    Route::put('/administrator/scopus-sinta/data/{artikel}/ubah', [ScopusSintaController::class, 'ubah'])->name('ubah.artikel');
    Route::delete('/administrator/scopus-sinta/data/{artikel}/ubah', [ScopusSintaController::class, 'hapus'])->name('hapus.artikel');
});


Route::middleware(['auth', 'role:Dosen'])->group(function () {
    Route::get('/cek-session', function () {
        return session()->all();
    });
    Route::get('/administrator/biodata/data', [DosenController::class, 'biodata'])->name('biodata-view');

    // ======================
    // STEPPER PENELITIAN
    // ======================
    Route::prefix('administrator/penelitian')->group(function () {

        Route::get('step/{step}', [PenelitianSteper::class, 'index'])
            ->name('penelitian.step');

        Route::post('step1/save', [PenelitianSteper::class, 'storeStep1'])
            ->name('penelitian.step1.save');

        Route::post('step2/save', [PenelitianSteper::class, 'storeStep2'])
            ->name('penelitian.step2.save');

        Route::post('step3/save', [PenelitianSteper::class, 'storeStep3'])
            ->name('penelitian.step3.save');

        Route::post('step4/save', [PenelitianSteper::class, 'storeStep4'])
            ->name('penelitian.step4.save');

        Route::post('finish', [PenelitianSteper::class, 'finish'])
            ->name('penelitian.finish');

        Route::get('hapus-anggota/{index}', [PenelitianSteper::class, 'hapusAnggota'])
            ->name('penelitian.hapus-anggota');
    });

    Route::get('/administrator/arsip/data', [ArsipController::class, 'index'])->name('view-arsip');
    Route::get('/administrator/arsip/tambah', [ArsipController::class, 'create'])->name('create.arsip');
    Route::post('/administrator/arsip/tambah/baru', [ArsipController::class, 'store'])->name('store.arsip');
    Route::get('/administrator/arsip/data/{arsip}/edit', [ArsipController::class, 'edit'])->name('edit.arsip');
    Route::put('/administrator/arsip/data/{arsip}/ubah', [ArsipController::class, 'ubah'])->name('ubah.arsip');
    Route::delete('/administrator/arsip/data/{arsip}/ubah', [ArsipController::class, 'hapus'])->name('hapus.arsip');
});
