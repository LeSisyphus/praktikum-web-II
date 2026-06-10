<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PraktikumController;

Route::get('/', [PraktikumController::class, 'beranda'])->name('beranda');
Route::get('/profil', [PraktikumController::class, 'profil'])->name('profil');
Route::get('/pengalaman/{slug}', [PraktikumController::class, 'detailPengalaman'])->name('pengalaman.detail');
