@extends('layouts.admin')

@section('title', 'ویرایش پست')

@section('content')
    <x-admin.page-header
        title="ویرایش پست"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'پست‌ها', 'url' => route('dashboard.blog-posts.index')],
            ['label' => $post->title],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.blog-posts.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i>
                بازگشت
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="alert alert-info d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <div>
            <strong>{{ $post->title }}</strong>
            <span class="badge {{ $post->status_badge_class }} ms-2">{{ $post->persian_status }}</span>
            @if ($post->is_scheduled)
                <span class="badge bg-label-primary ms-1">زمان‌بندی‌شده ({{ $post->jalaliPublishedAt() }})</span>
            @endif
        </div>
        <div class="small text-muted">
            بازدید: {{ number_format($post->views_count ?? 0) }}
            @if ($post->blog_category)
                | دسته: {{ $post->blog_category->title }}
            @endif
        </div>
    </div>

    <form method="POST" action="{{ route('dashboard.blog-posts.update', $post) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.blog-posts._form')

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bx bx-save me-1"></i>
                بروزرسانی پست
            </button>
            <a href="{{ route('dashboard.blog-posts.index') }}" class="btn btn-outline-secondary">انصراف</a>
        </div>
    </form>
@endsection
