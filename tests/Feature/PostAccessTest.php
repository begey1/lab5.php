<?php

namespace Tests\Feature;

use Tests\TestCase;

class PostAccessTest extends TestCase
{
    /**
     * Перевірка отримання списку публікацій.
     */
    public function test_posts_list_is_available(): void
    {
        $response = $this->getJson('/posts');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data');
    }

    /**
     * Перевірка отримання однієї публікації.
     */
    public function test_existing_post_can_be_viewed(): void
    {
        $response = $this->getJson('/posts/1');

        $response
            ->assertOk()
            ->assertJsonPath('data.id', 1)
            ->assertJsonPath('data.title', 'Перший допис блогу');
    }

    /**
     * Перевірка відповіді для неіснуючої публікації.
     */
    public function test_missing_post_returns_404(): void
    {
        $response = $this->getJson('/posts/999');

        $response
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }

    /**
     * Перевірка заборони створення публікації без ролі.
     */
    public function test_guest_cannot_create_post(): void
    {
        $response = $this->postJson('/posts', [
            'title' => 'Тестова публікація',
            'body' => 'Текст тестової публікації.',
            'category_id' => 1,
            'published_at' => '2026-11-30 15:00:00',
        ]);

        $response
            ->assertForbidden()
            ->assertJsonPath('success', false);
    }

    /**
     * Перевірка створення публікації користувачем з роллю автора.
     */
    public function test_author_can_create_post(): void
    {
        $response = $this
            ->withHeader('X-Author-Role', 'author')
            ->postJson('/posts', [
                'title' => 'Нова публікація',
                'body' => 'Текст нової публікації.',
                'category_id' => 1,
                'published_at' => '2026-11-30 15:00:00',
            ]);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertHeader('X-Security-Policy', 'Enforced');
    }
}
