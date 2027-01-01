<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use App\Models\Genre;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;


/**
 * 書籍管理コントローラー
 */
class BookController extends Controller
{
    /**
     * 書籍一覧画面を表示
     *
     * @param  Request  $request
     * @return View
     */
    public function index(Request $request): View
    {
        $query = Book::with(['genres'])
            ->withAvg('reviews', 'rating');

        // キーワード検索（タイトル・著者の部分一致）
        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('author', 'like', "%{$keyword}%");
            });
        }

        // ジャンルフィルタ
        if ($request->filled('genre')) {
            $genreId = $request->input('genre');
            $query->whereHas('genres', function ($q) use ($genreId) {
                $q->where('genres.id', $genreId);
            });
        }

        // ソート（latest / newest どちらも default で新しい順にする）
        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'oldest' => $query->oldest(),
            'title' => $query->orderBy('title'),
            'rating' => $query->orderByDesc('reviews_avg_rating'),
            default => $query->latest(),
        };

        /** @var \Illuminate\Pagination\LengthAwarePaginator $books */
        $books = $query->paginate(10);
        $books->withQueryString();
        
        $genres = Genre::all();

        return view('books.index', compact('books', 'genres'));
    }

    /**
     * 書籍登録画面を表示
     *
     * @return View
     */
    public function create(): View
    {
        $genres = Genre::all();

        return view('books.create', compact('genres'));
    }

    /**
     * 書籍を新規登録
     *
     * @param  StoreBookRequest  $request
     * @return RedirectResponse
     */
    public function store(StoreBookRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $genreIds = $validated['genres'];
        unset($validated['genres']);

        $validated['user_id'] = Auth::id();

        $book = Book::create($validated);
        $book->genres()->sync($genreIds);

        return redirect()
            ->route('books.index')
            ->with('success', '書籍を登録しました。');
    }

    /**
     * 書籍詳細画面を表示
     *
     * @param  Book  $book
     * @return View
     */
    public function show(Book $book): View
    {
        $book->load(['genres', 'user', 'reviews.user', 'reviews.likedByUsers']);

        return view('books.show', compact('book'));
    }

    /**
     * 書籍編集画面を表示
     *
     * @param  Book  $book
     * @return View
     */
    public function edit(Book $book): View
    {
        $this->authorize('update', $book);

        $genres = Genre::all();

        return view('books.edit', compact('book', 'genres'));
    }

    /**
     * 書籍情報を更新
     *
     * @param  UpdateBookRequest  $request
     * @param  Book  $book
     * @return RedirectResponse
     */
    public function update(UpdateBookRequest $request, Book $book): RedirectResponse
    {
        $this->authorize('update', $book);

        $validated = $request->validated();
        $genreIds = $validated['genres'];
        unset($validated['genres']);

        $book->update($validated);
        $book->genres()->sync($genreIds);

        return redirect()
            ->route('books.show', $book)
            ->with('success', '書籍情報を更新しました。');
    }

    /**
     * 書籍を削除
     *
     * @param  Book  $book
     * @return RedirectResponse
     */
    public function destroy(Book $book): RedirectResponse
    {
        $this->authorize('delete', $book);

        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', '書籍を削除しました。');
    }

    /**
     * ISBN をもとに Google Books API から書籍情報を取得（JSON返却）
     *
     * @param  string  $isbn
     * @return JsonResponse
     */
    public function fetchByIsbn(string $isbn): JsonResponse
    {
        // ハイフンを除去
        $cleanIsbn = str_replace('-', '', $isbn);

        // 1. 13桁の数字かチェック（※文言・ステータスコードは回答後に調整可能）
        if (! preg_match('/^\d{13}$/', $cleanIsbn)) {
            return response()->json([
                'error' => 'ISBNは13桁で入力してください。',
            ], 400);
        }

        // 2. Google Books API を呼び出し
        $response = Http::timeout(10)->get('https://www.googleapis.com/books/v1/volumes', [
            'q' => "isbn:{$cleanIsbn}",
        ]);

        // クォータ超過（429）
        if ($response->status() === 429) {
            return response()->json([
                'error' => 'Google Books API のクォータを超過しました。.env に GOOGLE_BOOKS_API_KEY を設定してください。',
            ], 429);
        }

        // API通信エラー（500）
        if ($response->failed()) {
            return response()->json([
                'error' => 'API通信エラーが発生しました。',
            ], 500);
        }

        // 3. 該当書籍があるかチェック（404）
        $items = $response->json('items');
        if (empty($items)) {
            return response()->json([
                'error' => '書籍が見つかりませんでした。',
            ], 404);
        }

        // 4. 必要な項目を取り出して返す（image_url が255文字を超える場合は null）
        $volumeInfo = $items[0]['volumeInfo'] ?? [];
        $imageUrl = $volumeInfo['imageLinks']['thumbnail'] ?? null;
        if ($imageUrl !== null && mb_strlen($imageUrl) > 255) {
            $imageUrl = null;
        }

        return response()->json([
            'title' => $volumeInfo['title'] ?? '',
            'author' => isset($volumeInfo['authors']) ? implode(', ', $volumeInfo['authors']) : '',
            'isbn' => $cleanIsbn,
            'published_date' => $volumeInfo['publishedDate'] ?? null,
            'description' => $volumeInfo['description'] ?? '',
            'image_url' => $imageUrl,
        ]);
        
        
    }
}
