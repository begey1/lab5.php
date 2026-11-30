<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Тимчасове сховище публікацій.
     */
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

    /**
     * Повертає список публікацій.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->posts,
        ], 200);
    }

    /**
     * Повертає одну публікацію за ідентифікатором.
     */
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

    /**
     * Створює нову публікацію.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'category_id' => ['required', 'integer', 'min:1'],
            'published_at' => ['required', 'date'],
        ]);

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
