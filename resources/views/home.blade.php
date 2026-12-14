@extends('layouts.admin')

@section('title', 'داشبورد')

@section('content')
    <x-admin.page-header
        title="داشبورد"
        :breadcrumbs="[
            ['label' => 'خانه', 'url' => route('home')],
            ['label' => 'داشبورد'],
        ]"
    />

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="card-title mb-0">خوش آمدید</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">
                        شما با موفقیت وارد پنل مدیریت {{ config('app.name', 'جالیزان هاب') }} شده‌اید.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
