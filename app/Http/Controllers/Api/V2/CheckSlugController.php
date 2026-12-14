<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Support\SlugHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckSlugController extends Controller
{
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
