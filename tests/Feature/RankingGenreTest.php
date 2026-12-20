<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Genre;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RankingGenreTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------
    // ランキング機能（閲覧・並び順・レビューなしの除外）
    // ---------------------------------------------------------

    public function test_ゲストはランキングを正しい順序で閲覧できる(): void
    {
        // レビューなしの本（ランキング対象外）
        Book::factory()->create(['title' => 'レビューなしの本']);

        // 平均評価 5.0（件数1）
        $highSingle = Book::factory()->create(['title' => '評価5・件数1の本']);
        Review::factory()->create(['book_id' => $highSingle->id, 'rating' => 5]);

        // 平均評価 5.0（件数2）→ 同率評価なら件数が多いこちらが上位
        $highMany = Book::factory()->create(['title' => '評価5・件数2の本']);
        Review::factory()->count(2)->create(['book_id' => $highMany->id, 'rating' => 5]);

        // 平均評価 3.0（件数1）→ 一番下位
        $lowBook = Book::factory()->create(['title' => '評価3・件数1の本']);
        Review::factory()->create(['book_id' => $lowBook->id, 'rating' => 3]);

        // ゲストでランキングページへアクセス
        $this->get(route('ranking.index'))
            ->assertStatus(200)
            // 並び順が「評価5・件数2 → 評価5・件数1 → 評価3・件数1」であることを確認
            ->assertSeeInOrder([
                '評価5・件数2の本',
                '評価5・件数1の本',
                '評価3・件数1の本',
            ])
            // レビューがない本は表示されないことを確認
            ->assertDontSee('レビューなしの本');
    }

    // ---------------------------------------------------------
    // ジャンル機能（閲覧・作成・バリデーション・更新・削除制御）
    // ---------------------------------------------------------

    public function test_ゲストはジャンル別の書籍一覧を閲覧できる(): void
    {
        // ジャンルと書籍を準備して紐付ける
        $genre = Genre::factory()->create(['name' => '技術書']);
        $book = Book::factory()->create(['title' => 'Laravel入門']);
        $genre->books()->attach($book->id);

        // ゲストでジャンル詳細（書籍一覧）ページへアクセス
        $this->get(route('genres.show', $genre))
            ->assertStatus(200)
            ->assertSee('技術書')
            ->assertSee('Laravel入門');
    }

    public function test_ログインユーザーはジャンルを作成更新できる(): void
    {
        // ログインユーザーを準備
        $user = User::factory()->create();

        // ジャンルを作成
        $this->actingAs($user)
            ->post(route('genres.store'), ['name' => 'ビジネス書'])
            ->assertRedirect(route('genres.index'));

        $this->assertDatabaseHas('genres', ['name' => 'ビジネス書']);

        // 作成したジャンルを取得して更新
        $genre = Genre::where('name', 'ビジネス書')->firstOrFail();

        $this->actingAs($user)
            ->put(route('genres.update', $genre), ['name' => '自己啓発'])
            ->assertRedirect(route('genres.index'));

        $this->assertDatabaseHas('genres', [
            'id' => $genre->id,
            'name' => '自己啓発',
        ]);
    }

    public function test_ジャンル作成は名前が空だとバリデーションエラーになる(): void
    {
        $user = User::factory()->create();

        // 空のまま作成リクエストを送信
        $this->actingAs($user)
            ->post(route('genres.store'), [])
            ->assertSessionHasErrors(['name']);
    }

    public function test_書籍が紐付いていないジャンルは削除できる(): void
    {
        $user = User::factory()->create();
        $genre = Genre::factory()->create(['name' => '未使用ジャンル']);

        // 削除リクエストを送信
        $this->actingAs($user)
            ->delete(route('genres.destroy', $genre))
            ->assertRedirect(route('genres.index'));

        // DBから削除されていることを確認
        $this->assertDatabaseMissing('genres', ['id' => $genre->id]);
    }

    public function test_書籍が紐付いているジャンルは削除できない(): void
    {
        $user = User::factory()->create();
        $genre = Genre::factory()->create(['name' => '使用中ジャンル']);
        $book = Book::factory()->create();
        $genre->books()->attach($book->id);

        // 削除リクエストを送信するとエラーメッセージ付きでリダイレクトされる
        $this->actingAs($user)
            ->delete(route('genres.destroy', $genre))
            ->assertRedirect(route('genres.index'))
            ->assertSessionHas('error');

        // DBにまだ残っていることを確認
        $this->assertDatabaseHas('genres', ['id' => $genre->id]);
    }
}
