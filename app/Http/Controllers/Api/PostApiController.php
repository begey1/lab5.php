<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use OpenApi\Attributes as OA;

class PostApiController extends Controller
{
    public function __construct(
        private PostService $postService
    ) {}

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
    public function show(Post $post)
    {
        $post->load(['category', 'tags']);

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
    public function store(StorePostRequest $request)
    {
        $this->authorize('create', Post::class);

        $post = $this->postService->create(
            $request->validated(),
            $request->user()->id
        );

        return (new PostResource($post))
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
    public function update(UpdatePostRequest $request, Post $post)
    {
        $this->authorize('update', $post);

        $post = $this->postService->update(
            $post,
            $request->validated()
        );

        return new PostResource($post);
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
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        $this->postService->delete($post);

        return response()->noContent();
    }
}
