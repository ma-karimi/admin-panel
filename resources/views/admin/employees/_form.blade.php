@php
    $socialLinks = old('social_links', $employee->social_links ?? []);
    if (! is_array($socialLinks)) {
        $socialLinks = [];
    }
    if ($socialLinks === []) {
        $socialLinks = [['platform' => 'linkedin', 'label' => '', 'url' => '']];
    }
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="full_name">نام و نام خانوادگی <span class="text-danger">*</span></label>
        <input type="text" id="full_name" name="full_name" value="{{ old('full_name', $employee->full_name) }}" class="form-control @error('full_name') is-invalid @enderror" required>
        @error('full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="job_title">عنوان شغلی و سمت سازمانی</label>
        <input type="text" id="job_title" name="job_title" value="{{ old('job_title', $employee->job_title) }}" class="form-control @error('job_title') is-invalid @enderror">
        @error('job_title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="company_name">نام شرکت</label>
        <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $employee->company_name) }}" class="form-control @error('company_name') is-invalid @enderror">
        @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="display_mode">حالت ارائه کارت تماس (Contact Card Display Mode) <span class="text-danger">*</span></label>
        <select id="display_mode" name="display_mode" class="form-select @error('display_mode') is-invalid @enderror" required>
            @foreach (\App\Models\Employee::DISPLAY_MODES as $modeKey => $modeLabel)
                <option value="{{ $modeKey }}" @selected(old('display_mode', $employee->display_mode) === $modeKey)>{{ $modeLabel }}</option>
            @endforeach
        </select>
        @error('display_mode') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="mobile">شماره موبایل</label>
        <input type="text" id="mobile" name="mobile" value="{{ old('mobile', $employee->mobile) }}" class="form-control @error('mobile') is-invalid @enderror" dir="ltr">
        @error('mobile') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="phone">شماره تلفن ثابت</label>
        <input type="text" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" class="form-control @error('phone') is-invalid @enderror" dir="ltr">
        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label" for="email">ایمیل سازمانی</label>
        <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}" class="form-control @error('email') is-invalid @enderror" dir="ltr">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="website">وب‌سایت شرکت</label>
        <input type="url" id="website" name="website" value="{{ old('website', $employee->website) }}" class="form-control @error('website') is-invalid @enderror" placeholder="https://example.com" dir="ltr">
        @error('website') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input type="hidden" name="is_active" value="0">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $employee->is_active ?? true))>
            <label class="form-check-label" for="is_active">کارت تماس فعال باشد</label>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label" for="company_address">آدرس شرکت</label>
        <textarea id="company_address" name="company_address" rows="2" class="form-control @error('company_address') is-invalid @enderror">{{ old('company_address', $employee->company_address) }}</textarea>
        @error('company_address') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label" for="avatar">تصویر پروفایل کارمند</label>
        <input type="file" id="avatar" name="avatar" class="form-control @error('avatar') is-invalid @enderror" accept="image/*">
        @error('avatar') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($employee->avatar_url)
            <div class="mt-2 d-flex align-items-center gap-3">
                <img src="{{ $employee->avatar_url }}" alt="Avatar" class="rounded" width="56" height="56" style="object-fit: cover;">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remove_avatar" name="remove_avatar" value="1">
                    <label class="form-check-label text-danger" for="remove_avatar">حذف تصویر فعلی</label>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label class="form-label" for="company_logo">لوگوی شرکت</label>
        <input type="file" id="company_logo" name="company_logo" class="form-control @error('company_logo') is-invalid @enderror" accept="image/*">
        @error('company_logo') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($employee->company_logo_url)
            <div class="mt-2 d-flex align-items-center gap-3">
                <img src="{{ $employee->company_logo_url }}" alt="Company Logo" class="rounded" width="56" height="56" style="object-fit: cover;">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="remove_company_logo" name="remove_company_logo" value="1">
                    <label class="form-check-label text-danger" for="remove_company_logo">حذف لوگوی فعلی</label>
                </div>
            </div>
        @endif
    </div>

    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label mb-0">لینک شبکه‌های اجتماعی</label>
            <button type="button" class="btn btn-sm btn-outline-primary" id="add-social-link">
                <i class="bx bx-plus"></i>
                افزودن لینک
            </button>
        </div>
        <div id="social-links-container" class="d-flex flex-column gap-2">
            @foreach ($socialLinks as $index => $link)
                <div class="row g-2 social-link-row">
                    <div class="col-md-3">
                        <input type="text" name="social_links[{{ $index }}][platform]" value="{{ $link['platform'] ?? '' }}" class="form-control" placeholder="پلتفرم (مثلاً linkedin)">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="social_links[{{ $index }}][label]" value="{{ $link['label'] ?? '' }}" class="form-control" placeholder="عنوان نمایشی (مثلاً لینکدین)">
                    </div>
                    <div class="col-md-5">
                        <input type="url" name="social_links[{{ $index }}][url]" value="{{ $link['url'] ?? '' }}" class="form-control" placeholder="https://..." dir="ltr">
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="button" class="btn btn-outline-danger remove-social-link" title="حذف">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-12">
        <label class="form-label" for="notes">توضیحات تکمیلی</label>
        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $employee->notes) }}</textarea>
        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('social-links-container');
        const addBtn = document.getElementById('add-social-link');
        let index = container ? container.querySelectorAll('.social-link-row').length : 0;

        if (addBtn && container) {
            addBtn.addEventListener('click', function () {
                const row = document.createElement('div');
                row.className = 'row g-2 social-link-row';
                row.innerHTML = `
                    <div class="col-md-3">
                        <input type="text" name="social_links[${index}][platform]" class="form-control" placeholder="پلتفرم (مثلاً telegram)">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="social_links[${index}][label]" class="form-control" placeholder="عنوان نمایشی (مثلاً تلگرام)">
                    </div>
                    <div class="col-md-5">
                        <input type="url" name="social_links[${index}][url]" class="form-control" placeholder="https://..." dir="ltr">
                    </div>
                    <div class="col-md-1 d-grid">
                        <button type="button" class="btn btn-outline-danger remove-social-link" title="حذف">
                            <i class="bx bx-x"></i>
                        </button>
                    </div>
                `;
                container.appendChild(row);
                index++;
            });

            container.addEventListener('click', function (event) {
                const btn = event.target.closest('.remove-social-link');
                if (!btn) return;
                const row = btn.closest('.social-link-row');
                if (row && container.querySelectorAll('.social-link-row').length > 1) {
                    row.remove();
                } else if (row) {
                    row.querySelectorAll('input').forEach(input => input.value = '');
                }
            });
        }
    });
</script>
@endpush
