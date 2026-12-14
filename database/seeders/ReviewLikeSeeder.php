<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewLikeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $reviews = Review::all();

        foreach ($reviews as $index => $review) {
            // 自分のレビュー投稿者を除外したユーザーから0〜3人を選択
            $otherUsers = $users->where('id', '!=', $review->user_id);
            $likeCount = $index % 4; // 0〜3人

            if ($likeCount > 0) {
                $likerIds = $otherUsers->random($likeCount)->pluck('id')->all();
                $review->likedByUsers()->syncWithoutDetaching($likerIds);
            }
        }
    }
}
