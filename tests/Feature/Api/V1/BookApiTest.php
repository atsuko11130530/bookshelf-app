<?php

namespace Tests\Feature\Api\V1;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_書籍一覧を取得できる(): void
    {
        $user = User::factory()->create();
        $genre = Genre::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);
        $book->genres()->attach($genre->id);

        $response = $this->getJson('/api/v1/books');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'author',
                        'isbn',
                        'published_date',
                        'user_id',
                        'user_name',
                        'genres',
                        'reviews_count',
                    ],
                ],
                'links',
                'meta',
            ]);
    }

    public function test_書籍一覧の表示件数が上限を超えると422エラーになる(): void
    {
        $response = $this->getJson('/api/v1/books?per_page=999');

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['per_page']);
    }

    public function test_書籍詳細を取得できる(): void
    {
        $user = User::factory()->create();
        $book = Book::factory()->create(['user_id' => $user->id]);
        Review::factory()->create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'rating' => 5,
            'comment' => '素晴らしい一冊です。',
        ]);

        $response = $this->getJson("/api/v1/books/{$book->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $book->id)
            ->assertJsonPath('data.reviews.0.comment', '素晴らしい一冊です。');
    }

    public function test_存在しない書籍詳細は404エラーになる(): void
    {
        $response = $this->getJson('/api/v1/books/9999');

        $response->assertStatus(404)
            ->assertJson([
                'error' => '書籍が見つかりませんでした。',
            ]);
    }

    public function test_書籍を新規登録できる(): void
    {
        $user = User::factory()->create();
        $genres = Genre::factory()->count(2)->create();

        $payload = [
            'title' => 'テスト新規書籍',
            'author' => 'テスト著者',
            'isbn' => '9784000000123',
            'published_date' => '2026-12-01',
            'description' => 'テスト説明文',
            'genres' => $genres->pluck('id')->toArray(),
        ];

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/books', $payload);

        $response->assertStatus(201)
            ->assertJsonPath('data.title', 'テスト新規書籍')
            ->assertJsonPath('message', '書籍を登録しました。');

        $this->assertDatabaseHas('books', [
            'isbn' => '9784000000123',
            'title' => 'テスト新規書籍',
        ]);
    }

    public function test_書籍登録で必須項目が不足している場合は422エラーになる(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/books', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'title',
                'author',
                'isbn',
                'genres',
            ]);
    }

    public function test_書籍情報を更新および削除できる(): void
    {
        $user = User::factory()->create();
        $genre = Genre::factory()->create();
        $book = Book::factory()->create([
            'user_id' => $user->id,
            'isbn' => '9784000000456',
        ]);
        $book->genres()->attach($genre->id);

        Sanctum::actingAs($user);

        $updateResponse = $this->putJson("/api/v1/books/{$book->id}", [
            'title' => '更新後のタイトル',
            'author' => '更新後の著者',
            'isbn' => '9784000000456',
            'published_date' => '2026-12-10',
            'description' => '更新後の説明',
            'genres' => [$genre->id],
        ]);

        $updateResponse->assertStatus(200)
            ->assertJsonPath('data.title', '更新後のタイトル')
            ->assertJsonPath('message', '書籍情報を更新しました。');

        $deleteResponse = $this->deleteJson("/api/v1/books/{$book->id}");
        $deleteResponse->assertStatus(204);

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_ジャンル一覧を取得できる(): void
    {
        $user = User::factory()->create();
        $genre = Genre::factory()->create(['name' => '小説']);
        $book = Book::factory()->create(['user_id' => $user->id]);
        $book->genres()->attach($genre->id);

        $response = $this->getJson('/api/v1/genres');

        $response->assertStatus(200)
            ->assertJsonPath('data.0.name', '小説')
            ->assertJsonPath('data.0.books_count', 1);
    }


    public function test_未認証で書籍を登録しようとすると401エラーになる(): void
    {
        $response = $this->postJson('/api/v1/books', []);

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }
    public function test_他人の書籍は更新および削除できず403エラーになる(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $genre = Genre::factory()->create();
        $book = Book::factory()->create([
            'user_id' => $owner->id,
            'isbn' => '9784000000789',
        ]);
        $book->genres()->attach($genre->id);

        Sanctum::actingAs($otherUser);

        $updateResponse = $this->putJson("/api/v1/books/{$book->id}", [
            'title' => '不正更新',
            'author' => '不正著者',
            'isbn' => '9784000000789',
            'published_date' => '2026-12-10',
            'description' => '不正な説明',
            'genres' => [$genre->id],
        ]);

        $updateResponse->assertStatus(403)
            ->assertJson([
                'error' => 'この操作を実行する権限がありません。',
            ]);

        $deleteResponse = $this->deleteJson("/api/v1/books/{$book->id}");

        $deleteResponse->assertStatus(403)
            ->assertJson([
                'error' => 'この操作を実行する権限がありません。',
            ]);
    }
}


