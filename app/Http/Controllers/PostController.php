<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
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
        $this->authorize('create', Post::class);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('posts.create', compact('categories', 'tags'));
    }

    public function store(StorePostRequest $request)
    {
        $this->authorize('create', Post::class);

        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $validated['user_id'] = Auth::id();

        $post = Post::create($validated);
        $post->tags()->sync($tagIds);

        return redirect()->route('posts.index')
            ->with('success', 'Дописи успішно створено.');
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

        $this->authorize('update', $post);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(StorePostRequest $request, string $id)
    {
        $post = Post::findOrFail($id);

        $this->authorize('update', $post);

        $validated = $request->validated();

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $post->update($validated);
        $post->tags()->sync($tagIds);

        return redirect()->route('posts.show', $post->id)
            ->with('success', 'Дописи успішно оновлено.');
    }

    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        $this->authorize('delete', $post);

        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Дописи успішно видалено.');
    }
}
