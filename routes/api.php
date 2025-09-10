<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


// Health check endpoint
Route::get('/health', function () {
    return response()->json(['status' => 'OK', 'time' => now()]);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
