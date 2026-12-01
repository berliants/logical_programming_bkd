<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UbahStringController;

Route::get('/soal-1', [UbahStringController::class, 'soal1']);
Route::get('/soal-2', [UbahStringController::class, 'soal2']);