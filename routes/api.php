<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Category\CategoryController;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::prefix('')->group(function () {
    Route::post('/register',  [AuthController::class, 'register']);
    Route::post('/login',  [AuthController::class, 'login']);
    Route::post('/logout',  [AuthController::class, 'logout'])->middleware('auth:api');

    Route::apiResource('categories', CategoryController::class)->only(['store','update','destroy'])->middleware('auth:api');
    Route::apiResource('categories', CategoryController::class)->except(['store','update','destroy']);
    Route::get('categories-paginated/{count?}', [CategoryController::class,'indexPagination']);
});