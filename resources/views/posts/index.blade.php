@extends('layouts.app')

@section('title', 'Усі дописи')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Усі дописи блогу</h1>

    @auth
        <a href="{{ route('posts.create') }}" class="btn btn-primary">
            + Новий допис
        </a>
    @endauth
</div>

@if ($posts->isEmpty())
    <div class="alert alert-info">Поки що дописів немає.</div>
@else
    <div class="row">
        @foreach ($posts as $post)
            <div class="col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <span class="badge bg-secondary">{{ $post->status }}</span>

                        <h3 class="card-title mt-2">{{ $post->title }}</h3>

                        <p class="text-muted">
                            Автор: {{ $post->user?->name ?? 'Невідомий' }}
                            · Категорія: {{ $post->category?->name ?? 'Без категорії' }}
                        </p>

                        <p>{{ \Illuminate\Support\Str::limit($post->content, 180) }}</p>

                        @if ($post->tags->isNotEmpty())
                            <p>
                                @foreach ($post->tags as $tag)
                                    <span class="badge bg-info text-dark">{{ $tag->name }}</span>
                                @endforeach
                            </p>
                        @endif

                        <a href="{{ route('posts.show', $post->id) }}"
                           class="btn btn-outline-primary">Читати</a>

                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post->id) }}"
                               class="btn btn-outline-secondary">Редагувати</a>
                        @endcan

                        @can('delete', $post)
                            <form action="{{ route('posts.destroy', $post->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Видалити цей допис?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger">
                                    Видалити
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{ $posts->links() }}
@endif
@endsection
