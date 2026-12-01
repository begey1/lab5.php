<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'API Інтернет-блогу',
    description: 'REST API для перегляду та керування дописами інтернет-блогу'
)]
#[OA\Server(
    url: 'http://127.0.0.1:8000',
    description: 'Локальний сервер'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'Sanctum Token'
)]
class OpenApiSpec
{
}
