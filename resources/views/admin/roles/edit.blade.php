@extends('layouts.admin')

@section('title', 'ویرایش نقش')

@section('content')
    <x-admin.page-header
        title="ویرایش نقش"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'نقش‌ها', 'url' => route('dashboard.roles.index')],
            ['label' => $role->fa_name ?: $role->name],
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
            <form method="POST" action="{{ route('dashboard.roles.update', $role) }}">
                @csrf
                @method('PUT')
                @include('admin.roles._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        بروزرسانی نقش
                    </button>
                    <a href="{{ route('dashboard.roles.index') }}" class="btn btn-outline-secondary">انصراف</a>
                </div>
            </form>
        </div>
    </div>
@endsection
