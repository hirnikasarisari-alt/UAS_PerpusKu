<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookApiController;

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::apiResource('books', BookApiController::class);

    Route::post('/borrowings', [BookApiController::class, 'borrow']);

});

use App\Http\Controllers\AuthController;

Route::post('/v1/login', [AuthController::class, 'apiLogin']);

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    // Route API buku dan peminjaman tetap di sini
});