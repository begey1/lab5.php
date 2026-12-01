<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'category', 'tags'])
            ->latest()
            ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('posts.create', compact('categories', 'tags'));
    }

    public function store(StorePostRequest $request)
    {
        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $validated['user_id'] = Auth::id() ?? User::query()->value('id');

        if (! $validated['user_id']) {
            return back()->withInput()->with(
                'error',
                'Спочатку потрібно створити користувача.'
            );
        }

        $post = Post::create($validated);
        $post->tags()->sync($tagIds);

        return redirect()->route('posts.index')
            ->with('success', 'Допис успішно створено.');
    }

    public function show(string $id)
    {
        $post = Post::with([
            'user',
            'category',
            'tags',
            'comments.user',
            'likes',
        ])->findOrFail($id);

        return view('posts.show', compact('post'));
    }

    public function edit(string $id)
    {
        $post = Post::with('tags')->findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(StorePostRequest $request, string $id)
    {
        $post = Post::findOrFail($id);
        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $post->update($validated);
        $post->tags()->sync($tagIds);

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Допис успішно оновлено.');
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Допис успішно видалено.');
    }
}
