<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    private array $posts = [
        [
            'id' => 1,
            'title' => 'Перший допис блогу',
            'body' => 'Це приклад першої публікації нашого інтернет-блогу.',
            'category_id' => 1,
            'published_at' => '2026-11-30 10:00:00',
        ],
        [
            'id' => 2,
            'title' => 'Новини веброзробки',
            'body' => 'Останні новини зі світу веброзробки та програмування.',
            'category_id' => 2,
            'published_at' => '2026-11-30 12:00:00',
        ],
    ];

    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->posts,
        ], 200);
    }

    public function show(string $id): JsonResponse
    {
        foreach ($this->posts as $post) {
            if ($post['id'] === (int) $id) {
                return response()->json([
                    'success' => true,
                    'data' => $post,
                ], 200);
            }
        }

        return response()->json([
            'success' => false,
            'message' => 'Публікацію не знайдено.',
        ], 404);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $post = array_merge(
            ['id' => 3],
            $validated
        );

        return response()->json([
            'success' => true,
            'message' => 'Публікацію успішно створено.',
            'data' => $post,
        ], 201);
    }
}
