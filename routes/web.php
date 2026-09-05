<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;

Route::get('/', [AssetController::class, 'index'])->name('dashboard');
Route::resource('assets', AssetController::class)->except(['index']);
