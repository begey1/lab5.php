@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Категорії блогу</h1>

    <p>Переглядайте дописи за тематичними категоріями.</p>

    @if($categories->isEmpty())
        <p>Категорій поки немає.</p>
    @else
        <div class="categories-list">
            @foreach($categories as $category)
                <div class="category-card">
                    <h2>
                        <a href="{{ route('categories.show', $category->id) }}">
                            {{ $category->name }}
                        </a>
                    </h2>

                    <p>
                        Кількість дописів: {{ $category->posts_count }}
                    </p>

                    @if($category->description)
                        <p>{{ $category->description }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
