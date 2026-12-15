@extends('layouts.admin')

@section('title', 'مدیریت نقش‌ها')

@section('content')
    <x-admin.page-header
        title="مدیریت نقش‌ها"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'نقش‌ها'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.roles.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i>
                افزودن نقش
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.roles.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="search">جستجو</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="نام انگلیسی یا فارسی نقش..."
                    />
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-search me-1"></i>
                        اعمال فیلتر
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('dashboard.roles.index') }}" class="btn btn-outline-secondary">
                            پاک کردن
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>نام (انگلیسی)</th>
                        <th>نام فارسی</th>
                        <th>دسترسی‌ها</th>
                        <th>تعداد کاربران</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($roles as $role)
                        <tr>
                            <td>{{ $roles->firstItem() + $loop->index }}</td>
                            <td><code>{{ $role->name }}</code></td>
                            <td>{{ $role->fa_name ?: '—' }}</td>
                            <td>
                                @if ($role->name === 'super-admin')
                                    <span class="badge bg-label-danger">دسترسی کامل به همه بخش‌ها</span>
                                @elseif ($role->permissions->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($role->permissions->take(4) as $permission)
                                            <span class="badge bg-label-info">{{ $permission->fa_name ?: $permission->name }}</span>
                                        @endforeach
                                        @if ($role->permissions->count() > 4)
                                            <span class="badge bg-label-secondary">+{{ $role->permissions->count() - 4 }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">بدون دسترسی</span>
                                @endif
                            </td>
                            <td>{{ $role->users_count }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a
                                        href="{{ route('dashboard.roles.edit', $role) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bx bx-edit-alt"></i>
                                        ویرایش
                                    </a>
                                    @if ($role->name !== 'super-admin')
                                        <form
                                            method="POST"
                                            action="{{ route('dashboard.roles.destroy', $role) }}"
                                            onsubmit="return confirm('آیا از حذف این نقش مطمئن هستید؟')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bx bx-trash"></i>
                                                حذف
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                نقشی یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($roles->hasPages())
            <div class="card-footer d-flex justify-content-center">
                {{ $roles->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
