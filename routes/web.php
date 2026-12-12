<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DaftarController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', [HomeController::class, 'index'])->name('home');


Route::get('/makanan', [DaftarController::class, 'index'])->name('makanan.index');
Route::get('/makanan/tambah', [DaftarController::class, 'create'])->name('makanan.create');
Route::post('/makanan/simpan', [DaftarController::class, 'store'])->name('makanan.store');
Route::get('/makanan/edit/{id}', [DaftarController::class, 'edit'])->name('makanan.edit');
Route::put('/makanan/update/{id}', [DaftarController::class, 'update'])->name('makanan.update');