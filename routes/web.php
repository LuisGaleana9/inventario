<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return ('Hola');
});

Route::resource('products', ProductController::Class);
