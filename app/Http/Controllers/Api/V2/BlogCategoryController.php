<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogPostResource;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Support\SlugHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class BlogCategoryController extends Controller
{
    #[OA\Get(
        path: '/api/v2/blog-categories/{slug}',
        summary: 'Get published posts in a blog category',
        tags: ['Blog Categories'],
        parameters: [
            new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: 'tutorials')),
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Category metadata and paginated posts'),
            new OA\Response(response: 404, description: 'Category not found'),
        ]
    )]
    public function __invoke(Request $request, string $slug): JsonResponse
    {
        $normalizedSlug = SlugHelper::slugify(rawurldecode($slug));

        $category = BlogCategory::enabled()
            ->where('slug', $normalizedSlug)
            ->firstOrFail();

        $categoryIds = $category->descendantsAndSelf($category->id)->pluck('id');

        $paginator = BlogPost::query()
            ->enabled()
            ->published()
            ->with(['blog_category:id,title,slug', 'author:id,name'])
            ->where(function ($query) use ($categoryIds) {
                $query->whereIn('blog_category_id', $categoryIds)
                    ->orWhereHas('blog_categories', fn ($q) => $q->whereIn('blog_categories.id', $categoryIds));
            })
            ->latest('published_at')
            ->latest('id')
            ->paginate(15);

        $categories = BlogCategory::enabled()
            ->orderBy('title')
            ->get(['id', 'title', 'slug']);

        $robotsMeta = ($category->noindex || $request->filled('page'))
            ? 'noindex,follow'
            : 'index,follow';

        return response()->json([
            'category' => [
                'id' => $category->id,
                'title' => $category->title,
                'slug' => $category->slug,
                'noindex' => $category->noindex,
            ],
            'items' => [
                'data' => BlogPostResource::collection($paginator->getCollection())->resolve($request),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
            'categories' => $categories,
            'seo' => [
                'title' => $category->title,
                'description' => $category->excerpt,
                'robots_meta' => $robotsMeta,
            ],
        ]);
    }
}
