@extends('layouts.admin')

@section('title', 'جزئیات کارت تماس کارمند')

@section('content')
    <x-admin.page-header
        title="کارت تماس: {{ $employee->full_name }}"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'کارت‌های تماس کارمندان', 'url' => route('dashboard.employees.index')],
            ['label' => $employee->full_name],
        ]"
    >
        <x-slot:actions>
            @can('employees.edit')
                <a href="{{ route('dashboard.employees.edit', $employee) }}" class="btn btn-warning">
                    <i class="bx bx-edit-alt me-1"></i>
                    ویرایش
                </a>
            @endcan
            <a href="{{ route('contact-cards.show', $employee->token) }}" target="_blank" class="btn btn-outline-primary">
                <i class="bx bx-link-external me-1"></i>
                باز کردن لینک عمومی
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card text-center">
                <div class="card-header">
                    <h5 class="mb-0">QR Code اختصاصی و ثابت</h5>
                </div>
                <div class="card-body">
                    <div class="p-3 bg-white border rounded d-inline-block mb-3" style="max-width: 240px;">
                        {!! $qrSvg !!}
                    </div>

                    <div class="mb-3">
                        <label class="form-label small text-muted">لینک ثابت کارت تماس</label>
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" dir="ltr" value="{{ $employee->contact_card_url }}" readonly id="contact-card-url">
                            <button class="btn btn-outline-secondary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('contact-card-url').value)">
                                کپی
                            </button>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                        <a href="{{ route('dashboard.employees.qr-code', ['employee' => $employee, 'format' => 'svg', 'download' => 1]) }}" class="btn btn-primary btn-sm">
                            <i class="bx bx-download me-1"></i>
                            دانلود SVG
                        </a>
                        <a href="{{ route('dashboard.employees.qr-code', ['employee' => $employee, 'format' => 'png', 'download' => 1]) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bx bx-download me-1"></i>
                            دانلود PNG
                        </a>
                        <a href="{{ route('contact-cards.vcard', $employee->token) }}" class="btn btn-outline-success btn-sm">
                            <i class="bx bx-id-card me-1"></i>
                            تست دانلود VCF
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">اطلاعات کارت تماس</h5>
                    <span class="badge {{ $employee->is_active ? 'bg-label-success' : 'bg-label-secondary' }}">
                        {{ $employee->is_active ? 'فعال' : 'غیرفعال' }}
                    </span>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4">نام و نام خانوادگی</dt>
                        <dd class="col-sm-8">{{ $employee->full_name }}</dd>

                        <dt class="col-sm-4">عنوان شغلی</dt>
                        <dd class="col-sm-8">{{ $employee->job_title ?? '—' }}</dd>

                        <dt class="col-sm-4">شرکت</dt>
                        <dd class="col-sm-8">{{ $employee->company_name ?? '—' }}</dd>

                        <dt class="col-sm-4">حالت نمایش QR</dt>
                        <dd class="col-sm-8">{{ \App\Models\Employee::DISPLAY_MODES[$employee->display_mode] ?? $employee->display_mode }}</dd>

                        <dt class="col-sm-4">موبایل</dt>
                        <dd class="col-sm-8" dir="ltr">{{ $employee->mobile ?? '—' }}</dd>

                        <dt class="col-sm-4">تلفن ثابت</dt>
                        <dd class="col-sm-8" dir="ltr">{{ $employee->phone ?? '—' }}</dd>

                        <dt class="col-sm-4">ایمیل</dt>
                        <dd class="col-sm-8" dir="ltr">{{ $employee->email ?? '—' }}</dd>

                        <dt class="col-sm-4">وب‌سایت</dt>
                        <dd class="col-sm-8" dir="ltr">{{ $employee->website ?? '—' }}</dd>

                        <dt class="col-sm-4">آدرس شرکت</dt>
                        <dd class="col-sm-8">{{ $employee->company_address ?? '—' }}</dd>

                        <dt class="col-sm-4">توضیحات</dt>
                        <dd class="col-sm-8">{{ $employee->notes ?? '—' }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
@endsection
