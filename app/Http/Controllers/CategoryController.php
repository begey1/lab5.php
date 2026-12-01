<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('posts')
            ->orderBy('name')
            ->get();

        return view('categories.index', compact('categories'));
    }

    public function show(string $id)
    {
        $category = Category::with('posts.user', 'posts.tags')
            ->findOrFail($id);

        return view('categories.show', compact('category'));
    }
}
