<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    /**
     * マイ読書レポート画面を表示
     */
    public function index(Request $request): View
    {
        // ログインユーザーの全レビューを取得（書籍とジャンルを Eager Loading して N+1 を防止）
        $reviews = $request->user()
            ->reviews()
            ->with(['book.genres'])
            ->get();

        $stats = [
            'summary' => $this->buildSummary($reviews),
            'rating_distribution' => $this->buildRatingDistribution($reviews),
            'top_rated_books' => $this->buildTopRatedBooks($reviews),
            'genre_ratings' => $this->buildGenreRatings($reviews),
        ];

        return view('reports.index', compact('stats'));
    }

    /**
     * ① 基本サマリーの集計
     */
    private function buildSummary($reviews): array
    {
        return [
            'total_reviews' => $reviews->count(),
            // 同じ書籍への重複レビューがあっても1冊として数えるため unique('book_id') を使用
            'books_read' => $reviews->unique('book_id')->count(),
            // 0件のときは avg() が null を返すため ?? 0 で数値に揃える
            'average_rating' => (float) ($reviews->avg('rating') ?? 0),
        ];
    }

    /**
     * ② 評価分布の集計（★1〜★5）
     * ※Blade側で ->max() を呼んでいるため、配列ではなく Collection で返す
     */
    private function buildRatingDistribution($reviews)
    {
        $counts = $reviews->countBy('rating');

        return collect([1, 2, 3, 4, 5])->map(function (int $rating) use ($counts) {
            return (int) $counts->get($rating, 0);
        });
    }

    /**
     * ③ 高評価書籍 TOP5（★4以上）
     * 仮ルール（質問No.22）：評価降順 → レビュー日時降順
     */
    private function buildTopRatedBooks($reviews): array
    {
        return $reviews
            ->filter(fn($review) => $review->rating >= 4 && $review->book !== null)
            ->sortByDesc(fn($review) => [$review->rating, $review->created_at])
            ->unique('book_id')
            ->take(5)
            ->values()
            ->map(function ($review) {
                return [
                    'id' => $review->book->id,
                    'title' => $review->book->title,
                    'author' => $review->book->author,
                    'rating' => $review->rating,
                ];
            })
            ->all();
    }

    /**
     * ④ ジャンル別評価傾向 TOP5
     * 仮ルール（質問No.22）：平均評価降順 → レビュー件数降順
     */
    private function buildGenreRatings($reviews): array
    {
        return $reviews
            ->filter(fn($review) => $review->book !== null)
            // 多対多（書籍:ジャンル）なので、レビューを「ジャンル × 評価」の組に展開する
            ->flatMap(function ($review) {
                return $review->book->genres->map(function ($genre) use ($review) {
                    return [
                        'id' => $genre->id,
                        'name' => $genre->name,
                        'rating' => $review->rating,
                    ];
                });
            })
            ->groupBy('id')
            ->map(function ($items) {
                $first = $items->first();
                return [
                    'id' => $first['id'],
                    'name' => $first['name'],
                    'count' => $items->count(),
                    'average_rating' => (float) $items->avg('rating'),
                ];
            })
            ->sortByDesc(fn($genre) => [$genre['average_rating'], $genre['count']])
            ->take(5)
            ->values()
            ->all();
    }
}
