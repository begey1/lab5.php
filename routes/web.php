<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'Ласкаво просимо до Інтернет-блогу!',
    ]);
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

Route::prefix('posts')->name('posts.')->group(function () {
    Route::get('/', [PostController::class, 'index'])
        ->name('index');

    Route::post('/', [PostController::class, 'store'])
        ->middleware('author.access')
        ->name('store');

    Route::get('/{id}', [PostController::class, 'show'])
        ->whereNumber('id')
        ->name('show');
});

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');
