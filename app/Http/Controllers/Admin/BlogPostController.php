<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PostStatus;
use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Models\BlogPost;
use App\Support\SlugHelper;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:blog-posts.create|blog-posts.edit|blog-posts.delete')->only('index');
        $this->middleware('permission:blog-posts.create')->only(['create', 'store']);
        $this->middleware('permission:blog-posts.edit')->only(['edit', 'update', 'toggleFeatured']);
        $this->middleware('permission:blog-posts.delete')->only('destroy');
    }
    public function index(Request $request): View
    {
        $title = trim((string) $request->input('title', ''));
        $status = $request->input('status');
        $categoryId = $request->input('blog_category_id');

        $posts = BlogPost::query()
            ->with(['blog_category:id,title,slug', 'author:id,name'])
            ->when($title !== '', fn ($q) => $q->where('title', 'like', "%{$title}%"))
            ->when($status !== null && $status !== '', fn ($q) => $q->where('status', (int) $status))
            ->when($categoryId !== null && $categoryId !== '', function ($q) use ($categoryId) {
                $q->where(function ($sub) use ($categoryId) {
                    $sub->where('blog_category_id', (int) $categoryId)
                        ->orWhereHas('blog_categories', fn ($c) => $c->where('blog_categories.id', (int) $categoryId));
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $situations = PostStatus::map();
        $categories = BlogCategory::allWithTitle();

        return view('admin.blog-posts.index', compact(
            'posts',
            'situations',
            'categories',
            'title',
            'status',
            'categoryId'
        ));
    }

    public function create(): View
    {
        $categories = BlogCategory::allWithTitle();
        $situations = PostStatus::map();

        return view('admin.blog-posts.create', compact('categories', 'situations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => SlugHelper::slugify($request->input('slug') ?: $request->input('title')),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:blog_posts,title'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'unique:blog_posts,slug'],
            'view_name' => ['required', 'string', 'max:1000'],
            'blog_category_id' => ['required', 'integer', 'exists:blog_categories,id'],
            'blog_categories' => ['required', 'array', 'min:1'],
            'blog_categories.*' => ['integer', 'exists:blog_categories,id'],
            'status' => ['required', 'integer', Rule::in(array_keys(PostStatus::map()))],
            'featured' => ['nullable', 'boolean'],
            'publish_mode' => ['nullable', 'in:now,schedule'],
            'published_at' => ['nullable', 'date'],
            'file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string'],
            'source' => ['nullable', 'string', 'max:500'],
            'source_name' => ['nullable', 'string', 'max:255'],
        ]);

        $featuredImage = null;
        if ($request->hasFile('file')) {
            $featuredImage = $request->file('file')->store('blog-posts', 'public');
        }

        $post = BlogPost::create([
            'title' => $validated['title'],
            'meta_title' => $validated['meta_title'] ?? null,
            'slug' => $validated['slug'],
            'view_name' => $validated['view_name'],
            'blog_category_id' => $validated['blog_category_id'],
            'status' => (int) $validated['status'],
            'featured' => (bool) ($validated['featured'] ?? false),
            'published_at' => $this->resolvePublishedAt($request),
            'featured_image' => $featuredImage,
            'image_alt' => $validated['image_alt'] ?? null,
            'content' => $validated['content'] ?? null,
            'excerpt' => $validated['excerpt'] ?? null,
            'source' => $validated['source'] ?? null,
            'source_name' => $validated['source_name'] ?? null,
            'created_by' => Auth::id(),
        ]);

        $categoryIds = collect($validated['blog_categories'])
            ->push((int) $validated['blog_category_id'])
            ->unique()
            ->values()
            ->all();

        $post->blog_categories()->sync($categoryIds);

        return redirect()
            ->route('dashboard.blog-posts.index')
            ->with('success', 'پست با موفقیت ایجاد شد.');
    }

    public function edit(BlogPost $blogPost): View
    {
        $blogPost->load('blog_categories:id,title', 'blog_category:id,title,slug');
        $categories = BlogCategory::allWithTitle();
        $situations = PostStatus::map();

        return view('admin.blog-posts.edit', [
            'post' => $blogPost,
            'categories' => $categories,
            'situations' => $situations,
        ]);
    }

    public function update(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $request->merge([
            'slug' => SlugHelper::slugify($request->input('slug') ?: $request->input('title')),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('blog_posts', 'title')->ignore($blogPost->id)],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_posts', 'slug')->ignore($blogPost->id)],
            'view_name' => ['required', 'string', 'max:1000'],
            'blog_category_id' => ['required', 'integer', 'exists:blog_categories,id'],
            'blog_categories' => ['required', 'array', 'min:1'],
            'blog_categories.*' => ['integer', 'exists:blog_categories,id'],
            'status' => ['required', 'integer', Rule::in(array_keys(PostStatus::map()))],
            'featured' => ['nullable', 'boolean'],
            'publish_mode' => ['nullable', 'in:now,schedule'],
            'published_at' => ['nullable', 'date'],
            'file' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:10240'],
            'image_alt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string'],
            'excerpt' => ['nullable', 'string'],
            'source' => ['nullable', 'string', 'max:500'],
            'source_name' => ['nullable', 'string', 'max:255'],
        ]);

        $featuredImage = $blogPost->featured_image;
        if ($request->hasFile('file')) {
            if ($featuredImage && Storage::disk('public')->exists($featuredImage)) {
                Storage::disk('public')->delete($featuredImage);
            }
            $featuredImage = $request->file('file')->store('blog-posts', 'public');
        }

        $blogPost->update([
            'title' => $validated['title'],
            'meta_title' => $validated['meta_title'] ?? null,
            'slug' => $validated['slug'],
            'view_name' => $validated['view_name'],
            'blog_category_id' => $validated['blog_category_id'],
            'status' => (int) $validated['status'],
            'featured' => (bool) ($validated['featured'] ?? false),
            'published_at' => $this->resolvePublishedAt($request, $blogPost),
            'featured_image' => $featuredImage,
            'image_alt' => $validated['image_alt'] ?? null,
            'content' => $validated['content'] ?? null,
            'excerpt' => $validated['excerpt'] ?? null,
            'source' => $validated['source'] ?? null,
            'source_name' => $validated['source_name'] ?? null,
            'updated_by' => Auth::id(),
        ]);

        $categoryIds = collect($validated['blog_categories'])
            ->push((int) $validated['blog_category_id'])
            ->unique()
            ->values()
            ->all();

        $blogPost->blog_categories()->sync($categoryIds);

        return redirect()
            ->route('dashboard.blog-posts.index')
            ->with('success', 'پست با موفقیت بروزرسانی شد.');
    }

    public function toggleFeatured(Request $request, BlogPost $blogPost): RedirectResponse
    {
        $blogPost->update([
            'featured' => ! (bool) $blogPost->featured,
            'updated_by' => Auth::id(),
        ]);

        $message = $blogPost->featured
            ? 'پست به عنوان پست منتخب علامت‌گذاری شد.'
            : 'پست از حالت منتخب خارج شد.';

        return redirect()
            ->back()
            ->with('success', $message);
    }

    public function destroy(BlogPost $blogPost): RedirectResponse
    {
        $blogPost->delete();

        return redirect()
            ->route('dashboard.blog-posts.index')
            ->with('success', 'پست با موفقیت حذف شد.');
    }

    protected function resolvePublishedAt(Request $request, ?BlogPost $existing = null): ?Carbon
    {
        if ((int) $request->input('status') !== PostStatus::Published->value) {
            return null;
        }

        if ($request->input('publish_mode') === 'schedule' && $request->filled('published_at')) {
            return Carbon::parse($request->input('published_at'), 'Asia/Tehran')->utc();
        }

        return $existing?->published_at && $request->input('publish_mode') !== 'now'
            ? $existing->published_at
            : now();
    }
}
