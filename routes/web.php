<?php

use App\Http\Controllers\SijController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PimpinanController;
use App\Http\Controllers\PrajuritController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
Route::get('/admin/tambah', [AdminController::class, 'create'])->name('admin.create');
Route::post('/admin/simpan', [AdminController::class, 'store'])->name('admin.store');
Route::get('/admin/edit/{id}', [AdminController::class, 'edit'])->name('admin.edit');
Route::post('/admin/update/{id}', [AdminController::class, 'update'])->name('admin.update');
Route::get('/admin/hapus/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');


Route::get('/prajurit', [PrajuritController::class, 'index'])->name('prajurit.index');
Route::get('/prajurit/tambah', [PrajuritController::class, 'create'])->name('prajurit.create');
Route::post('/prajurit/simpan', [PrajuritController::class, 'store'])->name('prajurit.store');
Route::get('/prajurit/edit/{id}', [PrajuritController::class, 'edit'])->name('prajurit.edit');
Route::post('/prajurit/update/{id}', [PrajuritController::class, 'update'])->name('prajurit.update');
Route::get('/prajurit/hapus/{id}', [PrajuritController::class, 'destroy'])->name('prajurit.destroy');


Route::get('/pimpinan', [PimpinanController::class, 'index'])->name('pimpinan.index');
Route::get('/pimpinan/tambah', [PimpinanController::class, 'create'])->name('pimpinan.create');
Route::post('/pimpinan/simpan', [PimpinanController::class, 'store'])->name('pimpinan.store');
Route::get('/pimpinan/edit/{id}', [PimpinanController::class, 'edit'])->name('pimpinan.edit');
Route::post('/pimpinan/update/{id}', [PimpinanController::class, 'update'])->name('pimpinan.update');
Route::get('/pimpinan/hapus/{id}', [PimpinanController::class, 'destroy'])->name('pimpinan.destroy');

Route::get('/sij', [SijController::class, 'index'])->name('sij.index');
Route::get('/sij/tambah', [SijController::class, 'create'])->name('sij.create');
Route::post('/sij/simpan', [SijController::class, 'store'])->name('sij.store');
Route::get('/sij/hapus/{id}', [SijController::class, 'destroy'])->name('sij.destroy');
Route::get('/sij/edit/{id}', [SijController::class, 'edit'])->name('sij.edit');
Route::post('/sij/update/{id}', [SijController::class, 'update'])->name('sij.update');
Route::post('/sij/status/{id}', [SijController::class, 'updateStatus'])->name('sij.status');
Route::get('/sij/cetak/{id}', [SijController::class, 'cetak'])->name('sij.cetak');

Route::get('/prajurit/ajukan', [SijController::class, 'formPrajurit'])->name('prajurit.ajukan');
Route::post('/prajurit/ajukan', [SijController::class, 'storePrajurit'])->name('prajurit.ajukan.store');

});