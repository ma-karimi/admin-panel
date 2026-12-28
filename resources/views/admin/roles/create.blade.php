@extends('layouts.admin')

@section('title', 'ایجاد نقش جدید')

@section('content')
    <x-admin.page-header
        title="ایجاد نقش جدید"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'نقش‌ها', 'url' => route('dashboard.roles.index')],
            ['label' => 'ایجاد نقش'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.roles.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i>
                بازگشت
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.roles.store') }}">
                @csrf
                @include('admin.roles._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        ذخیره نقش
                    </button>
                    <a href="{{ route('dashboard.roles.index') }}" class="btn btn-outline-secondary">انصراف</a>
                </div>
            </form>
        </div>
    </div>
@endsection
