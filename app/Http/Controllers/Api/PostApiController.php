<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class PostApiController extends Controller
{
    #[OA\Get(
        path: '/api/v1/posts',
        summary: 'Отримати список дописів',
        tags: ['Дописи'],
        responses: [
            new OA\Response(response: 200, description: 'Список дописів'),
        ]
    )]
    public function index()
    {
        $posts = Post::with(['category', 'tags'])
            ->latest()
            ->paginate(10);

        return PostResource::collection($posts);
    }

    #[OA\Get(
        path: '/api/v1/posts/{id}',
        summary: 'Отримати один допис',
        tags: ['Дописи'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Допис знайдено'),
            new OA\Response(response: 404, description: 'Допис не знайдено'),
        ]
    )]
    public function show(string $id)
    {
        $post = Post::with(['category', 'tags'])->findOrFail($id);

        return new PostResource($post);
    }

    #[OA\Post(
        path: '/api/v1/posts',
        summary: 'Створити допис',
        tags: ['Дописи'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['title', 'content'],
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Мій перший допис'),
                    new OA\Property(property: 'content', type: 'string', example: 'Текст допису'),
                    new OA\Property(property: 'category_id', type: 'integer', nullable: true, example: 1),
                    new OA\Property(property: 'status', type: 'string', enum: ['draft', 'published'], example: 'published'),
                    new OA\Property(property: 'tags', type: 'array', items: new OA\Items(type: 'integer')),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Допис створено'),
            new OA\Response(response: 401, description: 'Необхідна авторизація'),
            new OA\Response(response: 422, description: 'Помилка валідації'),
        ]
    )]
    public function store(Request $request)
    {
        $this->authorize('create', Post::class);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'status' => ['sometimes', 'in:draft,published'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        $tagIds = $validated['tags'] ?? [];
        unset($validated['tags']);

        $validated['user_id'] = $request->user()->id;

        $post = Post::create($validated);
        $post->tags()->sync($tagIds);

        return (new PostResource($post->load(['category', 'tags'])))
            ->response()
            ->setStatusCode(201);
    }

    #[OA\Put(
        path: '/api/v1/posts/{id}',
        summary: 'Оновити допис',
        tags: ['Дописи'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'title', type: 'string', example: 'Оновлений заголовок'),
                    new OA\Property(property: 'content', type: 'string', example: 'Оновлений текст'),
                    new OA\Property(property: 'category_id', type: 'integer', nullable: true),
                    new OA\Property(property: 'status', type: 'string', enum: ['draft', 'published']),
                    new OA\Property(property: 'tags', type: 'array', items: new OA\Items(type: 'integer')),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Допис оновлено'),
            new OA\Response(response: 401, description: 'Необхідна авторизація'),
            new OA\Response(response: 403, description: 'Немає прав на редагування'),
            new OA\Response(response: 404, description: 'Допис не знайдено'),
        ]
    )]
    #[OA\Patch(
        path: '/api/v1/posts/{id}',
        summary: 'Частково оновити допис',
        tags: ['Дописи'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        requestBody: new OA\RequestBody(
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'title', type: 'string'),
                    new OA\Property(property: 'content', type: 'string'),
                    new OA\Property(property: 'status', type: 'string', enum: ['draft', 'published']),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Допис оновлено'),
            new OA\Response(response: 401, description: 'Необхідна авторизація'),
            new OA\Response(response: 403, description: 'Немає прав на редагування'),
        ]
    )]
    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        $this->authorize('update', $post);

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'content' => ['sometimes', 'required', 'string'],
            'category_id' => ['sometimes', 'nullable', 'integer', 'exists:categories,id'],
            'status' => ['sometimes', 'in:draft,published'],
            'tags' => ['sometimes', 'array'],
            'tags.*' => ['integer', 'exists:tags,id'],
        ]);

        if (array_key_exists('tags', $validated)) {
            $post->tags()->sync($validated['tags']);
            unset($validated['tags']);
        }

        $post->update($validated);

        return new PostResource($post->load(['category', 'tags']));
    }

    #[OA\Delete(
        path: '/api/v1/posts/{id}',
        summary: 'Видалити допис',
        tags: ['Дописи'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer')
            ),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Допис видалено'),
            new OA\Response(response: 401, description: 'Необхідна авторизація'),
            new OA\Response(response: 403, description: 'Немає прав на видалення'),
            new OA\Response(response: 404, description: 'Допис не знайдено'),
        ]
    )]
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        $this->authorize('delete', $post);

        $post->delete();

        return response()->noContent();
    }
}
