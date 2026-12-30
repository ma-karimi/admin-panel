@extends('layouts.admin')

@section('title', 'ویرایش کارت تماس کارمند')

@section('content')
    <x-admin.page-header
        title="ویرایش کارت تماس: {{ $employee->full_name }}"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'کارت‌های تماس کارمندان', 'url' => route('dashboard.employees.index')],
            ['label' => 'ویرایش'],
        ]"
    />

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.employees.update', $employee) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.employees._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        بروزرسانی اطلاعات
                    </button>
                    <a href="{{ route('dashboard.employees.show', $employee) }}" class="btn btn-outline-secondary">
                        بازگشت
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
