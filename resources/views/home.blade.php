@extends('layouts.app')

@section('title', 'Головна')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
    <h1 class="display-5 fw-bold">Ласкаво просимо до інтернет-блогу!</h1>
    <p class="fs-5">Читайте цікаві публікації, переглядайте категорії та діліться власними думками.</p>
    <a href="{{ route('posts.index') }}" class="btn btn-primary btn-lg">Переглянути дописи</a>
    <a href="{{ route('posts.create') }}" class="btn btn-outline-primary btn-lg">Створити допис</a>
</div>
@endsection