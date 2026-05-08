<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PerusahaanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Perusahaan CRUD Routes
Route::resource('perusahaan', PerusahaanController::class);
