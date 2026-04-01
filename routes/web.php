<?php

use App\Http\Controllers\AlatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PersetujuanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// LOGIN (guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'login_proses'])->name('login_proses');
});

Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ADMIN
Route::prefix('admin')->name('admin.')->middleware(['auth','role:admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('petugas', UserController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('alat', AlatController::class);
        Route::resource('peminjaman', PeminjamanController::class);

        Route::get('pengembalian/create/{peminjaman}', [PengembalianController::class, 'create'])
    ->name('pengembalian.create');
       Route::resource('pengembalian', PengembalianController::class)->except(['create']);

      


        Route::get('log-aktivitas', [LogAktivitasController::class, 'index'])
    ->name('logaktivitas');
       
        Route::delete('log-aktivitas/{id}', [LogAktivitasController::class, 'destroy'])
    ->name('log.destroy');

Route::delete('log-aktivitas', [LogAktivitasController::class, 'clear'])
    ->name('log.clear');

        
    });

Route::prefix('petugas')->name('petugas.')->middleware(['auth','role:petugas'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'petugas'])->name('dashboard');

         Route::get('/petugas/persetujuan', [PersetujuanController::class, 'index'])
        ->name('peminjaman.index');

    Route::put('/petugas/persetujuan/{id}', [PersetujuanController::class, 'setujui'])
        ->name('peminjaman.setujui');

     Route::get('/petugas/monitoring-pengembalian', [PersetujuanController::class,'monitoring'])->name('pengembalian.index');

      Route::get('/petugas/laporan',[PersetujuanController::class,'laporan'])->name('laporan.index');

    Route::get('/petugas/laporan/cetak',[PersetujuanController::class,'cetak'])->name('laporan.cetak');


});


Route::prefix('peminjam')->name('peminjam.')->middleware(['auth','role:peminjam'])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'peminjam'])->name('dashboard');

         Route::get('/alat', [PeminjamController::class,'alat'])
            ->name('alat.index');

        Route::get('/peminjaman', [PeminjamController::class,'peminjaman'])
            ->name('peminjaman.index');

        Route::get('/peminjaman/create/{alat_id}', [PeminjamController::class,'create'])
            ->name('peminjaman.create');

        Route::post('/peminjaman/store', [PeminjamController::class,'store'])
            ->name('peminjaman.store');

         Route::get('/pengembalian', [PeminjamController::class,'pengembalian'])
            ->name('pengembalian.index');

        Route::post('/pengembalian/{id}', [PeminjamController::class,'kembalikan'])
            ->name('pengembalian.kembalikan');

        

});

