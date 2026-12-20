<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------
    // 書籍の閲覧（一覧・詳細）
    // ---------------------------------------------------------

    public function test_ゲストは書籍一覧と詳細を閲覧できる(): void
    {
        // 表示確認用の書籍を作成
        $book = Book::factory()->create(['title' => 'テスト書籍']);

        // 未ログイン（ゲスト）で書籍一覧ページを閲覧できることを確認
        $this->get(route('books.index'))
            ->assertStatus(200)
            ->assertSee('テスト書籍');

        // 未ログイン（ゲスト）で書籍詳細ページを閲覧できることを確認
        $this->get(route('books.show', $book))
            ->assertStatus(200)
            ->assertSee('テスト書籍');
    }

    // ---------------------------------------------------------
    // 書籍の登録・バリデーション
    // ---------------------------------------------------------

    public function test_ログインユーザーは書籍を登録できる(): void
    {
        // ログインユーザーと紐付けるジャンルを準備
        $user = User::factory()->create();
        $genre = Genre::factory()->create();

        // 書籍登録リクエストを送信
        $response = $this->actingAs($user)->post(route('books.store'), [
            'title' => '新しい本',
            'author' => '著者太郎',
            'isbn' => '9784000000001',
            'published_date' => '2025-01-01',
            'description' => 'テストの説明文です。',
            'genres' => [$genre->id],
        ]);

        // 書籍一覧へリダイレクトされ、DBに保存されていることを確認
        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseHas('books', [
            'title' => '新しい本',
            'author' => '著者太郎',
            'user_id' => $user->id,
        ]);
    }

    public function test_書籍登録は必須項目が空だとバリデーションエラーになる(): void
    {
        $user = User::factory()->create();

        // 空のまま登録リクエストを送信
        $response = $this->actingAs($user)->post(route('books.store'), []);

        // 必須項目（title, author, genres）でエラーになることを確認
        $response->assertSessionHasErrors(['title', 'author', 'genres']);
    }

    // ---------------------------------------------------------
    // 書籍の更新・削除と権限チェック（認可）
    // ---------------------------------------------------------

    public function test_本人は書籍を更新できる(): void
    {
        // 本人・ジャンル・本人が登録した書籍を準備
        $user = User::factory()->create();
        $genre = Genre::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id, 'title' => '変更前']);

        // 本人として書籍を更新
        $response = $this->actingAs($user)->put(route('books.update', $book), [
            'title' => '変更後',
            'author' => '更新著者',
            'isbn' => '9784000000002',
            'published_date' => '2025-02-01',
            'description' => '更新後の説明文',
            'genres' => [$genre->id],
        ]);

        // 書籍詳細へリダイレクトされ、DBが更新されていることを確認
        $response->assertRedirect(route('books.show', $book));
        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => '変更後',
        ]);
    }

    public function test_他人の書籍は更新も削除もできない(): void
    {
        // 書籍の所有者（owner）と別のユーザー（otherUser）を準備
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $genre = Genre::factory()->create();
        $book = Book::factory()->create(['user_id' => $owner->id]);

        // 他人が編集画面へアクセスすると403になることを確認
        $this->actingAs($otherUser)
            ->get(route('books.edit', $book))
            ->assertStatus(403);

        // 他人が更新しようとすると403になることを確認（バリデーションを通る値で送信）
        $this->actingAs($otherUser)
            ->put(route('books.update', $book), [
                'title' => '勝手な変更',
                'author' => '他人',
                'isbn' => '9784000000003',
                'published_date' => '2025-03-01',
                'description' => '他人の更新テスト',
                'genres' => [$genre->id],
            ])
            ->assertStatus(403);

        // 他人が削除しようとすると403になることを確認
        $this->actingAs($otherUser)
            ->delete(route('books.destroy', $book))
            ->assertStatus(403);
    }

    public function test_本人は書籍を削除できる(): void
    {
        // 本人と、本人が登録した書籍を準備
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);

        // 本人として書籍を削除
        $response = $this->actingAs($user)->delete(route('books.destroy', $book));

        // 書籍一覧へリダイレクトされ、DBから削除されていることを確認
        $response->assertRedirect(route('books.index'));
        $this->assertDatabaseMissing('books', [
            'id' => $book->id,
        ]);
    }
}

