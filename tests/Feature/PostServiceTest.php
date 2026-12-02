<?php

namespace Tests\Feature;

use App\Jobs\SendPostCreatedNotificationJob;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Services\PostService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PostServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_service_creates_post_and_attaches_tags(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $category = Category::factory()->create();

        $tag = Tag::create([
            'name' => 'Laravel',
            'slug' => 'laravel',
            'description' => 'Laravel development',
        ]);

        $service = app(PostService::class);

        $post = $service->create([
            'title' => 'Test blog post',
            'content' => 'This is test content.',
            'category_id' => $category->id,
            'status' => 'published',
            'tags' => [$tag->id],
        ], $user->id);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Test blog post',
            'user_id' => $user->id,
        ]);

        $this->assertDatabaseHas('post_tag', [
            'post_id' => $post->id,
            'tag_id' => $tag->id,
        ]);

        $this->assertTrue($post->tags->contains($tag));

        Queue::assertPushed(SendPostCreatedNotificationJob::class);
    }

    public function test_service_updates_post_and_syncs_tags(): void
    {
        $post = Post::factory()->create();

        $tag = Tag::create([
            'name' => 'PHP',
            'slug' => 'php',
            'description' => 'PHP programming',
        ]);

        $service = app(PostService::class);

        $updatedPost = $service->update($post, [
            'title' => 'Updated title',
            'tags' => [$tag->id],
        ]);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Updated title',
        ]);

        $this->assertDatabaseHas('post_tag', [
            'post_id' => $post->id,
            'tag_id' => $tag->id,
        ]);

        $this->assertTrue($updatedPost->tags->contains($tag));
    }

    public function test_service_deletes_post(): void
    {
        $post = Post::factory()->create();

        $service = app(PostService::class);

        $service->delete($post);

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }
}
