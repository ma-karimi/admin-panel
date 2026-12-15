<?php

namespace App\OpenApi;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '2.0.0',
    title: 'Jalizan Hub API',
    description: 'OpenAPI 3.x documentation for Jalizan Hub public and headless V2 APIs.'
)]
#[OA\Server(
    url: '/',
    description: 'Current Application Server'
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT'
)]
#[OA\Tag(name: 'Blog Posts', description: 'Public blog posts endpoints')]
#[OA\Tag(name: 'Blog Categories', description: 'Public blog categories endpoints')]
#[OA\Tag(name: 'Menus', description: 'Public site menu endpoints')]
class OpenApiSpec
{
}
