@extends('layouts.app')

@section('title', 'Створення допису')

@section('content')
<h1 class="mb-4">Створити новий допис</h1>

<form action="{{ route('posts.store') }}" method="POST" class="card card-body shadow-sm">
    @csrf

    <x-form.input name="title" label="Назва допису" />

    <div class="mb-3">
        <label for="content" class="form-label">Текст допису</label>
        <textarea name="content" id="content" rows="7"
                  class="form-control @error('content') is-invalid @enderror">{{ old('content') }}</textarea>
        @error('content')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Категорія</label>
        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">Без категорії</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Статус</label>
        <select name="status" id="status" class="form-select">
            <option value="draft" @selected(old('status', 'draft') === 'draft')>Чернетка</option>
            <option value="published" @selected(old('status') === 'published')>Опубліковано</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Теги</label>
        @foreach ($tags as $tag)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="tags[]" value="{{ $tag->id }}"
                       id="tag-{{ $tag->id }}" @checked(in_array($tag->id, old('tags', [])))>
                <label class="form-check-label" for="tag-{{ $tag->id }}">{{ $tag->name }}</label>
            </div>
        @endforeach
        @error('tags')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <button type="submit" class="btn btn-primary">Зберегти допис</button>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Скасувати</a>
    </div>
</form>
@endsection