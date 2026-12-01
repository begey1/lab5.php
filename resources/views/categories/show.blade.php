@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Категорія: {{ $category->name }}</h1>

    @if($category->description)
        <p>{{ $category->description }}</p>
    @endif

    <h2>Дописи цієї категорії</h2>

    @forelse($category->posts as $post)
        <article class="post-card">
            <h3>
                <a href="{{ route('posts.show', $post->id) }}">
                    {{ $post->title }}
                </a>
            </h3>

            <p>
                Автор: {{ $post->user->name ?? 'Невідомий автор' }}
            </p>

            <p>{{ Str::limit($post->content, 200) }}</p>

            <a href="{{ route('posts.show', $post->id) }}">
                Читати допис
            </a>
        </article>
    @empty
        <p>У цій категорії поки немає дописів.</p>
    @endforelse

    <a href="{{ route('categories.index') }}">
        Повернутися до категорій
    </a>
</div>
@endsection
