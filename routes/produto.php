<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('inde');
});

Route::get('/produto-salvar', [ProductController::class, "index"]);
