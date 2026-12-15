<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class IndexBookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keyword' => ['nullable', 'string', 'max:255'],
            'genre' => ['nullable', 'integer', 'exists:genres,id'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'keyword.string' => '検索キーワードは文字列で入力してください。',
            'keyword.max' => '検索キーワードは255文字以内で入力してください。',
            'genre.integer' => 'ジャンルIDは整数で指定してください。',
            'genre.exists' => '指定されたジャンルは存在しません。',
            'per_page.integer' => '表示件数は整数で指定してください。',
            'per_page.min' => '表示件数は1件以上で指定してください。',
            'per_page.max' => '表示件数は100件以下で指定してください。',
        ];
    }
}
