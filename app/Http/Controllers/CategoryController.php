<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    /**
     * Повертає список категорій блогу.
     */
    public function index(): JsonResponse
    {
        $categories = [
            [
                'id' => 1,
                'name' => 'Технології',
            ],
            [
                'id' => 2,
                'name' => 'Новини',
            ],
            [
                'id' => 3,
                'name' => 'Програмування',
            ],
        ];

        return response()->json([
            'success' => true,
            'data' => $categories,
        ], 200);
    }
}
