<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogPostResource;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Support\SlugHelper;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BlogPostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $categories = BlogCategory::enabled()
            ->orderBy('title')
            ->get(['id', 'title', 'slug']);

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
