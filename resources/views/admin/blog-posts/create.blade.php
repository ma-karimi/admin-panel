@extends('layouts.admin')

@section('title', 'ایجاد پست جدید')

@section('content')
    <x-admin.page-header
        title="ایجاد پست جدید"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'پست‌ها', 'url' => route('dashboard.blog-posts.index')],
            ['label' => 'ایجاد پست جدید'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.blog-posts.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i>
                بازگشت
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <form method="POST" action="{{ route('dashboard.blog-posts.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.blog-posts._form')

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="bx bx-save me-1"></i>
                ذخیره پست
            </button>
            <a href="{{ route('dashboard.blog-posts.index') }}" class="btn btn-outline-secondary">انصراف</a>
        </div>
    </form>
@endsection
