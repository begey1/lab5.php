<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'application' => 'Internet Blog',
    ]);
})->name('health');

Route::get('/system-info', function () {
    return response()->json([
        'application' => config('app.name'),
        'environment' => app()->environment(),
        'php_version' => PHP_VERSION,
        'laravel_version' => app()->version(),
    ]);
})->name('system.info');

// Спочатку маршрути створення та редагування
Route::get('/posts/create', [PostController::class, 'create'])
    ->name('posts.create');

Route::get('/posts/{id}/edit', [PostController::class, 'edit'])
    ->whereNumber('id')
    ->name('posts.edit');

// Основні CRUD-маршрути
Route::resource('posts', PostController::class)
    ->except(['create', 'edit'])
    ->middlewareFor(['store', 'update', 'destroy'], 'author.access');


// Категорії
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/categories/{id}', [CategoryController::class, 'show'])
    ->whereNumber('id')
    ->name('categories.show');
