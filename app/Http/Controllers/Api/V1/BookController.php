<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexBookRequest;
use App\Http\Requests\Api\V1\StoreBookRequest;
use App\Http\Requests\Api\V1\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

/**
 * 書籍公開APIコントローラー
 */
class BookController extends Controller
{
    /**
     * 書籍一覧を取得
     *
     * @param  IndexBookRequest  $request
     * @return AnonymousResourceCollection
     */
    public function index(IndexBookRequest $request): AnonymousResourceCollection
    {
        $query = Book::with(['genres', 'user'])
            ->withCount('reviews')
            ->withAvg('reviews', 'rating');

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('author', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('genre')) {
            $genreId = $request->input('genre');
            $query->whereHas('genres', function ($q) use ($genreId) {
                $q->where('genres.id', $genreId);
            });
        }

        $perPage = (int) $request->input('per_page', 20);
        if ($perPage < 1 || $perPage > 100) {
            $perPage = 20;
        }

        $books = $query->latest()->paginate($perPage);

        return BookResource::collection($books);
    }

    /**
     * 書籍を新規登録
     *
     * @param  StoreBookRequest  $request
     * @return JsonResponse
     */
    public function store(StoreBookRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $genreIds = $validated['genres'];
        unset($validated['genres']);

        // 認証済みユーザーのIDを自動設定
        $validated['user_id'] = $request->user()->id;

        $book = Book::create($validated);
        $book->genres()->sync($genreIds);
        $book->load(['genres', 'user']);

        return (new BookResource($book))
            ->additional(['message' => '書籍を登録しました。'])
            ->response()
            ->setStatusCode(201);
    }

    /**
     * 書籍詳細を取得
     *
     * @param  Book  $book
     * @return BookResource
     */
    public function show(Book $book): BookResource
    {
        $book->load(['genres', 'user', 'reviews.user'])
            ->loadCount('reviews')
            ->loadAvg('reviews', 'rating');

        return new BookResource($book);
    }

    /**
     * 書籍情報を更新
     *
     * @param  UpdateBookRequest  $request
     * @param  Book  $book
     * @return BookResource
     */
    public function update(UpdateBookRequest $request, Book $book): BookResource
    {
        // 所有者のみ更新可能（BookPolicy::update）
        $this->authorize('update', $book);

        $validated = $request->validated();
        $genreIds = $validated['genres'];
        unset($validated['genres']);

        $book->update($validated);
        $book->genres()->sync($genreIds);
        $book->load(['genres', 'user']);

        return (new BookResource($book))
            ->additional(['message' => '書籍情報を更新しました。']);
    }

    /**
     * 書籍を削除
     *
     * @param  Book  $book
     * @return Response
     */
    public function destroy(Book $book): Response
    {
        // 所有者のみ削除可能（BookPolicy::delete）
        $this->authorize('delete', $book);

        $book->delete();

        return response()->noContent();
    }
}