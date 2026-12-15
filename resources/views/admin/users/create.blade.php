@extends('layouts.admin')

@section('title', 'ایجاد کاربر جدید')

@section('content')
    <x-admin.page-header
        title="ایجاد کاربر جدید"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'کاربران', 'url' => route('dashboard.users.index')],
            ['label' => 'ایجاد کاربر'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i>
                بازگشت
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.users.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.users._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        ذخیره کاربر
                    </button>
                    <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">انصراف</a>
                </div>
            </form>
        </div>
    </div>
@endsection
