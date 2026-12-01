<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\ImageController;

Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::get('/produk/{id}', [FrontendController::class, 'produk'])->name('produk.detail');

// Checkout & pembayaran QRIS (semua aksi pembayaran memakai method POST)
Route::post('/checkout/{id}', [FrontendController::class, 'checkout'])->name('checkout');
Route::get('/pembayaran/{id}', [FrontendController::class, 'pembayaran'])->name('pembayaran');
Route::post('/pembayaran/{id}/konfirmasi', [FrontendController::class, 'konfirmasiPembayaran'])->name('pembayaran.konfirmasi');
Route::get('/qris/unduh', [FrontendController::class, 'unduhQris'])->name('qris.unduh');
Route::get('/success', [FrontendController::class, 'success'])->name('success');

// Route untuk gambar
Route::get('/gambar/{path}', [ImageController::class, 'show'])->name('gambar.show')->where('path', '.*');
