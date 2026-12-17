<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PromoController;

Route::get('/', function () {
    return redirect()->route('promos.index');
});

Route::resource('promos', PromoController::class);