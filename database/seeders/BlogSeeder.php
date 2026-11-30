<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        // Створюємо користувачів
        $users = User::factory()->count(5)->create();

        // Створюємо категорії
        $categories = Category::factory()->count(5)->create();

        // Створюємо теги
        $tagNames = [
            'PHP',
            'Laravel',
            'Programming',
            'Web Development',
            'Database',
            'Technology',
            'Tutorial',
            'IT',
        ];

        $tags = collect();

        foreach ($tagNames as $name) {
            $tags->push(Tag::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => 'Тег для дописів на тему '.$name,
            ]));
        }

        // Створюємо 20 дописів
        foreach (range(1, 20) as $i) {
            $post = Post::factory()->create([
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
            ]);

            // Прив'язуємо від 2 до 3 тегів
            $post->tags()->sync(
                $tags->random(rand(2, 3))->pluck('id')->toArray()
            );

            // Створюємо коментарі
            foreach (range(1, rand(2, 4)) as $j) {
                Comment::create([
                    'post_id' => $post->id,
                    'user_id' => $users->random()->id,
                    'content' => fake()->paragraph(),
                    'status' => fake()->randomElement([
                        'pending',
                        'approved',
                        'rejected',
                    ]),
                ]);
            }

            // Створюємо вподобання від різних користувачів
            foreach ($users->random(rand(1, 3)) as $user) {
                Like::create([
                    'user_id' => $user->id,
                    'post_id' => $post->id,
                    'type' => 'like',
                ]);
            }
        }
    }
}
