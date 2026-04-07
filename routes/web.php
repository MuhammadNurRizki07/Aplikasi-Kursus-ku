<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PendaftaranController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::resource('jurusan', JurusanController::class);
Route::resource('peserta', PesertaController::class)->parameters(['peserta' => 'peserta']);
Route::resource('pendaftaran', PendaftaranController::class);
Route::patch('pendaftaran/{pendaftaran}/status', [PendaftaranController::class, 'updateStatus'])->name('pendaftaran.updateStatus');
