<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $books = Book::all();

        $comments = [
            5 => [
                '時代を超えて愛される理由がよく分かりました。ユーモアと風刺が絶妙で一気に読み終えました。',
                '何度読み返しても新しい発見がある名著です。仕事や日常の行動が確実に変わりました。',
                'エンジニアとして必読の一冊です。日々のコーディングに対する意識が大きく向上しました。',
                '視界が一気に開けるような読書体験でした。知的好奇心を強く刺激される素晴らしい本です。',
            ],
            4 => [
                'とても分かりやすく整理されており、実践に取り入れやすい内容でした。手元に置いておきたいです。',
                '具体例が豊富でスラスラ読めました。同僚や友人にも自信を持っておすすめできる一冊です。',
                '対話形式でテンポよく読み進められました。考え方の整理にとても役立ちました。',
                'データと事実に基づいて物事を捉える大切さを実感しました。非常に参考になりました。',
            ],
            3 => [
                '全体としては勉強になりましたが、後半は少し専門的で読むのに時間がかかりました。',
                '有名な作品なので読んでみました。期待していたほどではありませんでしたが、良い経験になりました。',
                '基本的な内容が中心なので、すでに関連書籍を読んでいる人には少し物足りないかもしれません。',
            ],
        ];

        // 11冊に対して合計32件になるよう、各書籍のレビュー件数を配分（2〜4件 × 11冊 = 32件）
        $countsPerBook = [3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 2];

        foreach ($books as $index => $book) {
            $reviewCount = $countsPerBook[$index] ?? 3;
            $reviewers = $users->random($reviewCount);

            foreach ($reviewers as $i => $reviewer) {
                $rating = [5, 4, 3][($index + $i) % 3];
                $commentList = $comments[$rating];
                $comment = $commentList[($index + $i) % count($commentList)];

                Review::create([
                    'user_id' => $reviewer->id,
                    'book_id' => $book->id,
                    'rating' => $rating,
                    'comment' => $comment,
                ]);
            }
        }
    }
}
