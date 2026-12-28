@extends('layouts.admin')

@section('title', 'دسته‌بندی پست‌ها')

@section('content')
    <x-admin.page-header
        title="دسته‌بندی پست‌ها"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'دسته‌بندی پست‌ها'],
        ]"
    >
        <x-slot:actions>
            @can('blog-categories.create')
                <a href="{{ route('dashboard.blog-categories.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    افزودن دسته‌بندی
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.blog-categories.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="search-title">جستجو بر اساس نام</label>
                    <input
                        type="text"
                        id="search-title"
                        name="title"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="نام دسته‌بندی..."
                    />
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-search me-1"></i>
                        اعمال فیلتر
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('dashboard.blog-categories.index') }}" class="btn btn-outline-secondary">
                            پاک کردن
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>نام</th>
                        <th>نامک (Slug)</th>
                        <th>والد</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>
                            <td>
                                <span class="fw-semibold">{{ $category->title }}</span>
                                @if ($category->noindex)
                                    <span class="badge bg-label-warning ms-1">noindex</span>
                                @endif
                            </td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>{{ $category->parent?->title ?? '—' }}</td>
                            <td>
                                @if ($category->state === 1)
                                    <span class="badge bg-label-success">فعال</span>
                                @else
                                    <span class="badge bg-label-secondary">غیرفعال</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a
                                        href="{{ route('dashboard.blog-posts.index', ['blog_category_id' => $category->id]) }}"
                                        class="btn btn-sm btn-outline-info"
                                    >
                                        <i class="bx bx-news me-1"></i>
                                        پست‌ها ({{ $category->direct_posts_count }})
                                    </a>
                                    @can('blog-categories.edit')
                                        <a
                                            href="{{ route('dashboard.blog-categories.edit', $category) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            <i class="bx bx-edit-alt"></i>
                                            ویرایش
                                        </a>
                                    @endcan
                                    @can('blog-categories.delete')
                                        <form
                                            method="POST"
                                            action="{{ route('dashboard.blog-categories.destroy', $category) }}"
                                            onsubmit="return confirm('آیا از حذف این دسته‌بندی مطمئن هستید؟')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bx bx-trash"></i>
                                                حذف
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                دسته‌بندی‌ای یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="card-footer d-flex justify-content-center">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
