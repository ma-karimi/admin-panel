@extends('layouts.admin')

@section('title', 'مشاهده کاربر')

@section('content')
    <x-admin.page-header
        title="مشاهده کاربر"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'کاربران', 'url' => route('dashboard.users.index')],
            ['label' => $user->name],
        ]"
    >
        <x-slot:actions>
            @can('impersonate')
                @if ($user->id !== auth()->id() && $user->status && ! session()->has('impersonator_id'))
                    <form
                        method="POST"
                        action="{{ route('dashboard.users.impersonate', $user) }}"
                        class="d-inline m-0"
                    >
                        @csrf
                        <button type="submit" class="btn btn-warning">
                            <i class="bx bx-log-in me-1"></i>
                            ورود از طرف کاربر
                        </button>
                    </form>
                @endif
            @endcan
            @if ($user->id === auth()->id() || auth()->user()?->can('users.edit'))
                <a href="{{ route('dashboard.users.edit', $user) }}" class="btn btn-primary">
                    <i class="bx bx-edit-alt me-1"></i>
                    ویرایش
                </a>
            @endif
            <a href="{{ route('dashboard.users.index') }}" class="btn btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i>
                بازگشت
            </a>
        </x-slot:actions>
    </x-admin.page-header>

    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                <div class="avatar avatar-lg">
                    @if ($user->avatar)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle object-fit-cover" />
                    @else
                        <span class="avatar-initial rounded-circle bg-label-primary fs-4">
                            {{ mb_substr($user->name, 0, 1) }}
                        </span>
                    @endif
                </div>
                <div>
                    <h5 class="mb-1">{{ $user->name }}</h5>
                    <p class="text-muted mb-0">{{ $user->title ?: 'بدون عنوان' }}</p>
                </div>
                <div class="ms-auto">
                    @if ($user->status)
                        <span class="badge bg-label-success">فعال</span>
                    @else
                        <span class="badge bg-label-secondary">غیرفعال</span>
                    @endif
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">ایمیل</div>
                    <div class="fw-semibold" dir="ltr">{{ $user->email }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">شماره موبایل</div>
                    <div class="fw-semibold" dir="ltr">{{ $user->cellphone ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">آدرس تصویر پروفایل</div>
                    <div class="fw-semibold text-break" dir="ltr">{{ $user->avatar ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">تاریخ ایجاد</div>
                    <div class="fw-semibold" dir="ltr">{{ $user->created_at?->format('Y-m-d H:i') ?? '—' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small mb-1">نقش‌ها</div>
                    <div class="d-flex flex-wrap gap-1">
                        @forelse ($user->roles as $role)
                            <span class="badge bg-label-primary">{{ $role->fa_name ?: $role->name }}</span>
                        @empty
                            <span class="text-muted">—</span>
                        @endforelse
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small mb-1">دسترسی‌های مستقیم</div>
                    <div class="d-flex flex-wrap gap-1">
                        @forelse ($user->permissions as $permission)
                            <span class="badge bg-label-info">{{ $permission->fa_name ?: $permission->name }}</span>
                        @empty
                            <span class="text-muted">—</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
