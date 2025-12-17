<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FilmController;

Route::get('/', [AdminController::class, 'index'])->name('dashboard');
Route::get('/datatable', [AdminController::class, 'datatable'])->name('datatable');

Route::resource('/film', FilmController::class);
