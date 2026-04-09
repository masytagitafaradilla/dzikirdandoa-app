<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoaController;

Route::get('/', [DoaController::class, 'index']);
Route::get('/detail/{id}', [DoaController::class, 'detail']);
