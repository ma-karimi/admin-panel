@extends('layouts.admin')

@section('title', 'ایجاد دسته‌بندی جدید')

@section('content')
    <x-admin.page-header
        title="ایجاد دسته‌بندی جدید"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'دسته‌بندی پست‌ها', 'url' => route('dashboard.blog-categories.index')],
            ['label' => 'ایجاد دسته‌بندی'],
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
            <form method="POST" action="{{ route('dashboard.blog-categories.store') }}">
                @csrf
                @include('admin.blog-categories._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        ذخیره دسته‌بندی
                    </button>
                    <a href="{{ route('dashboard.blog-categories.index') }}" class="btn btn-outline-secondary">انصراف</a>
                </div>
            </form>
        </div>
    </div>
@endsection
