@extends('layouts.app')

@section('title', 'Редагування допису')

@section('content')
<h1 class="mb-4">Редагувати допис</h1>

<form action="{{ route('posts.update', $post->id) }}" method="POST" class="card card-body shadow-sm">
    @csrf
    @method('PUT')

    <x-form.input name="title" label="Назва допису" :value="$post->title" />

    <div class="mb-3">
        <label for="content" class="form-label">Текст допису</label>
        <textarea name="content" id="content" rows="7"
                  class="form-control @error('content') is-invalid @enderror">{{ old('content', $post->content) }}</textarea>
        @error('content')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Категорія</label>
        <select name="category_id" id="category_id" class="form-select">
            <option value="">Без категорії</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected(old('category_id', $post->category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Статус</label>
        <select name="status" id="status" class="form-select">
            <option value="draft" @selected(old('status', $post->status) === 'draft')>Чернетка</option>
            <option value="published" @selected(old('status', $post->status) === 'published')>Опубліковано</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Теги</label>
        @foreach ($tags as $tag)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}"
                       id="tag-{{ $tag->id }}"
                       @checked(in_array($tag->id, old('tags', $post->tags->pluck('id')->all())))>
                <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
            </div>
        @endforeach
    </div>

    <div>
        <button type="submit" class="btn btn-primary">Зберегти зміни</button>
        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-secondary">Скасувати</a>
    </div>
</form>
@endsection