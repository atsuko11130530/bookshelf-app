<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;

class FavoriteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $books = Book::all();

        foreach ($users as $index => $user) {
            $count = 3 + ($index % 3); // 3〜5冊
            $favoriteBookIds = $books->random($count)->pluck('id')->all();

            $user->favoriteBooks()->syncWithoutDetaching($favoriteBookIds);
        }
    }
}
