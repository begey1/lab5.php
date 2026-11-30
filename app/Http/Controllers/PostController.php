<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // Отримання всіх дописів
    public function index(): JsonResponse
    {
        $posts = Post::with(['user', 'category', 'tags'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $posts,
        ]);
    }

    // Отримання одного допису
    public function show(string $id): JsonResponse
    {
        $post = Post::with(['user', 'category', 'tags', 'comments', 'likes'])
            ->find($id);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Допис не знайдено.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $post,
        ]);
    }

    // Створення допису
    public function store(StorePostRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $validated['user_id'] = Auth::id() ?? Post::first()?->user_id
            ?? User::first()?->id;

        if (! $validated['user_id']) {
            return response()->json([
                'success' => false,
                'message' => 'Спочатку потрібно створити користувача.',
            ], 422);
        }

        $post = Post::create($validated);
        $post->tags()->sync($tagIds);

        return response()->json([
            'success' => true,
            'message' => 'Допис успішно створено.',
            'data' => $post->load(['user', 'category', 'tags']),
        ], 201);
    }

    // Оновлення допису
    public function update(StorePostRequest $request, string $id): JsonResponse
    {
        $post = Post::find($id);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Допис не знайдено.',
            ], 404);
        }

        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? null;
        unset($validated['tags']);

        $post->update($validated);

        if ($tagIds !== null) {
            $post->tags()->sync($tagIds);
        }

        return response()->json([
            'success' => true,
            'message' => 'Допис успішно оновлено.',
            'data' => $post->load(['user', 'category', 'tags']),
        ]);
    }

    // Видалення допису
    public function destroy(string $id): JsonResponse
    {
        $post = Post::find($id);

        if (! $post) {
            return response()->json([
                'success' => false,
                'message' => 'Допис не знайдено.',
            ], 404);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Допис успішно видалено.',
        ]);
    }
}
