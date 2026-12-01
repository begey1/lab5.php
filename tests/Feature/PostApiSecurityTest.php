<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_create_post_without_token(): void
    {
        $response = $this->postJson('/api/v1/posts', [
            'title' => 'Тестовий допис',
            'content' => 'Текст допису',
        ]);

        $response->assertUnauthorized();
    }

    public function test_user_cannot_delete_another_users_post(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $post = Post::create([
            'user_id' => $owner->id,
            'title' => 'Чужий допис',
            'content' => 'Текст чужого допису',
            'status' => 'published',
        ]);

        $response = $this->actingAs($otherUser, 'sanctum')
            ->deleteJson('/api/v1/posts/' . $post->id);

        $response->assertForbidden();
        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_owner_can_delete_own_post(): void
    {
        $user = User::factory()->create();

        $post = Post::create([
            'user_id' => $user->id,
            'title' => 'Мій допис',
            'content' => 'Текст мого допису',
            'status' => 'published',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->deleteJson('/api/v1/posts/' . $post->id);

        $response->assertNoContent();

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }
}
