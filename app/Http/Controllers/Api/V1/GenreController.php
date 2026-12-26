<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\JsonResponse;

/**
 * ジャンル公開APIコントローラー
 */
class GenreController extends Controller
{
    /**
     * ジャンル一覧を取得
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $genres = Genre::withCount('books')->orderBy('id')->get();

        return response()->json([
            'data' => $genres,
        ]);
    }
}
