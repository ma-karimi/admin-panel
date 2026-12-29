@php
    $isEdit = isset($post);
    $selectedCategoryIds = collect(old('blog_categories', $isEdit ? $post->blog_categories->pluck('id')->all() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    $currentStatus = (string) old('status', $isEdit ? $post->status : 1);
    $isScheduled = $isEdit && $post->is_scheduled;
    $publishMode = old('publish_mode', $isScheduled ? 'schedule' : 'now');
    $publishedAtValue = old(
        'published_at',
        $isEdit && $post->published_at
            ? $post->published_at->timezone('Asia/Tehran')->format('Y-m-d\TH:i')
            : now('Asia/Tehran')->addHour()->format('Y-m-d\TH:i')
    );
@endphp

@push('vendor-styles')
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/typography.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/quill/editor.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/libs/select2/select2.css') }}" />
@endpush

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">محتوای اصلی</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="title">عنوان مطلب <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            id="title"
                            name="title"
                            value="{{ old('title', $isEdit ? $post->title : '') }}"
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
                            value="{{ old('slug', $isEdit ? $post->slug : '') }}"
                            class="form-control @error('slug') is-invalid @enderror"
                            required
                        />
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="excerpt">خلاصه مطلب</label>
                        <textarea
                            id="excerpt"
                            name="excerpt"
                            rows="2"
                            class="form-control @error('excerpt') is-invalid @enderror"
                        >{{ old('excerpt', $isEdit ? $post->excerpt : '') }}</textarea>
                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">متن کامل مطلب</label>
                        <div id="quill-editor" style="min-height: 280px;">{!! old('content', $isEdit ? $post->content : '') !!}</div>
                        <textarea id="content-input" name="content" class="d-none">{{ old('content', $isEdit ? $post->content : '') }}</textarea>
                        @error('content')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">تنظیمات سئو (SEO)</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="meta_title">عنوان سئو (Meta Title)</label>
                        <input
                            type="text"
                            id="meta_title"
                            name="meta_title"
                            value="{{ old('meta_title', $isEdit ? $post->meta_title : '') }}"
                            class="form-control @error('meta_title') is-invalid @enderror"
                        />
                        @error('meta_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="view_name">توضیحات متا (Meta Description) <span class="text-danger">*</span></label>
                        <textarea
                            id="view_name"
                            name="view_name"
                            rows="3"
                            class="form-control @error('view_name') is-invalid @enderror"
                            required
                        >{{ old('view_name', $isEdit ? $post->view_name : '') }}</textarea>
                        @error('view_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">منبع (اختیاری)</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="source_name">نام منبع</label>
                        <input
                            type="text"
                            id="source_name"
                            name="source_name"
                            value="{{ old('source_name', $isEdit ? $post->source_name : '') }}"
                            class="form-control"
                        />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="source">لینک منبع</label>
                        <input
                            type="text"
                            id="source"
                            name="source"
                            value="{{ old('source', $isEdit ? $post->source : '') }}"
                            class="form-control"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">انتشار و دسته‌بندی</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label" for="status">وضعیت <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach ($situations as $key => $label)
                            <option value="{{ $key }}" @selected($currentStatus === (string) $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div id="schedule-wrapper" class="mb-3 {{ $currentStatus === '1' ? '' : 'd-none' }}">
                    <label class="form-label d-block">زمان انتشار</label>
                    <div class="btn-group w-100 mb-2" role="group">
                        <input
                            type="radio"
                            class="btn-check"
                            name="publish_mode"
                            id="publish-now"
                            value="now"
                            @checked($publishMode === 'now')
                        />
                        <label class="btn btn-outline-primary" for="publish-now">همین الان</label>

                        <input
                            type="radio"
                            class="btn-check"
                            name="publish_mode"
                            id="publish-schedule"
                            value="schedule"
                            @checked($publishMode === 'schedule')
                        />
                        <label class="btn btn-outline-primary" for="publish-schedule">زمان‌بندی</label>
                    </div>

                    <div id="schedule-datetime-box" class="{{ $publishMode === 'schedule' ? '' : 'd-none' }}">
                        <input
                            type="datetime-local"
                            name="published_at"
                            value="{{ $publishedAtValue }}"
                            class="form-control @error('published_at') is-invalid @enderror"
                        />
                        @error('published_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label" for="blog_categories">دسته‌بندی‌ها <span class="text-danger">*</span></label>
                    <select
                        id="blog_categories"
                        name="blog_categories[]"
                        class="form-select select2 @error('blog_categories') is-invalid @enderror"
                        multiple
                        required
                    >
                        @foreach ($categories as $id => $catTitle)
                            <option value="{{ $id }}" @selected(in_array((int) $id, $selectedCategoryIds, true))>
                                {{ $catTitle }}
                            </option>
                        @endforeach
                    </select>
                    @error('blog_categories')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="blog_category_id">دسته‌بندی پیش‌فرض <span class="text-danger">*</span></label>
                    <select
                        id="blog_category_id"
                        name="blog_category_id"
                        class="form-select @error('blog_category_id') is-invalid @enderror"
                        required
                    >
                        <option value="">انتخاب کنید...</option>
                        @foreach ($categories as $id => $catTitle)
                            <option value="{{ $id }}" @selected((string) old('blog_category_id', $isEdit ? $post->blog_category_id : '') === (string) $id)>
                                {{ $catTitle }}
                            </option>
                        @endforeach
                    </select>
                    @error('blog_category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check">
                    <input type="hidden" name="featured" value="0" />
                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="featured"
                        name="featured"
                        value="1"
                        @checked((bool) old('featured', $isEdit ? $post->featured : false))
                    />
                    <label class="form-check-label" for="featured">پست منتخب (مطلب ویژه)</label>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">تصویر شاخص</h5>
            </div>
            <div class="card-body">
                @if ($isEdit && $post->featured_image)
                    <div class="mb-3 text-center">
                        <img
                            id="image-preview"
                            src="{{ $post->image_url }}"
                            alt="{{ $post->image_alt ?: $post->title }}"
                            class="img-fluid rounded border"
                            style="max-height: 180px;"
                        />
                    </div>
                @else
                    <div class="mb-3 text-center d-none" id="image-preview-wrapper">
                        <img id="image-preview" src="" alt="" class="img-fluid rounded border" style="max-height: 180px;" />
                    </div>
                @endif

                <div class="mb-3">
                    <label class="form-label" for="file">انتخاب تصویر (jpeg, png, jpg, webp)</label>
                    <input
                        type="file"
                        id="file"
                        name="file"
                        accept="image/jpeg,image/png,image/jpg,image/webp"
                        class="form-control @error('file') is-invalid @enderror"
                    />
                    @error('file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="form-label" for="image_alt">متن جایگزین تصویر (Alt)</label>
                    <input
                        type="text"
                        id="image_alt"
                        name="image_alt"
                        value="{{ old('image_alt', $isEdit ? $post->image_alt : '') }}"
                        class="form-control @error('image_alt') is-invalid @enderror"
                    />
                    @error('image_alt')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>

@push('vendor-scripts')
    <script src="{{ asset('assets/vendor/libs/quill/quill.js') }}"></script>
    <script src="{{ asset('assets/vendor/libs/select2/select2.js') }}"></script>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (window.jQuery && jQuery.fn.select2) {
                jQuery('#blog_categories').select2({
                    dir: 'rtl',
                    placeholder: 'انتخاب دسته‌بندی‌ها...',
                    width: '100%'
                });
            }

            const editorContainer = document.getElementById('quill-editor');
            const contentInput = document.getElementById('content-input');
            if (editorContainer && typeof Quill !== 'undefined') {
                const quill = new Quill(editorContainer, {
                    theme: 'snow',
                    modules: {
                        toolbar: [
                            [{ header: [1, 2, 3, false] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ list: 'ordered' }, { list: 'bullet' }],
                            ['blockquote', 'link'],
                            [{ direction: 'rtl' }],
                            ['clean']
                        ]
                    }
                });

                quill.format('direction', 'rtl');
                quill.format('align', 'right');

                const form = editorContainer.closest('form');
                if (form) {
                    form.addEventListener('submit', function () {
                        contentInput.value = quill.root.innerHTML;
                    });
                }
            }

            const statusSelect = document.getElementById('status');
            const scheduleWrapper = document.getElementById('schedule-wrapper');
            const scheduleDatetimeBox = document.getElementById('schedule-datetime-box');
            const publishNow = document.getElementById('publish-now');
            const publishSchedule = document.getElementById('publish-schedule');

            if (statusSelect && scheduleWrapper) {
                statusSelect.addEventListener('change', function () {
                    scheduleWrapper.classList.toggle('d-none', this.value !== '1');
                });
            }

            [publishNow, publishSchedule].forEach(function (radio) {
                if (radio && scheduleDatetimeBox) {
                    radio.addEventListener('change', function () {
                        scheduleDatetimeBox.classList.toggle('d-none', !publishSchedule.checked);
                    });
                }
            });

            const fileInput = document.getElementById('file');
            const previewImg = document.getElementById('image-preview');
            const previewWrapper = document.getElementById('image-preview-wrapper');
            if (fileInput && previewImg) {
                fileInput.addEventListener('change', function (e) {
                    const file = e.target.files?.[0];
                    if (!file) return;
                    previewImg.src = URL.createObjectURL(file);
                    if (previewWrapper) {
                        previewWrapper.classList.remove('d-none');
                    }
                });
            }
        });
    </script>
@endpush
