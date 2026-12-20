<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Review;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRedirectTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------
    // 未ログイン（ゲスト）は actingAs() を付けずにアクセスする
    // ---------------------------------------------------------

    public function test_ゲストは書籍の作成編集削除でログイン画面へリダイレクトされる(): void
    {
        // 編集・更新・削除のURL用にダミー書籍を1冊作成
        $book = Book::factory()->create();

        // 書籍の作成・登録・編集・更新・削除はすべてログイン画面へリダイレクトされることを確認
        $this->get(route('books.create'))->assertRedirect(route('login'));
        $this->post(route('books.store'), [])->assertRedirect(route('login'));
        $this->get(route('books.edit', $book))->assertRedirect(route('login'));
        $this->put(route('books.update', $book), [])->assertRedirect(route('login'));
        $this->delete(route('books.destroy', $book))->assertRedirect(route('login'));
    }

    public function test_ゲストはジャンル管理でログイン画面へリダイレクトされる(): void
    {
        // ジャンル管理一覧へのアクセスがログイン画面へリダイレクトされることを確認
        $this->get(route('genres.index'))->assertRedirect(route('login'));
    }

    public function test_ゲストはレビュー操作といいねでログイン画面へリダイレクトされる(): void
    {
        // レビュー関連のURL用にダミーの書籍とレビューを作成
        $book = Book::factory()->create();
        $review = Review::factory()->create(['book_id' => $book->id]);

        // レビューの投稿・編集・更新・削除・いいねはすべてログイン画面へリダイレクトされることを確認
        $this->post(route('reviews.store', $book), [])->assertRedirect(route('login'));
        $this->get(route('reviews.edit', $review))->assertRedirect(route('login'));
        $this->put(route('reviews.update', $review), [])->assertRedirect(route('login'));
        $this->delete(route('reviews.destroy', $review))->assertRedirect(route('login'));
        $this->post(route('reviews.like', $review))->assertRedirect(route('login'));
    }

    public function test_ゲストはお気に入り機能でログイン画面へリダイレクトされる(): void
    {
        // お気に入り切り替えのURL用にダミー書籍を作成
        $book = Book::factory()->create();

        // お気に入り一覧・お気に入り切り替えはすべてログイン画面へリダイレクトされることを確認
        $this->get(route('favorites.index'))->assertRedirect(route('login'));
        $this->post(route('favorites.toggle', $book))->assertRedirect(route('login'));
    }
}
