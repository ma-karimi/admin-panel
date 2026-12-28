@extends('layouts.admin')

@section('title', 'ویرایش کاربر')

@section('content')
    <x-admin.page-header
        title="ویرایش کاربر"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'کاربران', 'url' => route('dashboard.users.index')],
            ['label' => $user->name],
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
            <form method="POST" action="{{ route('dashboard.users.update', $user) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.users._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        بروزرسانی کاربر
                    </button>
                    <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">انصراف</a>
                </div>
            </form>
        </div>
    </div>
@endsection
