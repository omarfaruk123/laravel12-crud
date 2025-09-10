<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;


// User routes
Route::resource('users', UserController::class);

// Product routes  
Route::resource('products', ProductController::class);

Route::get('/', function () {
    return view('welcome');
});
