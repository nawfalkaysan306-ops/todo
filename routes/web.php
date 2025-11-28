<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DaftarTugasController;
use App\Http\Controllers\TugasController;

// Halaman daftar semua list tugas
Route::get('/', [DaftarTugasController::class, 'index'])->name('daftar.index');

// CRUD Daftar Tugas
Route::get('/daftar/create', [DaftarTugasController::class, 'create'])->name('daftar.create');
Route::post('/daftar', [DaftarTugasController::class, 'store'])->name('daftar.store');
Route::get('/daftar/{id}/edit', [DaftarTugasController::class, 'edit'])->name('daftar.edit');
Route::put('/daftar/{id}', [DaftarTugasController::class, 'update'])->name('daftar.update');
Route::delete('/daftar/{id}', [DaftarTugasController::class, 'destroy'])->name('daftar.destroy');

// TASK ROUTING
Route::post('/tugas/{daftarId}', [TugasController::class, 'store'])->name('tugas.store');
Route::put('/tugas/{id}', [TugasController::class, 'update'])->name('tugas.update');
Route::delete('/tugas/{id}', [TugasController::class, 'destroy'])->name('tugas.destroy');
Route::put('/tugas/{id}/selesai', [TugasController::class, 'selesai'])->name('tugas.selesai');

// Menampilkan semua tugas
Route::get('/semua-tugas', [TugasController::class, 'semua'])->name('tugas.semua');
