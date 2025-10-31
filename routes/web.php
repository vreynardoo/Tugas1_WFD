<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;

Route::get('/', [WebController::class, 'home'])->name('home');
Route::get('/katalog', [WebController::class, 'katalog'])->name('katalog');
Route::get('/detail/{id}', [WebController::class, 'detail'])->name('detail');
