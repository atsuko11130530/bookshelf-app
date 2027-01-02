<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReadingPlanController;
use Illuminate\Support\Facades\Route;


// トップページ（書籍一覧へリダイレクト）
Route::get('/', function () {
    return redirect()->route('books.index');
});

// 認証必須のルート（/books/create を /books/{book} より先に定義する）
Route::middleware('auth')->group(function () {

    // 書籍管理（作成・編集・削除）
    Route::resource('books', BookController::class)->only([
        'create',
        'store',
        'edit',
        'update',
        'destroy'
    ]);

    // ISBN 検索（Google Books API 連携）
    Route::get('/books/isbn/{isbn}', [BookController::class, 'fetchByIsbn'])->name('books.fetch-isbn');

    // ジャンル管理（一覧・作成・編集・削除）
    Route::resource('genres', GenreController::class)->except(['show']);

    // レビュー管理（投稿・編集・更新・削除）
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // レビューいいね（トグル）
    Route::post('/reviews/{review}/like', [ReviewController::class, 'like'])->name('reviews.like');

    // お気に入り（一覧・トグル）
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/books/{book}/favorites', [FavoriteController::class, 'toggle'])->name('favorites.toggle');

    // マイ読書レポート
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // 読書計画
    Route::patch('/reading-plans/{readingPlan}/complete', [ReadingPlanController::class, 'complete'])
        ->name('reading-plans.complete');
    Route::resource('reading-plans', ReadingPlanController::class)
        ->except(['show']);

    // 通知
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

});

// 公開ルート（ゲストも閲覧可能）
Route::resource('books', BookController::class)->only([
    'index',
    'show'
]);
Route::resource('genres', GenreController::class)->only([
    'show'
]);
Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');
