<?php

namespace App\Jobs;

use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendPostCreatedNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public int $postId
    ) {}

    public function handle(): void
    {
        $post = Post::find($this->postId);

        if (! $post) {
            return;
        }

        Log::info('A new blog post has been created.', [
            'post_id' => $post->id,
            'title' => $post->title,
            'user_id' => $post->user_id,
        ]);
    }
}
