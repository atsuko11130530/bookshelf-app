<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * レビュー管理コントローラー
 */
class ReviewController extends Controller
{
    /**
     * レビューを新規投稿
     *
     * @param  StoreReviewRequest  $request
     * @param  Book  $book
     * @return RedirectResponse
     */
    public function store(StoreReviewRequest $request, Book $book): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = Auth::id();

        $book->reviews()->create($validated);

        return redirect()
            ->route('books.show', $book)
            ->with('success', 'レビューを投稿しました。');
    }

    /**
     * レビュー編集画面を表示
     *
     * @param  Review  $review
     * @return View
     */
    public function edit(Review $review): View
    {
        $this->authorize('update', $review);

        $review->load('book');

        return view('reviews.edit', compact('review'));
    }

    /**
     * レビューを更新
     *
     * @param  UpdateReviewRequest  $request
     * @param  Review  $review
     * @return RedirectResponse
     */
    public function update(UpdateReviewRequest $request, Review $review): RedirectResponse
    {
        $this->authorize('update', $review);

        $review->update($request->validated());

        return redirect()
            ->route('books.show', $review->book_id)
            ->with('success', 'レビューを更新しました。');
    }

    /**
     * レビューを削除
     *
     * @param  Review  $review
     * @return RedirectResponse
     */
    public function destroy(Review $review): RedirectResponse
    {
        $this->authorize('delete', $review);

        $bookId = $review->book_id;
        $review->delete();

        return redirect()
            ->route('books.show', $bookId)
            ->with('success', 'レビューを削除しました。');
    }

    /**
     * レビューのいいねを切り替え
     *
     * @param  Review  $review
     * @return RedirectResponse
     */
    public function like(Review $review): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $user->likedReviews()->toggle($review->id);

        return back();
    }
}
