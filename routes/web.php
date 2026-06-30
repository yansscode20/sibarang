<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\SoapController;

Route::get('/', [DashboardController::class,'index']);

Route::resource('barang', BarangController::class);
Route::resource('kategori', KategoriController::class);
Route::resource('lokasi', LokasiController::class);

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::match(['GET','POST'], '/soap/server', [SoapController::class,'server']);
Route::get('/soap/client', [SoapController::class,'client']);