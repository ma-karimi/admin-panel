@php
    $isEdit = isset($role);
    $selectedPermissionIds = collect(old('permissions', $isEdit ? $role->permissions->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="name">نام نقش (انگلیسی) <span class="text-danger">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $isEdit ? $role->name : '') }}"
            class="form-control @error('name') is-invalid @enderror"
            dir="ltr"
            placeholder="editor"
            @readonly($isEdit && $role->name === 'super-admin')
            required
        />
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="fa_name">نام فارسی نقش</label>
        <input
            type="text"
            id="fa_name"
            name="fa_name"
            value="{{ old('fa_name', $isEdit ? $role->fa_name : '') }}"
            class="form-control @error('fa_name') is-invalid @enderror"
            placeholder="مثلاً: ویرایشگر"
        />
        @error('fa_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label">دسترسی‌های نقش (Permissions)</label>
        @if ($permissions->isEmpty())
            <div class="alert alert-info mb-0">
                هنوز هیچ دسترسی (Permission) ایجاد نشده است.
            </div>
        @else
            <div class="row g-2 border rounded p-3">
                @foreach ($permissions as $permission)
                    <div class="col-md-4 col-sm-6">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="perm_{{ $permission->id }}"
                                name="permissions[]"
                                value="{{ $permission->id }}"
                                @checked(in_array($permission->id, $selectedPermissionIds, true))
                            />
                            <label class="form-check-label" for="perm_{{ $permission->id }}">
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
</div>
