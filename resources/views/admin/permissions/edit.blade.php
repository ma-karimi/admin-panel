@extends('layouts.admin')

@section('title', 'ویرایش دسترسی')

@section('content')
    <x-admin.page-header
        title="ویرایش دسترسی"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'دسترسی‌ها', 'url' => route('dashboard.permissions.index')],
            ['label' => $permission->fa_name ?: $permission->name],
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
            <form method="POST" action="{{ route('dashboard.permissions.update', $permission) }}">
                @csrf
                @method('PUT')
                @include('admin.permissions._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        بروزرسانی دسترسی
                    </button>
                    <a href="{{ route('dashboard.permissions.index') }}" class="btn btn-outline-secondary">انصراف</a>
                </div>
            </form>
        </div>
    </div>
@endsection
