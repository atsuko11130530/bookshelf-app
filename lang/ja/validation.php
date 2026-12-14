<?php

return [
    'accepted' => ':attributeを承認してください。',
    'array' => ':attributeには配列を指定してください。',
    'confirmed' => ':attributeと確認用の値が一致しません。',
    'date' => ':attributeには有効な日付を指定してください。',
    'digits' => ':attributeは:digits桁で指定してください。',
    'email' => ':attributeには有効なメールアドレスを指定してください。',
    'exists' => '選択された:attributeは正しくありません。',
    'integer' => ':attributeには整数を指定してください。',
    'max' => [
        'numeric' => ':attributeには:max以下の数字を指定してください。',
        'string' => ':attributeは:max文字以下で指定してください。',
    ],
    'min' => [
        'array' => ':attributeは:min個以上指定してください。',
        'numeric' => ':attributeには:min以上の数字を指定してください。',
        'string' => ':attributeは:min文字以上で指定してください。',
    ],
    'numeric' => ':attributeには数字を指定してください。',
    'required' => ':attributeは必須です。',
    'string' => ':attributeには文字列を指定してください。',
    'unique' => '指定の:attributeは既に使用されています。',
    'url' => ':attributeには有効なURLを指定してください。',

    'custom' => [
        'name' => [
            'required' => 'お名前を入力してください',
        ],
        'email' => [
            'required' => 'メールアドレスを入力してください',
            'email' => 'メールアドレスはメール形式で入力してください',
        ],
        'password' => [
            'required' => 'パスワードを入力してください',
            'min' => 'パスワードは8文字以上で入力してください',
            'confirmed' => 'パスワードと一致しません',
        ],
    ],

    'attributes' => [
        'name' => '名前',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'password_confirmation' => 'パスワード（確認）',
        'title' => 'タイトル',
        'author' => '著者',
        'isbn' => 'ISBN',
        'published_date' => '出版日',
        'description' => '説明',
        'image_url' => '画像URL',
        'genres' => 'ジャンル',
        'rating' => '評価',
        'comment' => 'コメント',
    ],
];
