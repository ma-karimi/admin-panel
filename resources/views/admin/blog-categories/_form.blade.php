@php
    $isEdit = isset($category);
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="title">نام دسته‌بندی <span class="text-danger">*</span></label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $isEdit ? $category->title : '') }}"
            class="form-control @error('title') is-invalid @enderror"
            required
        />
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="slug">نامک (Slug) <span class="text-danger">*</span></label>
        <input
            type="text"
            id="slug"
            name="slug"
            value="{{ old('slug', $isEdit ? $category->slug : '') }}"
            class="form-control @error('slug') is-invalid @enderror"
            required
        />
        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="parent_id">دسته‌بندی والد</label>
        <select id="parent_id" name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
            <option value="">بدون والد (دسته اصلی)</option>
            @foreach ($categories as $id => $title)
                <option value="{{ $id }}" @selected((string) old('parent_id', $isEdit ? $category->parent_id : '') === (string) $id)>
                    {{ $title }}
                </option>
            @endforeach
        </select>
        @error('parent_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="state">وضعیت</label>
        <select id="state" name="state" class="form-select @error('state') is-invalid @enderror">
            <option value="1" @selected((string) old('state', $isEdit ? $category->state : 1) === '1')>فعال</option>
            <option value="0" @selected((string) old('state', $isEdit ? $category->state : 1) === '0')>غیرفعال</option>
        </select>
        @error('state')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label class="form-label" for="excerpt">توضیحات کوتاه</label>
        <textarea
            id="excerpt"
            name="excerpt"
            rows="3"
            class="form-control @error('excerpt') is-invalid @enderror"
        >{{ old('excerpt', $isEdit ? $category->excerpt : '') }}</textarea>
        @error('excerpt')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <div class="form-check">
            <input type="hidden" name="noindex" value="0" />
            <input
                class="form-check-input"
                type="checkbox"
                id="noindex"
                name="noindex"
                value="1"
                @checked((bool) old('noindex', $isEdit ? $category->noindex : false))
            />
            <label class="form-check-label" for="noindex">
                ایندکس گذاری نشود (noindex)
            </label>
        </div>
    </div>
</div>
