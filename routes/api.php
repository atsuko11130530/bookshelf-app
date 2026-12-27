<?php

use App\Http\Controllers\Api\V1\BookController;
use App\Http\Controllers\Api\V1\GenreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    // 読み取り系（公開）
    Route::apiResource('books', BookController::class)->only(['index', 'show']);
    Route::get('genres', [GenreController::class, 'index']);

    // 書き込み系（Sanctum トークン認証が必要）
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('books', BookController::class)->only(['store', 'update', 'destroy']);
    });
});
