@php
    $isEdit = isset($permission);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="name">نام دسترسی (انگلیسی) <span class="text-danger">*</span></label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $isEdit ? $permission->name : '') }}"
            class="form-control @error('name') is-invalid @enderror"
            dir="ltr"
            placeholder="permission"
            required
        />
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="fa_name">نام فارسی دسترسی</label>
        <input
            type="text"
            id="fa_name"
            name="fa_name"
            value="{{ old('fa_name', $isEdit ? $permission->fa_name : '') }}"
            class="form-control @error('fa_name') is-invalid @enderror"
            placeholder="مثلاً: تخصیص دسترسی"
        />
        @error('fa_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
