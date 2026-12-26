<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * お気に入り管理コントローラー
 */
class FavoriteController extends Controller
{
    /**
     * お気に入り書籍一覧画面を表示
     *
     * @return View
     */
    public function index(): View
    {
        /** @var User $user */
        $user = Auth::user();
        $books = $user->favoriteBooks()
            ->orderByPivot('created_at', 'desc')
            ->paginate(10);

        return view('favorites.index', compact('books'));
    }

    /**
     * お気に入りの登録・解除を切り替え
     *
     * @param  Book  $book
     * @return RedirectResponse
     */
    public function toggle(Book $book): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();
        $user->favoriteBooks()->toggle($book->id);

        return back();
    }
}
