<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewFavoriteLikeTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------
    // レビュー機能（投稿・バリデーション・更新・削除・権限）
    // ---------------------------------------------------------

    public function test_ログインユーザーはレビューを投稿できる(): void
    {
        // ログインユーザーと対象の本を準備
        $user = User::factory()->create();
        $book = Book::factory()->create();

        // レビュー投稿リクエストを送信
        $response = $this->actingAs($user)->post(route('reviews.store', $book), [
            'rating' => 5,
            'comment' => 'とても分かりやすい本でした！',
        ]);

        // 書籍詳細画面へリダイレクトされ、DBにレビューが保存されていることを確認
        $response->assertRedirect(route('books.show', $book));
        $this->assertDatabaseHas('reviews', [
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rating' => 5,
            'comment' => 'とても分かりやすい本でした！',
        ]);
    }

    public function test_レビュー投稿は必須項目が空だとバリデーションエラーになる(): void
    {
        // ログインユーザーと対象の本を準備
        $user = User::factory()->create();
        $book = Book::factory()->create();

        // 空のままレビュー投稿リクエストを送信
        $response = $this->actingAs($user)->post(route('reviews.store', $book), []);

        // rating と comment でバリデーションエラーになることを確認
        $response->assertSessionHasErrors(['rating', 'comment']);
    }

    public function test_本人はレビューを更新できる(): void
    {
        // 本人と、本人が書いたレビューを準備
        $user = User::factory()->create();
        $book = Book::factory()->create();
        $review = Review::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rating' => 3,
            'comment' => '変更前のコメント',
        ]);

        // 本人としてレビューを更新
        $response = $this->actingAs($user)->put(route('reviews.update', $review), [
            'rating' => 4,
            'comment' => '変更後のコメント',
        ]);

        // 書籍詳細画面へリダイレクトされ、DBの内容が更新されていることを確認
        $response->assertRedirect(route('books.show', $book));
        $this->assertDatabaseHas('reviews', [
            'id' => $review->id,
            'rating' => 4,
            'comment' => '変更後のコメント',
        ]);
    }

    public function test_他人のレビューは編集更新削除できない(): void
    {
        // レビュー投稿者（owner）と別のユーザー（otherUser）を準備
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $book = Book::factory()->create();
        $review = Review::factory()->create([
            'user_id' => $owner->id,
            'book_id' => $book->id,
        ]);

        // 他人が編集画面へアクセスすると403になることを確認
        $this->actingAs($otherUser)
            ->get(route('reviews.edit', $review))
            ->assertStatus(403);

        // 他人が更新しようとすると403になることを確認（バリデーションを通る値で送信）
        $this->actingAs($otherUser)
            ->put(route('reviews.update', $review), [
                'rating' => 1,
                'comment' => '勝手な変更',
            ])
            ->assertStatus(403);

        // 他人が削除しようとすると403になることを確認
        $this->actingAs($otherUser)
            ->delete(route('reviews.destroy', $review))
            ->assertStatus(403);
    }

    public function test_本人はレビューを削除できる(): void
    {
        // 本人と、本人が書いたレビューを準備
        $user = User::factory()->create();
        $book = Book::factory()->create();
        $review = Review::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);

        // 本人としてレビューを削除
        $response = $this->actingAs($user)->delete(route('reviews.destroy', $review));

        // 書籍詳細画面へリダイレクトされ、DBから削除されていることを確認
        $response->assertRedirect(route('books.show', $book));
        $this->assertDatabaseMissing('reviews', [
            'id' => $review->id,
        ]);
    }

    // ---------------------------------------------------------
    // お気に入り機能（一覧表示・登録ON / 解除OFFのトグル）
    // ---------------------------------------------------------

    public function test_ログインユーザーはお気に入り一覧を閲覧できる(): void
    {
        // ユーザーと本を準備し、お気に入り登録しておく
        $user = User::factory()->create();
        $book = Book::factory()->create(['title' => 'お気に入りの本']);
        $user->favoriteBooks()->attach($book->id);

        // お気に入り一覧ページにアクセスして、登録した本のタイトルが見えることを確認
        $this->actingAs($user)
            ->get(route('favorites.index'))
            ->assertStatus(200)
            ->assertSee('お気に入りの本');
    }

    public function test_お気に入りはトグルで登録と解除ができる(): void
    {
        // ユーザーと対象の本を準備
        $user = User::factory()->create();
        $book = Book::factory()->create();

        // 1回目の送信：お気に入り登録（favoritesテーブルに追加される）
        $this->actingAs($user)
            ->post(route('favorites.toggle', $book))
            ->assertRedirect();

        $this->assertDatabaseHas('favorites', [
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);

        // 2回目の送信：お気に入り解除（favoritesテーブルから削除される）
        $this->actingAs($user)
            ->post(route('favorites.toggle', $book))
            ->assertRedirect();

        $this->assertDatabaseMissing('favorites', [
            'user_id' => $user->id,
            'book_id' => $book->id,
        ]);
    }

    // ---------------------------------------------------------
    // レビューのいいね機能（登録ON / 解除OFFのトグル）
    // ---------------------------------------------------------

    public function test_レビューのいいねはトグルで登録と解除ができる(): void
    {
        // ユーザーと対象のレビューを準備
        $user = User::factory()->create();
        $review = Review::factory()->create();

        // 1回目の送信：いいね登録（review_likesテーブルに追加される）
        $this->actingAs($user)
            ->post(route('reviews.like', $review))
            ->assertRedirect();

        $this->assertDatabaseHas('review_likes', [
            'user_id' => $user->id,
            'review_id' => $review->id,
        ]);

        // 2回目の送信：いいね解除（review_likesテーブルから削除される）
        $this->actingAs($user)
            ->post(route('reviews.like', $review))
            ->assertRedirect();

        $this->assertDatabaseMissing('review_likes', [
            'user_id' => $user->id,
            'review_id' => $review->id,
        ]);
    }
}
