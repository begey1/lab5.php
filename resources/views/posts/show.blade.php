@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <span class="badge bg-secondary">{{ $post->status }}</span>
        <h1 class="mt-3">{{ $post->title }}</h1>

        <p class="text-muted">
            Автор: {{ $post->user?->name ?? 'Невідомий' }}
            · Категорія: {{ $post->category?->name ?? 'Без категорії' }}
            · Дата: {{ $post->created_at?->format('d.m.Y H:i') }}
        </p>

        <hr>
        <div class="fs-5">{!! nl2br(e($post->content)) !!}</div>

        @if ($post->tags->isNotEmpty())
            <hr>
            <strong>Теги:</strong>
            @foreach ($post->tags as $tag)
                <span class="badge bg-info text-dark">{{ $tag->name }}</span>
            @endforeach
        @endif

        <hr>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Назад до списку</a>
        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-primary">Редагувати</a>
    </div>
</div>

<div class="mt-4">
    <h3>Коментарі ({{ $post->comments->count() }})</h3>
    @forelse ($post->comments as $comment)
        <div class="card mb-2">
            <div class="card-body">
                <strong>{{ $comment->user?->name ?? 'Користувач' }}</strong>
                <p class="mb-0">{{ $comment->content }}</p>
            </div>
        </div>
    @empty
        <p class="text-muted">Коментарів поки немає.</p>
    @endforelse
</div>
@endsection