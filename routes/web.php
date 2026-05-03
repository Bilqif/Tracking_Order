<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\TrackingCotroller;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ClientPortalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

route::get('/login', [LoginController::class, 'showLogin'])->name('login');
route::post('/login', [LoginController::class, 'actionLogin'])->name('actionLogin');
route::post('/logout', [LoginController::class, 'actionLogout'])->name('actionLogout');

Route::get('/client-portal/login', [ClientPortalController::class, 'showLogin'])->name('portal.login');
Route::post('/client-portal/login', [ClientPortalController::class, 'login'])->name('portal.login.submit');
Route::post('/client-portal/logout', [ClientPortalController::class, 'logout'])->name('portal.logout');

Route::middleware(['auth:client'])->prefix('client-portal')->name('portal.')->group(function () {
    Route::get('/', [ClientPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/trackings-data', [ClientPortalController::class, 'trackingsData'])->name('trackings.data');
    Route::get('/profil', [ClientPortalController::class, 'profil'])->name('profil');
    Route::get('/pesanan/{tracking}/konfirmasi-penerimaan', [ClientPortalController::class, 'receiptForm'])->name('tracking.receipt');
    Route::post('/pesanan/{tracking}/konfirmasi-penerimaan', [ClientPortalController::class, 'receiptStore'])->name('tracking.receipt.store');
});

route::middleware(['auth'])->group(function () {

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

route::get('/profil-operator', [ProfileController::class, 'operator'])->name('operator.profil');

route::get('/user', [UserController::class, 'index'])->name('user.index');
route::get('/user/tambah', [UserController::class, 'create'])->name('user.create');
route::post('/user/simpan', [UserController::class, 'store'])->name('user.store');
route::get('/user/edit{id}', [UserController::class, 'edit'])->name('user.edit');
route::post('/user/update{id}', [UserController::class, 'update'])->name('user.update');
route::get('/user/hapus{id}', [UserController::class, 'destroy'])->name('user.destroy');

route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');
route::post('/barang/simpan', [BarangController::class, 'store'])->name('barang.store');
route::get('/barang/edit{id}', [BarangController::class, 'edit'])->name('barang.edit');
route::post('/barang/update{id}', [BarangController::class, 'update'])->name('barang.update');
route::get('/barang/hapus{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

route::get('/client', [ClientController::class, 'index'])->name('client.index');
route::get('/client/tambah', [ClientController::class, 'create'])->name('client.create');
route::post('/client/simpan', [ClientController::class, 'store'])->name('client.store');
route::get('/client/edit{id}', [ClientController::class, 'edit'])->name('client.edit');
route::post('/client/update{id}', [ClientController::class, 'update'])->name('client.update');
route::get('/client/hapus{id}', [ClientController::class, 'destroy'])->name('client.destroy');

route::get('/tracking', [TrackingCotroller::class, 'index'])->name('tracking.index');
route::get('/tracking/tambah', [TrackingCotroller::class, 'create'])->name('tracking.create');
route::post('/tracking/simpan', [TrackingCotroller::class, 'store'])->name('tracking.store');
route::get('/tracking/edit{id}', [TrackingCotroller::class, 'edit'])->name('tracking.edit');
route::post('/tracking/update{id}', [TrackingCotroller::class, 'update'])->name('tracking.update');
route::get('/tracking/hapus{id}', [TrackingCotroller::class, 'destroy'])->name('tracking.destroy');
route::post('/tracking/status{id}', [TrackingCotroller::class, 'updateStatus'])->name('tracking.updateStatus');
route::get('/tracking/bukti-penerimaan{id}', [TrackingCotroller::class, 'showReceipt'])->name('tracking.receipt');

});