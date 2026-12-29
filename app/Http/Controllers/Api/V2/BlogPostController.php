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

class BlogPostController extends Controller
{
    #[OA\Get(
        path: '/api/v2/blog-posts',
        summary: 'List published blog posts',
        tags: ['Blog Posts'],
        parameters: [
            new OA\Parameter(name: 'page', in: 'query', required: false, schema: new OA\Schema(type: 'integer', example: 1)),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of published blog posts and enabled categories'),
        ]
    )]
    public function index(Request $request): JsonResponse
    {
        $categories = BlogCategory::enabled()
            ->whereIsRoot()
            ->orderBy('ordering')
            ->orderBy('lft')
            ->with([
                'children' => fn ($q) => $q->enabled()->orderBy('ordering')->orderBy('lft'),
                'children.children' => fn ($q) => $q->enabled()->orderBy('ordering')->orderBy('lft'),
            ])
            ->get()
            ->map(fn (BlogCategory $category) => $category->toPublicArray())
            ->values()
            ->all();

        $paginator = BlogPost::query()
            ->enabled()
            ->published()
            ->with(['blog_category:id,title,slug', 'author:id,name'])
            ->latest('published_at')
            ->latest('id')
            ->paginate(12);

        return response()->json([
            'items' => [
                'data' => BlogPostResource::collection($paginator->getCollection())->resolve($request),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
            'categories' => $categories,
            'seo' => [
                'title' => 'مجله ' . config('app.name', 'جالیزان هاب'),
                'description' => 'آخرین مقالات و مطالب آموزشی',
            ],
        ]);
    }

    #[OA\Get(
        path: '/api/v2/blog-posts/featured',
        summary: 'Get up to 5 most recent featured published blog posts with details',
        tags: ['Blog Posts'],
        responses: [
            new OA\Response(response: 200, description: 'List of up to 5 recent featured blog posts'),
        ]
    )]
    public function featured(Request $request): JsonResponse
    {
        $posts = BlogPost::query()
            ->enabled()
            ->published()
            ->featured()
            ->with(['blog_category:id,title,slug', 'blog_categories:id,title,slug', 'author:id,name'])
            ->latest('published_at')
            ->latest('id')
            ->limit(5)
            ->get();

        return response()->json([
            'items' => BlogPostResource::collection($posts)->resolve($request),
        ]);
    }

    #[OA\Get(
        path: '/api/v2/blog-posts/{slug}',
        summary: 'Get a single published blog post by slug',
        tags: ['Blog Posts'],
        parameters: [
            new OA\Parameter(name: 'slug', in: 'path', required: true, schema: new OA\Schema(type: 'string', example: 'getting-started')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Blog post details, next post, and related posts'),
            new OA\Response(response: 404, description: 'Blog post not found'),
        ]
    )]
    public function show(Request $request, string $slug): JsonResponse
    {
        $normalizedSlug = SlugHelper::slugify(rawurldecode($slug));

        $blog = BlogPost::query()
            ->enabled()
            ->published()
            ->with(['blog_category:id,title,slug', 'blog_categories:id,title,slug', 'author:id,name'])
            ->where('slug', $normalizedSlug)
            ->firstOrFail();

        $blog->increment('views_count');

        $nextItem = BlogPost::query()
            ->enabled()
            ->published()
            ->where('id', '>', $blog->id)
            ->orderBy('id')
            ->first(['id', 'title', 'slug', 'blog_category_id']);

        $previousItem = BlogPost::query()
            ->enabled()
            ->published()
            ->where('id', '<', $blog->id)
            ->orderByDesc('id')
            ->first(['id', 'title', 'slug', 'blog_category_id']);

        $news = BlogPost::query()
            ->enabled()
            ->published()
            ->with('blog_category:id,title,slug')
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->limit(10)
            ->get();

        return response()->json([
            'blog' => (new BlogPostResource($blog))->resolve($request),
            'nextItem' => $nextItem,
            'previousItem' => $previousItem,
            'news' => BlogPostResource::collection($news)->resolve($request),
            'seo' => [
                'title' => $blog->meta_title ?: $blog->title,
                'description' => $blog->view_name ?: $blog->excerpt,
            ],
        ]);
    }
}
