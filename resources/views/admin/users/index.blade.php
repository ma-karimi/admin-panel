@extends('layouts.admin')

@section('title', 'مدیریت کاربران')

@section('content')
    <x-admin.page-header
        title="مدیریت کاربران"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'کاربران'],
        ]"
    >
        <x-slot:actions>
            @can('user.create')
                <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>
                    افزودن کاربر
                </a>
            @endcan
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dashboard.users.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="search">جستجو</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        class="form-control"
                        placeholder="نام، ایمیل، موبایل یا عنوان..."
                    />
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="status">وضعیت</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">همه</option>
                        <option value="1" @selected((string) $status === '1')>فعال</option>
                        <option value="0" @selected((string) $status === '0')>غیرفعال</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bx bx-search me-1"></i>
                        اعمال فیلتر
                    </button>
                    @if ($search !== '' || ($status !== null && $status !== ''))
                        <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">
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
                        <th>کاربر</th>
                        <th>ایمیل</th>
                        <th>شماره موبایل</th>
                        <th>نقش‌ها</th>
                        <th>عنوان / توضیح</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar avatar-sm">
                                        @if ($user->avatar)
                                            <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover" />
                                        @else
                                            <span class="avatar-initial rounded-circle bg-label-primary">
                                                {{ mb_substr($user->name, 0, 1) }}
                                            </span>
                                        @endif
                                    </div>
                                    <a href="{{ route('dashboard.users.show', $user) }}" class="fw-semibold text-body">
                                        {{ $user->name }}
                                    </a>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td dir="ltr" class="text-start">{{ $user->cellphone ?? '—' }}</td>
                            <td>
                                @forelse ($user->roles as $role)
                                    <span class="badge bg-label-primary">{{ $role->fa_name ?: $role->name }}</span>
                                @empty
                                    <span class="text-muted">—</span>
                                @endforelse
                            </td>
                            <td>{{ $user->title ? \Illuminate\Support\Str::limit($user->title, 40) : '—' }}</td>
                            <td>
                                @if ($user->status)
                                    <span class="badge bg-label-success">فعال</span>
                                @else
                                    <span class="badge bg-label-secondary">غیرفعال</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a
                                        href="{{ route('dashboard.users.show', $user) }}"
                                        class="btn btn-sm btn-outline-info"
                                    >
                                        <i class="bx bx-show"></i>
                                        مشاهده
                                    </a>
                                    @can('impersonate')
                                        @if ($user->id !== auth()->id() && $user->status && ! session()->has('impersonator_id'))
                                            <form
                                                method="POST"
                                                action="{{ route('dashboard.users.impersonate', $user) }}"
                                                class="d-inline m-0"
                                            >
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-outline-warning"
                                                    title="ورود از طرف این کاربر"
                                                >
                                                    <i class="bx bx-log-in"></i>
                                                    ورود
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                    @if ($user->id === auth()->id() || auth()->user()?->can('users.edit'))
                                        <a
                                            href="{{ route('dashboard.users.edit', $user) }}"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            <i class="bx bx-edit-alt"></i>
                                            ویرایش
                                        </a>
                                    @endif
                                    @if ($user->id !== auth()->id() && auth()->user()?->can('users.delete'))
                                        <form
                                            method="POST"
                                            action="{{ route('dashboard.users.destroy', $user) }}"
                                            onsubmit="return confirm('آیا از حذف این کاربر مطمئن هستید؟')"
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
                            <td colspan="8" class="text-center py-4 text-muted">
                                کاربری یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="card-footer d-flex justify-content-center">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
