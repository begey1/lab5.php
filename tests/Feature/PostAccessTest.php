<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_posts_list_is_available(): void
    {
        Post::factory()->count(3)->create();

        $response = $this->getJson('/posts');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonCount(3, 'data');
    }

    public function test_existing_post_can_be_viewed(): void
    {
        $post = Post::factory()->create();

        $this->getJson('/posts/'.$post->id)
            ->assertOk()
            ->assertJsonPath('data.id', $post->id)
            ->assertJsonPath('data.title', $post->title);
    }

    public function test_missing_post_returns_404(): void
    {
        $this->getJson('/posts/999')
            ->assertNotFound()
            ->assertJsonPath('success', false);
    }

    public function test_guest_cannot_create_post(): void
    {
        $category = Category::factory()->create();

        $this->postJson('/posts', [
            'title' => 'Тестовий допис',
            'content' => 'Текст тестового допису.',
            'category_id' => $category->id,
            'status' => 'published',
        ])->assertForbidden()
            ->assertJsonPath('success', false);
    }

    public function test_author_can_create_post(): void
    {
        User::factory()->create(['role' => 'author']);
        $category = Category::factory()->create();

        $response = $this
            ->withHeader('X-Author-Role', 'author')
            ->postJson('/posts', [
                'title' => 'Новий допис',
                'content' => 'Текст нового допису.',
                'category_id' => $category->id,
                'status' => 'published',
            ]);

        $response->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('posts', [
            'title' => 'Новий допис',
            'content' => 'Текст нового допису.',
        ]);
    }
}
