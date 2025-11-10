<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DiskonController;
use App\Http\Controllers\DetailController;
use App\Http\Controllers\DetailTransaksiController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;


Route::get('/', function () {
    return view('auth.login');
});

//login
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/actionLogin', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::post('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

Route::middleware('auth')->group(function(){

// dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

// pembeli
Route::get('/pembeli', [PembeliController::class, 'index'])->name('pembeli.index');
Route::get('/pembeli/tambah', [PembeliController::class, 'create'])->name('pembeli.create');
Route::post('/pembeli/simpan', [PembeliController::class, 'store'])->name('pembeli.store');
Route::get('/pembeli/edit/{id}', [PembeliController::class, 'edit'])->name('pembeli.edit');
Route::put('/pembeli/update/{id}', [PembeliController::class, 'update'])->name('pembeli.update');
Route::delete('/pembeli/hapus/{id}', [PembeliController::class, 'destroy'])->name('pembeli.destroy');

// buku
Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
Route::get('/buku/tambah', [BukuController::class, 'create'])->name('buku.create');
Route::post('/buku/simpan', [BukuController::class, 'store'])->name('buku.store');
Route::get('/buku/edit/{id}', [BukuController::class, 'edit'])->name('buku.edit');
Route::put('/buku/update/{id}', [BukuController::class, 'update'])->name('buku.update');
Route::delete('/buku/hapus/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');

// kasir
Route::get('/kasir', [KasirController::class, 'index'])->name('kasir.index');
Route::get('/kasir/tambah', [KasirController::class, 'create'])->name('kasir.create');
Route::post('/kasir/simpan', [KasirController::class, 'store'])->name('kasir.store');
Route::get('/kasir/edit/{id}', [KasirController::class, 'edit'])->name('kasir.edit');
Route::put('/kasir/update/{id}', [KasirController::class, 'update'])->name('kasir.update');
Route::delete('/kasir/hapus/{id}', [KasirController::class, 'destroy'])->name('kasir.destroy');

//jenis
Route::get('/jenis',[JenisController::class,'index'])->name('jenis.index');
Route::get('/jenis/tambah', [JenisController::class, 'create'])->name('jenis.create');
Route::post('/jenis/simpan', [JenisController::class, 'store'])->name('jenis.store');
Route::get('/jenis/edit{id}', [JenisController::class, 'edit'])->name('jenis.edit');
Route::put('/jenis/update{id}', [JenisController::class, 'update'])->name('jenis.update');
Route::delete('/jenis/hapus{id}',[JenisController::class, 'destroy'])->name('jenis.destroy');

//transaksi
Route::get('/transaksi/{id}/detail', [TransaksiController::class, 'showDetail'])->name('transaksi.detail');
Route::get('/transaksi',[TransaksiController::class,'index'])->name('transaksi.index');
Route::get('/transaksi/tambah', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('/transaksi/simpan', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('/transaksi/edit{id}', [TransaksiController::class, 'edit'])->name('transaksi.edit');
Route::put('/transaksi/update{id}', [TransaksiController::class, 'update'])->name('transaksi.update');
Route::delete('/transaksi/hapus{id}',[TransaksiController::class, 'destroy'])->name('transaksi.destroy');
Route::get('/transaksi/{id}/cetak', [TransaksiController::class, 'cetakStruk'])->name('transaksi.cetak');

//detail
Route::get('/detail',[detailController::class,'index'])->name('detail.index');
Route::get('/detail/tambah', [detailController::class, 'create'])->name('detail.create');
Route::post('/detail/simpan', [detailController::class, 'store'])->name('detail.store');
Route::get('/detail/edit{id}', [detailController::class, 'edit'])->name('detail.edit');
Route::put('/detail/update{id}', [detailController::class, 'update'])->name('detail.update');
Route::delete('/detail/hapus{id}',[detailController::class, 'destroy'])->name('detail.destroy');

//diskon
Route::get('/diskon', [DiskonController::class, 'index'])->name('diskon.index');
Route::get('/diskon/tambah', [DiskonController::class, 'create'])->name('diskon.create');
Route::post('/diskon/simpan', [DiskonController::class, 'store'])->name('diskon.store');
Route::get('/diskon/edit/{id}', [DiskonController::class, 'edit'])->name('diskon.edit');
Route::put('/diskon/update/{id}', [DiskonController::class, 'update'])->name('diskon.update');
Route::delete('/diskon/hapus/{id}', [DiskonController::class, 'destroy'])->name('diskon.destroy');

});
