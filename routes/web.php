<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SentryTestController;
use App\Http\Controllers\SystemController;
use Illuminate\Support\Facades\Route;

// Головна сторінка та системна інформація
Route::get('/', [SystemController::class, 'home'])->name('home');
Route::get('/health', [SystemController::class, 'health'])->name('health');
Route::get('/system-info', [SystemController::class, 'info'])->name('system.info');

// Авторизація
Route::middleware('guest')->group(function () {
    Route::get('/login', [WebAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WebAuthController::class, 'login']);

    Route::get('/register', [WebAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [WebAuthController::class, 'register']);
});

// Вихід із системи
Route::post('/logout', [WebAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Створення, редагування та видалення дописів
Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class)
        ->except(['index', 'show']);
});

// Публічний перегляд дописів
Route::resource('posts', PostController::class)
    ->only(['index', 'show']);

// Категорії
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/categories/{id}', [CategoryController::class, 'show'])
    ->whereNumber('id')
    ->name('categories.show');

// Тестування Sentry тільки в локальному середовищі
if (app()->isLocal()) {
    Route::get('/sentry-test', SentryTestController::class)
        ->middleware('auth')
        ->name('sentry.test');
}
