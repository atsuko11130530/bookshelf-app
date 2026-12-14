<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $genresByName = Genre::pluck('id', 'name');

        $books = [
            [
                'title' => '吾輩は猫である',
                'author' => '夏目漱石',
                'isbn' => '9784101010014',
                'published_date' => '1905-01-01',
                'description' => '中学教師・苦沙弥先生の家に飼われる名無しの猫の視点から、人間社会の滑稽さや知識人たちの日常を風刺とユーモアたっぷりに描いた夏目漱石の処女長編小説。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=1',
                'genres' => ['小説'],
            ],
            [
                'title' => '人を動かす',
                'author' => 'D・カーネギー',
                'isbn' => '9784422100524',
                'published_date' => '1936-10-01',
                'description' => 'あらゆる自己啓発書の原点とされる不朽の名著。人間関係を円滑にし、相手の心を動かして協力を得るための普遍的な原則を豊富な実例とともに解説。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=2',
                'genres' => ['ビジネス', '自己啓発'],
            ],
            [
                'title' => 'リーダブルコード',
                'author' => 'Dustin Boswell',
                'isbn' => '9784873115658',
                'published_date' => '2012-06-23',
                'description' => 'より良いコードを書くためのシンプルで実践的なテクニック集。変数名の付け方からコメントの書き方、制御フローやテストコードの整理まで分かりやすく解説。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=3',
                'genres' => ['技術書'],
            ],
            [
                'title' => '7つの習慣',
                'author' => 'スティーブン・R・コヴィー',
                'isbn' => '9784863940246',
                'published_date' => '2013-08-30',
                'description' => '真の成功と人格主義に基づく生き方を説く世界的ベストセラー。主体性を発揮することから始まる7つの習慣を通じて、公私にわたる成長を導く一冊。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=4',
                'genres' => ['ビジネス', '自己啓発'],
            ],
            [
                'title' => '坊っちゃん',
                'author' => '夏目漱石',
                'isbn' => '9784101010021',
                'published_date' => '1906-04-01',
                'description' => '江戸っ子気質で無鉄砲だが正義感の強い青年教師が、四国の中学校に赴任して巻き起こす痛快な青春風刺小説。親しみやすい文体で世代を超えて愛される名作。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=5',
                'genres' => ['小説'],
            ],
            [
                'title' => 'サピエンス全史',
                'author' => 'ユヴァル・ノア・ハラリ',
                'isbn' => '9784309226712',
                'published_date' => '2016-09-08',
                'description' => 'なぜホモ・サピエンスだけが地球の支配者になれたのか。認知革命・農業革命・科学革命の3つの転換点から人類の歩みと未来を壮大なスケールで解き明かす。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=6',
                'genres' => ['歴史', '科学'],
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9784048930598',
                'published_date' => '2017-12-18',
                'description' => 'アジャイルソフトウェア開発の達人が説く、保守性の高い美しいコードの原則と実践。悪いコードを良いコードへとリファクタリングする具体的な手法を収録。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=7',
                'genres' => ['技術書'],
            ],
            [
                'title' => '嫌われる勇気',
                'author' => '岸見一郎・古賀史健',
                'isbn' => '9784478025819',
                'published_date' => '2013-12-13',
                'description' => 'アドラー心理学の教えを青年と哲人の対話形式で分かりやすく紐解くベストセラー。「すべての悩みは対人関係の悩みである」という視点から自由な生き方を提示。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=8',
                'genres' => ['自己啓発'],
            ],
            [
                'title' => '火花',
                'author' => '又吉直樹',
                'isbn' => '9784163902302',
                'published_date' => '2015-03-11',
                'description' => '売れない若手芸人・徳永と、天才肌で破天荒な先輩芸人・神谷の出会いと葛藤を描いた芥川賞受賞作。笑いの本質と生きることの意味を鋭く問いかける物語。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=9',
                'genres' => ['小説'],
            ],
            [
                'title' => 'FACTFULNESS',
                'author' => 'ハンス・ロスリング',
                'isbn' => '9784822289607',
                'published_date' => '2019-01-11',
                'description' => '思い込みや偏見を排し、データと事実に基づいて世界を正しく見る習慣を解説。人間が陥りやすい10の本能を明らかにし、冷静な意思決定力を養う一冊。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=10',
                'genres' => ['ビジネス', '科学'],
            ],
            [
                'title' => 'コンテナ物語',
                'author' => 'マルク・レビンソン',
                'isbn' => '9784822251468',
                'published_date' => '2007-01-18',
                'description' => 'ただの鉄の箱である輸送用コンテナがいかにして物流コストを劇的に下げ、現代のグローバル経済とサプライチェーンを生み出したのかを描く壮大なビジネス歴史書。',
                'image_url' => 'https://placehold.co/200x300/e2e8f0/475569?text=11',
                'genres' => ['ビジネス', '歴史'],
            ],
        ];

        foreach ($books as $bookData) {
            $genreNames = $bookData['genres'];
            unset($bookData['genres']);

            $book = Book::firstOrCreate(
                ['isbn' => $bookData['isbn']],
                array_merge($bookData, ['user_id' => $user->id])
            );

            $genreIds = collect($genreNames)
                ->map(fn($name) => $genresByName[$name] ?? null)
                ->filter()
                ->all();

            $book->genres()->sync($genreIds);
        }
    }
}
