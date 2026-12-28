<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:blog-categories.create|blog-categories.edit|blog-categories.delete')->only('index');
        $this->middleware('permission:blog-categories.create')->only(['create', 'store']);
        $this->middleware('permission:blog-categories.edit')->only(['edit', 'update']);
        $this->middleware('permission:blog-categories.delete')->only('destroy');
    }
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('title', ''));

        $categories = BlogCategory::query()
            ->with('parent:id,title')
            ->withCount('directPosts')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.blog-categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        $categories = BlogCategory::allWithTitle();

        return view('admin.blog-categories.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'slug' => SlugHelper::slugify($request->input('slug') ?: $request->input('title')),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:blog_categories,title'],
            'slug' => ['required', 'string', 'max:255', 'unique:blog_categories,slug'],
            'parent_id' => ['nullable', 'integer', 'exists:blog_categories,id'],
            'noindex' => ['nullable', 'boolean'],
            'state' => ['nullable', 'integer', 'in:0,1'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
        ]);

        BlogCategory::create([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'parent_id' => $validated['parent_id'] ?? null,
            'noindex' => (bool) ($validated['noindex'] ?? false),
            'state' => (int) ($validated['state'] ?? 1),
            'excerpt' => $validated['excerpt'] ?? null,
            'created_by' => Auth::id(),
        ]);

        return redirect()
            ->route('dashboard.blog-categories.index')
            ->with('success', 'دسته‌بندی با موفقیت ایجاد شد.');
    }

    public function edit(BlogCategory $blogCategory): View
    {
        $excludedIds = $blogCategory->descendantsAndSelf($blogCategory->id)->pluck('id')->all();

        $categories = BlogCategory::query()
            ->whereNotIn('id', $excludedIds)
            ->orderBy('title')
            ->pluck('title', 'id')
            ->all();

        return view('admin.blog-categories.edit', [
            'category' => $blogCategory,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, BlogCategory $blogCategory): RedirectResponse
    {
        $request->merge([
            'slug' => SlugHelper::slugify($request->input('slug') ?: $request->input('title')),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('blog_categories', 'title')->ignore($blogCategory->id)],
            'slug' => ['required', 'string', 'max:255', Rule::unique('blog_categories', 'slug')->ignore($blogCategory->id)],
            'parent_id' => ['nullable', 'integer', 'exists:blog_categories,id', Rule::notIn([$blogCategory->id])],
            'noindex' => ['nullable', 'boolean'],
            'state' => ['nullable', 'integer', 'in:0,1'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
        ]);

        $blogCategory->update([
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'parent_id' => $validated['parent_id'] ?? null,
            'noindex' => (bool) ($validated['noindex'] ?? false),
            'state' => (int) ($validated['state'] ?? 1),
            'excerpt' => $validated['excerpt'] ?? null,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('dashboard.blog-categories.index')
            ->with('success', 'دسته‌بندی با موفقیت بروزرسانی شد.');
    }

    public function destroy(BlogCategory $blogCategory): RedirectResponse
    {
        $blogCategory->update(['deleted_by' => Auth::id()]);
        $blogCategory->delete();

        return redirect()
            ->route('dashboard.blog-categories.index')
            ->with('success', 'دسته‌بندی با موفقیت حذف شد.');
    }
}
