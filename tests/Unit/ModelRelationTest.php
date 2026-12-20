<?php

namespace Tests\Unit;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelRelationTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------
    // User モデルのリレーション確認
    // ---------------------------------------------------------

    public function test_user_relations(): void
    {
        // テスト用のユーザー・書籍・レビューを作成
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);
        $review = Review::factory()->create(['user_id' => $user->id, 'book_id' => $book->id]);

        // お気に入り書籍といいねしたレビューを紐付ける
        $user->favoriteBooks()->attach($book->id);
        $user->likedReviews()->attach($review->id);

        // User から各リレーション経由で正しいデータが取得できることを確認
        $this->assertTrue($user->books->contains($book));
        $this->assertTrue($user->reviews->contains($review));
        $this->assertTrue($user->favoriteBooks->contains($book));
        $this->assertTrue($user->likedReviews->contains($review));
    }

    // ---------------------------------------------------------
    // Book モデルのリレーション確認
    // ---------------------------------------------------------

    public function test_book_relations(): void
    {
        // テスト用のユーザー・書籍・ジャンル・レビューを作成
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);
        $genre = Genre::factory()->create();
        $review = Review::factory()->create(['user_id' => $user->id, 'book_id' => $book->id]);

        // ジャンルとお気に入りユーザーを紐付ける
        $book->genres()->attach($genre->id);
        $book->favoritedByUsers()->attach($user->id);

        // Book から各リレーション経由で正しいデータが取得できることを確認
        $this->assertSame($user->id, $book->user->id);
        $this->assertTrue($book->genres->contains($genre));
        $this->assertTrue($book->reviews->contains($review));
        $this->assertTrue($book->favoritedByUsers->contains($user));
    }

    // ---------------------------------------------------------
    // Genre モデルのリレーション確認
    // ---------------------------------------------------------

    public function test_genre_relations(): void
    {
        // ジャンルと書籍を作成して紐付ける
        $genre = Genre::factory()->create();
        $book = Book::factory()->create();

        $genre->books()->attach($book->id);

        // Genre から属する書籍が取得できることを確認
        $this->assertTrue($genre->books->contains($book));
    }

    // ---------------------------------------------------------
    // Review モデルのリレーション確認
    // ---------------------------------------------------------

    public function test_review_relations(): void
    {
        // ユーザー・書籍・レビューを作成し、いいねを紐付ける
        $user = User::factory()->create();
        $book = Book::factory()->create();
        $review = Review::factory()->create(['user_id' => $user->id, 'book_id' => $book->id]);

        $review->likedByUsers()->attach($user->id);

        // Review から投稿者・対象書籍・いいねユーザーを取得できることを確認
        $this->assertSame($user->id, $review->user->id);
        $this->assertSame($book->id, $review->book->id);
        $this->assertTrue($review->likedByUsers->contains($user));
    }
}
