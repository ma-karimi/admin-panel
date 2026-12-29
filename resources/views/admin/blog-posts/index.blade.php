@extends('layouts.admin')

@section('title', 'پست‌ها')

@section('content')
    <x-admin.page-header
        title="پست‌ها"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'پست‌ها'],
        ]"
    >
        <x-slot:actions>
            @can('blog-posts.create')
                <a href="{{ route('dashboard.blog-posts.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    افزودن پست جدید
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.blog-posts.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="filter-title">جستجو در عنوان</label>
                    <input
                        type="text"
                        id="filter-title"
                        name="title"
                        value="{{ $title }}"
                        class="form-control"
                        placeholder="عنوان مطلب..."
                    />
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="filter-status">وضعیت</label>
                    <select id="filter-status" name="status" class="form-select">
                        <option value="">همه وضعیت‌ها</option>
                        @foreach ($situations as $key => $label)
                            <option value="{{ $key }}" @selected((string) $status === (string) $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="filter-category">دسته‌بندی</label>
                    <select id="filter-category" name="blog_category_id" class="form-select">
                        <option value="">همه دسته‌بندی‌ها</option>
                        @foreach ($categories as $id => $catTitle)
                            <option value="{{ $id }}" @selected((string) $categoryId === (string) $id)>{{ $catTitle }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bx bx-search"></i>
                        فیلتر
                    </button>
                    @if ($title !== '' || ($status !== null && $status !== '') || ($categoryId !== null && $categoryId !== ''))
                        <a href="{{ route('dashboard.blog-posts.index') }}" class="btn btn-outline-secondary" title="پاک کردن فیلترها">
                            <i class="bx bx-x"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>تصویر</th>
                        <th>نام مطلب اصلی</th>
                        <th>دسته‌بندی</th>
                        <th>وضعیت</th>
                        <th>اطلاعات</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($posts as $post)
                        <tr>
                            <td>{{ $post->id }}</td>
                            <td>
                                <img
                                    src="{{ $post->thumb_url }}"
                                    alt="{{ $post->image_alt ?: $post->title }}"
                                    class="rounded object-fit-cover"
                                    style="width: 48px; height: 48px;"
                                />
                            </td>
                            <td>
                                <div class="fw-semibold text-wrap" style="max-width: 280px;">{{ $post->title }}</div>
                                <small class="text-muted"><code>{{ $post->slug }}</code></small>
                            </td>
                            <td>
                                @if ($post->blog_category)
                                    <span class="badge bg-label-info">{{ $post->blog_category->title }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $post->status_badge_class }}">{{ $post->persian_status }}</span>
                                @if ($post->is_scheduled)
                                    <span class="badge bg-label-primary ms-1">زمان‌بندی‌شده</span>
                                @endif
                                @if ($post->featured)
                                    <span class="badge bg-label-warning ms-1">پست منتخب</span>
                                @endif
                            </td>
                            <td>
                                <div class="small">
                                    <div>ایجاد: {{ $post->jalaliCreatedAt() }}</div>
                                    <div class="text-muted">انتشار: {{ $post->jalaliPublishedAt() }}</div>
                                    <div class="text-muted">بازدید: {{ number_format($post->views_count ?? 0) }}</div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @can('blog-posts.edit')
                                        <form
                                            method="POST"
                                            action="{{ route('dashboard.blog-posts.toggle-featured', $post) }}"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="btn btn-sm {{ $post->featured ? 'btn-warning' : 'btn-outline-warning' }}"
                                                title="{{ $post->featured ? 'حذف از پست‌های منتخب' : 'انتخاب به عنوان پست منتخب' }}"
                                            >
                                                <i class="bx {{ $post->featured ? 'bxs-star' : 'bx-star' }}"></i>
                                                {{ $post->featured ? 'منتخب' : 'انتخاب' }}
                                            </button>
                                        </form>
                                        <a
                                            href="{{ route('dashboard.blog-posts.edit', $post) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            <i class="bx bx-edit-alt"></i>
                                            ویرایش
                                        </a>
                                    @endcan
                                    @can('blog-posts.delete')
                                        <form
                                            method="POST"
                                            action="{{ route('dashboard.blog-posts.destroy', $post) }}"
                                            onsubmit="return confirm('آیا از حذف این پست مطمئن هستید؟')"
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
                            <td colspan="7" class="text-center py-4 text-muted">
                                هیچ پستی یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($posts->hasPages())
            <div class="card-footer d-flex justify-content-center">
                {{ $posts->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
