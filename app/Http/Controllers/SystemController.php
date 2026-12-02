<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class SystemController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'application' => 'Internet Blog',
        ]);
    }

    public function info(): JsonResponse
    {
        return response()->json([
            'application' => config('app.name'),
            'environment' => app()->environment(),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
        ]);
    }
}
