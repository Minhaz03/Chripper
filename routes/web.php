<?php

use App\Http\Controllers\chirpController;
use Illuminate\Support\Facades\Route;

Route::get('/', [chirpController::class,'index']);
