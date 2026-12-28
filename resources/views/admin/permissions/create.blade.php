@extends('layouts.admin')

@section('title', 'ایجاد دسترسی جدید')

@section('content')
    <x-admin.page-header
        title="ایجاد دسترسی جدید"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'دسترسی‌ها', 'url' => route('dashboard.permissions.index')],
            ['label' => 'ایجاد دسترسی'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.permissions.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i>
                بازگشت
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.permissions.store') }}">
                @csrf
                @include('admin.permissions._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        ذخیره دسترسی
                    </button>
                    <a href="{{ route('dashboard.permissions.index') }}" class="btn btn-outline-secondary">انصراف</a>
                </div>
            </form>
        </div>
    </div>
@endsection
