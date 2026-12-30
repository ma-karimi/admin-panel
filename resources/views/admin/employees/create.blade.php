@extends('layouts.admin')

@section('title', 'افزودن کارت تماس کارمند')

@section('content')
    <x-admin.page-header
        title="افزودن کارت تماس کارمند"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'کارت‌های تماس کارمندان', 'url' => route('dashboard.employees.index')],
            ['label' => 'افزودن'],
        ]"
    />

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('dashboard.employees.store') }}" enctype="multipart/form-data">
                @csrf

                @include('admin.employees._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-save me-1"></i>
                        ذخیره و تولید QR Code
                    </button>
                    <a href="{{ route('dashboard.employees.index') }}" class="btn btn-outline-secondary">
                        انصراف
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
