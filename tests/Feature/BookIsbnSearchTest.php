<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BookIsbnSearchTest extends TestCase
{
    use RefreshDatabase;

    /**
     * 正常系：13桁ISBNで書籍情報を取得できること
     */
    public function test_can_fetch_book_info_by_isbn(): void
    {
        $user = User::factory()->create();

        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'items' => [
                    [
                        'volumeInfo' => [
                            'title' => 'こころ',
                            'authors' => ['夏目漱石'],
                            'publishedDate' => '2004-03-01',
                            'description' => '近代日本文学の名作。',
                            'imageLinks' => [
                                'thumbnail' => 'https://example.com/kokoro.jpg',
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($user)
            ->getJson(route('books.fetch-isbn', ['isbn' => '9784101010014']));

        $response->assertStatus(200)
            ->assertJson([
                'title' => 'こころ',
                'author' => '夏目漱石',
                'isbn' => '9784101010014',
                'published_date' => '2004-03-01',
                'description' => '近代日本文学の名作。',
                'image_url' => 'https://example.com/kokoro.jpg',
            ]);
    }

    /**
     * 異常系：該当する書籍がない場合は404を返すこと
     */
    public function test_returns_404_when_book_not_found(): void
    {
        $user = User::factory()->create();

        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'totalItems' => 0,
            ], 200),
        ]);

        $response = $this->actingAs($user)
            ->getJson(route('books.fetch-isbn', ['isbn' => '0000000000000']));

        $response->assertStatus(404)
            ->assertJson([
                'error' => '書籍が見つかりませんでした。',
            ]);
    }

    /**
     * 異常系：13桁でないISBNの場合は400を返すこと
     */
    public function test_returns_400_when_isbn_is_invalid(): void
    {
        $user = User::factory()->create();

        Http::fake();

        $response = $this->actingAs($user)
            ->getJson(route('books.fetch-isbn', ['isbn' => '978410101001']));

        $response->assertStatus(400)
            ->assertJson([
                'error' => 'ISBNは13桁で入力してください。',
            ]);

        Http::assertNothingSent();
    }

    /**
     * 異常系：Google Books APIがクォータ超過(429)を返した場合は429を返すこと
     */
    public function test_returns_429_when_api_quota_exceeded(): void
    {
        $user = User::factory()->create();

        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'error' => [
                    'code' => 429,
                    'message' => 'Quota exceeded',
                ],
            ], 429),
        ]);

        $response = $this->actingAs($user)
            ->getJson(route('books.fetch-isbn', ['isbn' => '9784101010014']));

        $response->assertStatus(429)
            ->assertJson([
                'error' => 'Google Books API のクォータを超過しました。.env に GOOGLE_BOOKS_API_KEY を設定してください。',
            ]);
    }

    /**
     * 異常系：Google Books APIが通信エラーを返した場合は500を返すこと
     */
    public function test_returns_500_when_external_api_fails(): void
    {
        $user = User::factory()->create();

        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'error' => [
                    'code' => 500,
                    'message' => 'Internal Server Error',
                ],
            ], 500),
        ]);

        $response = $this->actingAs($user)
            ->getJson(route('books.fetch-isbn', ['isbn' => '9784101010014']));

        $response->assertStatus(500)
            ->assertJson([
                'error' => 'API通信エラーが発生しました。',
            ]);
    }

    /**
     * 正常系：image_urlが255文字を超える場合はnullを返すこと
     */
    public function test_returns_null_when_image_url_exceeds_255_chars(): void
    {
        $user = User::factory()->create();
        $longUrl = 'https://example.com/' . str_repeat('a', 240) . '.jpg';

        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'items' => [
                    [
                        'volumeInfo' => [
                            'title' => 'こころ',
                            'authors' => ['夏目漱石'],
                            'imageLinks' => [
                                'thumbnail' => $longUrl,
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($user)
            ->getJson(route('books.fetch-isbn', ['isbn' => '9784101010014']));

        $response->assertStatus(200)
            ->assertJson([
                'image_url' => null,
            ]);
    }
    
}
