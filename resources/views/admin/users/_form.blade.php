@php
    $isEdit = isset($user);
    $selectedRoleIds = collect(old('roles', $isEdit ? $user->roles->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    $selectedPermissionIds = collect(old('permissions', $isEdit ? $user->permissions->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="name">نام و نام خانوادگی <span class="text-danger">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $isEdit ? $user->name : '') }}"
            class="form-control @error('name') is-invalid @enderror"
            required
        />
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="email">ایمیل <span class="text-danger">*</span></label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email', $isEdit ? $user->email : '') }}"
            class="form-control @error('email') is-invalid @enderror"
            dir="ltr"
            required
        />
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="cellphone">شماره موبایل</label>
        <input
            type="text"
            id="cellphone"
            name="cellphone"
            value="{{ old('cellphone', $isEdit ? $user->cellphone : '') }}"
            class="form-control @error('cellphone') is-invalid @enderror"
            dir="ltr"
            placeholder="09123456789"
        />
        @error('cellphone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="title">عنوان / توضیحات کاربر</label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $isEdit ? $user->title : '') }}"
            class="form-control @error('title') is-invalid @enderror"
            placeholder="مثلاً: مدیر محتوا، توسعه‌دهنده..."
        />
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="avatar">تصویر پروفایل (jpeg, png, jpg, webp)</label>
        <div class="d-flex flex-wrap align-items-center gap-3">
            <div class="{{ $isEdit && $user->avatar ? '' : 'd-none' }}" id="avatar-preview-wrapper">
                <img
                    id="avatar-preview"
                    src="{{ $isEdit && $user->avatar ? $user->avatar_url : '' }}"
                    alt="{{ $isEdit ? $user->name : '' }}"
                    class="rounded-circle object-fit-cover border"
                    width="64"
                    height="64"
                />
            </div>

            <div class="flex-grow-1">
                <input
                    type="file"
                    id="avatar"
                    name="avatar"
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                    class="form-control @error('avatar') is-invalid @enderror"
                />
                @error('avatar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                @if ($isEdit && $user->avatar)
                    <div class="form-check mt-2">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="remove_avatar"
                            name="remove_avatar"
                            value="1"
                        />
                        <label class="form-check-label text-danger small" for="remove_avatar">
                            حذف تصویر فعلی
                        </label>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label" for="password">
            رمز عبور
            @if (! $isEdit)
                <span class="text-danger">*</span>
            @else
                <span class="text-muted small">(در صورت عدم تغییر خالی بگذارید)</span>
            @endif
        </label>
        <input
            type="password"
            id="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            @if (! $isEdit) required @endif
        />
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="password_confirmation">
            تکرار رمز عبور
            @if (! $isEdit)
                <span class="text-danger">*</span>
            @endif
        </label>
        <input
            type="password"
            id="password_confirmation"
            name="password_confirmation"
            class="form-control"
            @if (! $isEdit) required @endif
        />
    </div>

    @if ($canAssignRoles ?? true)
        <div class="col-12">
            <label class="form-label">نقش‌ها (Roles)</label>
            @if ($roles->isEmpty())
                <div class="alert alert-info mb-0">
                    هنوز هیچ نقشی ایجاد نشده است.
                </div>
            @else
                <div class="row g-2 border rounded p-3">
                    @foreach ($roles as $role)
                        <div class="col-md-4 col-sm-6">
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="role_{{ $role->id }}"
                                    name="roles[]"
                                    value="{{ $role->id }}"
                                    @checked(in_array($role->id, $selectedRoleIds, true))
                                />
                                <label class="form-check-label" for="role_{{ $role->id }}">
                                    {{ $role->fa_name ?: $role->name }}
                                    @if ($role->fa_name)
                                        <small class="text-muted">(<code>{{ $role->name }}</code>)</small>
                                    @endif
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            @error('roles')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    @endif

    @if ($canAssignDirectPermissions)
        <div class="col-12">
            <label class="form-label">دسترسی‌های مستقیم (Direct Permissions)</label>
            @if ($permissions->isEmpty())
                <div class="alert alert-info mb-0">
                    هنوز هیچ دسترسی‌ای ایجاد نشده است.
                </div>
            @else
                <div class="row g-2 border rounded p-3">
                    @foreach ($permissions as $permission)
                        <div class="col-md-4 col-sm-6">
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="permission_{{ $permission->id }}"
                                    name="permissions[]"
                                    value="{{ $permission->id }}"
                                    @checked(in_array($permission->id, $selectedPermissionIds, true))
                                />
                                <label class="form-check-label" for="permission_{{ $permission->id }}">
                                    {{ $permission->fa_name ?: $permission->name }}
                                    @if ($permission->fa_name)
                                        <small class="text-muted">(<code>{{ $permission->name }}</code>)</small>
                                    @endif
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            @error('permissions')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    @endif

    <div class="col-12">
        <div class="form-check form-switch">
            <input type="hidden" name="status" value="0" />
            <input
                class="form-check-input"
                type="checkbox"
                id="status"
                name="status"
                value="1"
                @checked((bool) old('status', $isEdit ? $user->status : true))
            />
            <label class="form-check-label" for="status">
                کاربر فعال باشد
            </label>
        </div>
        @error('status')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        document.getElementById('avatar')?.addEventListener('change', function (event) {
            const file = event.target.files?.[0];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                const wrapper = document.getElementById('avatar-preview-wrapper');
                const img = document.getElementById('avatar-preview');
                if (wrapper && img && e.target?.result) {
                    img.src = e.target.result;
                    wrapper.classList.remove('d-none');
                }
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush
