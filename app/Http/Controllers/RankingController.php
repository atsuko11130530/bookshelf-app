<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\View\View;

/**
 * ランキングコントローラー
 */
class RankingController extends Controller
{
    /**
     * ランキング一覧画面を表示
     *
     * @return View
     */
    public function index(): View
    {
        $rankedBooks = Book::has('reviews')
            ->withCount('reviews') // ← 全書籍分のレビュー件数を「まとめて1回」で集計する N+1 対策！
            ->withAvg('reviews', 'rating') // ← 全書籍分の平均評価を「まとめて1回」で集計する N+1 対策！
            ->orderByDesc('reviews_avg_rating')
            ->orderByDesc('reviews_count') // ← 同率順位のとき、レビュー件数が多い順にする
            ->take(10)
            ->get();

        return view('ranking.index', compact('rankedBooks'));
    }
}
