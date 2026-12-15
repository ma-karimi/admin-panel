<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Support\SlugHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CheckSlugController extends Controller
{
    #[OA\Post(
        path: '/api/v2/mag/check-slug',
        summary: 'Check whether a slug belongs to a category or a post',
        tags: ['Blog Categories'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['slug'],
                properties: [
                    new OA\Property(property: 'slug', type: 'string', example: 'tutorials'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Returns slug type (category or post)'),
            new OA\Response(response: 422, description: 'Validation error when slug is missing'),
        ]
    )]
    public function __invoke(Request $request): JsonResponse
    {
        $slug = trim((string) $request->input('slug', ''));

        if ($slug === '') {
            return response()->json(['message' => 'slug is required'], 422);
        }

        $normalized = SlugHelper::slugify(rawurldecode($slug));
        $exists = BlogCategory::enabled()->where('slug', $normalized)->exists();

        return response()->json([
            'type' => $exists ? 'category' : 'post',
        ]);
    }
}
