<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * トップページは書籍一覧へリダイレクトされる
     */
    public function test_the_application_redirects_to_books_index(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('books.index'));
    }
}
