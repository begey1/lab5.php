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
        $post = Post::factory()->create();

        $this->get('/posts')
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_existing_post_can_be_viewed(): void
    {
        $post = Post::factory()->create();

        $this->get('/posts/'.$post->id)
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_missing_post_returns_404(): void
    {
        $this->get('/posts/999')->assertNotFound();
    }

    public function test_guest_is_redirected_from_post_creation_form(): void
    {
        $this->get('/posts/create')
            ->assertRedirect(route('login'));
    }

    public function test_author_can_access_post_edit_form(): void
    {
        $author = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $author->id]);

        $this->actingAs($author)
            ->get('/posts/'.$post->id.'/edit')
            ->assertOk();
    }

    public function test_guest_cannot_create_post(): void
    {
        $category = Category::factory()->create();

        $this->post('/posts', [
            'title' => 'Тестовий допис',
            'content' => 'Текст тестового допису.',
            'category_id' => $category->id,
            'status' => 'published',
        ])->assertRedirect(route('login'));
    }

    public function test_author_can_create_post(): void
    {
        $author = User::factory()->create(['role' => 'author']);
        $category = Category::factory()->create();

        $this->actingAs($author)
            ->post('/posts', [
                'title' => 'Новий допис',
                'content' => 'Текст нового допису.',
                'category_id' => $category->id,
                'status' => 'published',
            ])
            ->assertRedirect(route('posts.index'));

        $this->assertDatabaseHas('posts', [
            'title' => 'Новий допис',
            'user_id' => $author->id,
        ]);
    }

    public function test_author_can_update_post(): void
    {
        $author = User::factory()->create(['role' => 'author']);
        $post = Post::factory()->create(['user_id' => $author->id]);

        $this->actingAs($author)
            ->put('/posts/'.$post->id, [
                'title' => 'Оновлений заголовок',
                'content' => 'Оновлений текст допису.',
                'category_id' => $post->category_id,
                'status' => 'published',
            ])
            ->assertRedirect(route('posts.show', $post->id));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Оновлений заголовок',
        ]);
    }

    public function test_author_can_delete_post(): void
    {
        $author = User::factory()->create(['role' => 'author']);
        $post = Post::factory()->create(['user_id' => $author->id]);

        $this->actingAs($author)
            ->delete('/posts/'.$post->id)
            ->assertRedirect(route('posts.index'));

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }
}
