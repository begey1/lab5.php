<?php

namespace App\Services;

use App\Jobs\SendPostCreatedNotificationJob;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostService
{
    public function create(array $data, int $userId): Post
    {
        return DB::transaction(function () use ($data, $userId) {
            $tagIds = $data['tags'] ?? [];
            unset($data['tags']);

            $data['user_id'] = $userId;

            $post = Post::create($data);
            $post->tags()->sync($tagIds);
            $post->load(['user', 'category', 'tags']);

            SendPostCreatedNotificationJob::dispatch($post->id);

            return $post;
        });
    }

    public function update(Post $post, array $data): Post
    {
        return DB::transaction(function () use ($post, $data) {
            if (array_key_exists('tags', $data)) {
                $post->tags()->sync($data['tags'] ?? []);
                unset($data['tags']);
            }

            $post->update($data);

            return $post->load(['user', 'category', 'tags']);
        });
    }

    public function delete(Post $post): void
    {
        DB::transaction(function () use ($post) {
            $post->delete();
        });
    }

    public function calculateReadingTime(string $content): int
    {
        preg_match_all('/[\p{L}\p{N}]+/u', strip_tags($content), $matches);

        $wordCount = count($matches[0]);

        return max(1, (int) ceil($wordCount / 200));
    }
}
