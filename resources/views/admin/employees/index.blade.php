@extends('layouts.admin')

@section('title', 'مدیریت کارت‌های تماس کارمندان')

@section('content')
    <x-admin.page-header
        title="مدیریت کارت‌های تماس کارمندان"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'کارت‌های تماس کارمندان'],
        ]"
    >
        <x-slot:actions>
            @can('employees.create')
                <a href="{{ route('dashboard.employees.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    افزودن کارمند
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.employees.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" for="search">جستجو</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="نام، سمت، شرکت، موبایل یا ایمیل..."
                    />
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="display_mode">حالت نمایش QR</label>
                    <select id="display_mode" name="display_mode" class="form-select">
                        <option value="">همه</option>
                        @foreach (\App\Models\Employee::DISPLAY_MODES as $modeKey => $modeLabel)
                            <option value="{{ $modeKey }}" @selected($displayMode === $modeKey)>{{ $modeLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" for="status">وضعیت</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">همه</option>
                        <option value="1" @selected((string) $status === '1')>فعال</option>
                        <option value="0" @selected((string) $status === '0')>غیرفعال</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-search me-1"></i>
                        فیلتر
                    </button>
                    @if ($search !== '' || ($displayMode !== null && $displayMode !== '') || ($status !== null && $status !== ''))
                        <a href="{{ route('dashboard.employees.index') }}" class="btn btn-outline-secondary">
                            پاک کردن
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>کارمند</th>
                        <th>سمت / شرکت</th>
                        <th>موبایل</th>
                        <th>حالت نمایش QR</th>
                        <th>وضعیت</th>
                        <th class="text-end">عملیات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($employee->avatar_url)
                                        <img src="{{ $employee->avatar_url }}" alt="{{ $employee->full_name }}" class="rounded-circle" width="38" height="38" style="object-fit: cover;">
                                    @else
                                        <span class="avatar-initial rounded-circle bg-label-primary d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                            {{ mb_substr($employee->full_name, 0, 1) }}
                                        </span>
                                    @endif
                                    <div>
                                        <a href="{{ route('dashboard.employees.show', $employee) }}" class="fw-semibold text-body">
                                            {{ $employee->full_name }}
                                        </a>
                                        <div class="small text-muted">{{ $employee->email ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $employee->job_title ?? '—' }}</div>
                                <small class="text-muted">{{ $employee->company_name ?? '—' }}</small>
                            </td>
                            <td dir="ltr" class="text-end">{{ $employee->mobile ?? '—' }}</td>
                            <td>
                                @can('employees.edit')
                                    <form method="POST" action="{{ route('dashboard.employees.display-mode', $employee) }}" class="d-inline-block">
                                        @csrf
                                        @method('PATCH')
                                        <select name="display_mode" class="form-select form-select-sm" onchange="this.form.submit()">
                                            @foreach (\App\Models\Employee::DISPLAY_MODES as $modeKey => $modeLabel)
                                                <option value="{{ $modeKey }}" @selected($employee->display_mode === $modeKey)>
                                                    {{ $modeLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                @else
                                    <span class="badge bg-label-info">
                                        {{ \App\Models\Employee::DISPLAY_MODES[$employee->display_mode] ?? $employee->display_mode }}
                                    </span>
                                @endcan
                            </td>
                            <td>
                                @if ($employee->is_active)
                                    <span class="badge bg-label-success">فعال</span>
                                @else
                                    <span class="badge bg-label-secondary">غیرفعال</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('dashboard.employees.show', $employee) }}" class="btn btn-sm btn-icon btn-outline-primary" title="مشاهده و QR Code">
                                        <i class="bx bx-qr"></i>
                                    </a>
                                    @can('employees.edit')
                                        <a href="{{ route('dashboard.employees.edit', $employee) }}" class="btn btn-sm btn-icon btn-outline-warning" title="ویرایش">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>
                                    @endcan
                                    @can('employees.delete')
                                        <form method="POST" action="{{ route('dashboard.employees.destroy', $employee) }}" onsubmit="return confirm('آیا از حذف این کارمند اطمینان دارید؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" title="حذف">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                هیچ کارمندی ثبت نشده است.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($employees->hasPages())
            <div class="card-footer">
                {{ $employees->links() }}
            </div>
        @endif
    </div>
@endsection
