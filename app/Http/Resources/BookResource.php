<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'isbn' => $this->isbn,
            'published_date' => $this->published_date,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'user_id' => $this->user_id,
            'user_name' => $this->whenLoaded('user', fn() => $this->user->name),
            'genres' => $this->whenLoaded('genres', function () {
                return $this->genres->map(fn($genre) => [
                    'id' => $genre->id,
                    'name' => $genre->name,
                ]);
            }),
            'reviews_count' => $this->whenCounted('reviews'),
            'reviews_avg_rating' => $this->when(
                $this->reviews_avg_rating !== null,
                fn() => round((float) $this->reviews_avg_rating, 2)
            ),
            'reviews' => $this->whenLoaded('reviews', function () {
                return $this->reviews->map(fn($review) => [
                    'user_name' => $review->user?->name,
                    'rating' => $review->rating,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at?->toISOString(),
                ]);
            }),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
