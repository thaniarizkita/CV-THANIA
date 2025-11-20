<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CVController;

Route::get('/', [CVController::class, 'welcome'])->name('welcome');
Route::get('/cv', [CVController::class, 'index'])->name('cv.index');
Route::get('/pendidikan', [CVController::class, 'pendidikan'])->name('cv.pendidikan');
Route::get('/pengalaman', [CVController::class, 'pengalaman'])->name('cv.pengalaman');
Route::get('/keahlian', [CVController::class, 'keahlian'])->name('cv.keahlian');
Route::get('/portofolio', [CVController::class, 'portofolio'])->name('cv.portofolio');