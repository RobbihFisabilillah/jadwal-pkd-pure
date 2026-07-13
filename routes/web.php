<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\EmployeeController;

// Rute Dashboard & Penjadwalan Utama
Route::get('/', [ScheduleController::class, 'index'])->name('dashboard');
Route::post('/reset', [ScheduleController::class, 'reset'])->name('jadwal.reset');
Route::post('/extend', [ScheduleController::class, 'extend'])->name('jadwal.extend');

// Rute Simpan Perubahan Jadwal Manual (Geser/Edit di Dashboard)
Route::post('/update-manual', [ScheduleController::class, 'updateManual'])->name('jadwal.update.manual');

// Rute Rekapitulasi Bulanan
Route::get('/rekap', [ScheduleController::class, 'rekap'])->name('jadwal.rekap');

// Rute Kelola Pegawai (Tambah, Edit, Hapus Pegawai)
Route::resource('employees', EmployeeController::class);