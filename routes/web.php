<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DaftarController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\GiziController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/home', [HomeController::class, 'index'])->name('home');

Route::resource('kategori', KategoriController::class)
    ->only(['index', 'store', 'show', 'edit', 'update', 'destroy'])
    ->parameters(['kategori' => 'kategori']);

Route::post('/kategori/{kategori}/makanan', [KategoriController::class, 'storeMakanan'])
    ->name('kategori.makanan.store');
    Route::delete('/kategori/{kategori}/makanan/{makanan}', [
    KategoriController::class,
    'destroyMakanan',
])->name('kategori.makanan.destroy');
Route::get('/kategori/{kategori}/makanan/{makanan}/edit', [
    KategoriController::class,
    'editMakanan',
])->name('kategori.makanan.edit');

Route::put('/kategori/{kategori}/makanan/{makanan}', [
    KategoriController::class,
    'updateMakanan',
])->name('kategori.makanan.update');

Route::get('/makanan', [DaftarController::class, 'index'])->name('makanan.index');
Route::get('/makanan/tambah', [DaftarController::class, 'create'])->name('makanan.create');
Route::post('/makanan/simpan', [DaftarController::class, 'store'])->name('makanan.store');
Route::get('/makanan/edit/{id}', [DaftarController::class, 'edit'])->name('makanan.edit');
Route::put('/makanan/update/{id}', [DaftarController::class, 'update'])->name('makanan.update');
Route::delete('/makanan/{id}', [DaftarController::class, 'destroy'])->name('makanan.destroy');


Route::resource('recipes', RecipeController::class);
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::resource('gizis', GiziController::class);