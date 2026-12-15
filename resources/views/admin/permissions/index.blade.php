@extends('layouts.admin')

@section('title', 'مدیریت دسترسی‌ها')

@section('content')
    <x-admin.page-header
        title="مدیریت دسترسی‌ها (Permissions)"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'دسترسی‌ها'],
        ]"
    >
        <x-slot:actions>
            <a href="{{ route('dashboard.permissions.create') }}" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i>
                افزودن دسترسی
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.permissions.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="search">جستجو</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="نام انگلیسی یا فارسی دسترسی..."
                    />
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-search me-1"></i>
                        اعمال فیلتر
                    </button>
                    @if ($search !== '')
                        <a href="{{ route('dashboard.permissions.index') }}" class="btn btn-outline-secondary">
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
                        <th>تعداد نقش‌ها</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($permissions as $permission)
                        <tr>
                            <td>{{ $permissions->firstItem() + $loop->index }}</td>
                            <td><code>{{ $permission->name }}</code></td>
                            <td>{{ $permission->fa_name ?: '—' }}</td>
                            <td>{{ $permission->roles_count }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a
                                        href="{{ route('dashboard.permissions.edit', $permission) }}"
                                        class="btn btn-sm btn-outline-primary"
                                    >
                                        <i class="bx bx-edit-alt"></i>
                                        ویرایش
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('dashboard.permissions.destroy', $permission) }}"
                                        onsubmit="return confirm('آیا از حذف این دسترسی مطمئن هستید؟')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bx bx-trash"></i>
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                دسترسی‌ای یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($permissions->hasPages())
            <div class="card-footer d-flex justify-content-center">
                {{ $permissions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
