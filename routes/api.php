<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/login', [App\Http\Controllers\Auth\AuthController::class, 'login']);
});

Route::prefix('category')->group(function () {
    Route::get('', [App\Http\Controllers\Category\CategoryController::class, 'list']);
    Route::post('', [App\Http\Controllers\Category\CategoryController::class, 'create']);
    Route::patch('changeStatus/{id}', [App\Http\Controllers\Category\CategoryController::class, 'changeStatus']);
});
