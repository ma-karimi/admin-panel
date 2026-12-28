@extends('layouts.admin')

@section('title', 'ویرایش دسته‌بندی')

@section('content')
    <x-admin.page-header
        title="ویرایش دسته‌بندی"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'دسته‌بندی پست‌ها', 'url' => route('dashboard.blog-categories.index')],
            ['label' => $category->title],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.blog-categories.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i>
                بازگشت
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.blog-categories.update', $category) }}">
                @csrf
                @method('PUT')
                @include('admin.blog-categories._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        بروزرسانی دسته‌بندی
                    </button>
                    <a href="{{ route('dashboard.blog-categories.index') }}" class="btn btn-outline-secondary">انصراف</a>
                </div>
            </form>
        </div>
    </div>
@endsection
