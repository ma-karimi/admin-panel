@extends('layouts.admin')

@section('title', 'منوی سایت')

@section('content')
    <x-admin.page-header
        title="منوی سایت"
        :breadcrumbs="[
            ['label' => 'داشبورد', 'url' => route('home')],
            ['label' => 'منوی سایت'],
        ]"
    >
        <x-slot:actions>
            <button type="button" id="btn-save-order" class="btn btn-warning d-none">
                <i class="bx bx-save me-1"></i>
                ذخیره منو
            </button>
            <button type="button" id="btn-add-root" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i>
                افزودن آیتم ریشه
            </button>
        </x-slot:actions>
    </x-admin.page-header>

    <div id="dirty-banner" class="alert alert-warning d-none align-items-center justify-content-between mb-4">
        <div>
            <i class="bx bx-error-circle me-1"></i>
            ترتیب آیتم‌های منو تغییر کرده است. برای ثبت نهایی، دکمه «ذخیره منو» را بزنید.
        </div>
        <button type="button" id="btn-save-order-banner" class="btn btn-sm btn-warning">ذخیره منو</button>
    </div>

    <div id="menu-feedback" class="alert d-none mb-4"></div>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title mb-0">ساختار درختی منو</h5>
            <small class="text-muted">برای تغییر ترتیب، آیتم‌ها را بکشید و رها کنید</small>
        </div>
        <div class="card-body">
            <div id="menu-tree-container"></div>
        </div>
    </div>

    <!-- Create / Edit Modal -->
    <div class="modal fade" id="menuItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="menu-item-form" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="menuModalTitle">افزودن آیتم منو</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="menu-item-id" />
                    <input type="hidden" id="menu-parent-id" />

                    <div id="modal-error" class="alert alert-danger d-none"></div>

                    <div class="mb-3">
                        <label class="form-label" for="menu-name">نام آیتم <span class="text-danger">*</span></label>
                        <input type="text" id="menu-name" class="form-control" required />
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="menu-to">لینک (URL) <span class="text-danger">*</span></label>
                        <input type="text" id="menu-to" class="form-control" dir="ltr" placeholder="/mag" required />
                    </div>

                    <div id="root-only-fields">
                        <div class="mb-3">
                            <label class="form-label d-block">نوع نمایش زیرمنو</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="level" id="level-1" value="1" checked />
                                <label class="form-check-label" for="level-1">لول ۱</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="level" id="level-2" value="2" />
                                <label class="form-check-label" for="level-2">لول ۲ (تب‌دار)</label>
                            </div>
                        </div>

                        <div>
                            <label class="form-label d-block">حالت متن</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="strong" id="strong-normal" value="" checked />
                                <label class="form-check-label" for="strong-normal">عادی</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="strong" id="strong-bold" value="bold" />
                                <label class="form-check-label" for="strong-bold">بولد</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="submit" class="btn btn-primary" id="btn-submit-modal">ذخیره</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteMenuModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">حذف آیتم منو</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    آیا از حذف آیتم <strong id="delete-item-name"></strong> و تمامی زیرمنوهای آن مطمئن هستید؟
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">انصراف</button>
                    <button type="button" class="btn btn-danger" id="btn-confirm-delete">حذف نهایی</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('vendor-scripts')
    <script src="{{ asset('assets/vendor/libs/sortablejs/sortable.js') }}"></script>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            const routes = {
                store: @json(route('dashboard.menu.store')),
                sync: @json(route('dashboard.menu.sync')),
                updateBase: @json(url('/dashboard/menu')),
            };

            let menuTree = @json($menus);
            let isDirty = false;
            let deleteTargetId = null;

            const container = document.getElementById('menu-tree-container');
            const dirtyBanner = document.getElementById('dirty-banner');
            const saveOrderBtn = document.getElementById('btn-save-order');
            const saveOrderBannerBtn = document.getElementById('btn-save-order-banner');
            const feedbackBox = document.getElementById('menu-feedback');

            const itemModalEl = document.getElementById('menuItemModal');
            const itemModal = new bootstrap.Modal(itemModalEl);
            const deleteModalEl = document.getElementById('deleteMenuModal');
            const deleteModal = new bootstrap.Modal(deleteModalEl);

            function setDirty(state) {
                isDirty = state;
                dirtyBanner.classList.toggle('d-none', !state);
                dirtyBanner.classList.toggle('d-flex', state);
                saveOrderBtn.classList.toggle('d-none', !state);
            }

            function showFeedback(type, message) {
                feedbackBox.className = `alert alert-${type} mb-4`;
                feedbackBox.textContent = message;
                feedbackBox.classList.remove('d-none');
                setTimeout(() => feedbackBox.classList.add('d-none'), 4000);
            }

            function collectNames(nodes, excludeId = null) {
                const names = new Set();
                (nodes || []).forEach((n) => {
                    if (n.id !== excludeId) {
                        names.add((n.name || '').trim().toLowerCase());
                    }
                    collectNames(n.children, excludeId).forEach((childName) => names.add(childName));
                });
                return names;
            }

            function canAddChild(depth, rootNode) {
                if (depth === 0) return true;
                if (depth === 1 && rootNode && String(rootNode.level) === '2') return true;
                return false;
            }

            function renderNodeList(nodes, depth = 0, rootNode = null) {
                const ul = document.createElement('ul');
                ul.className = 'list-group list-group-flush border rounded mb-2';
                ul.dataset.depth = String(depth);

                nodes.forEach((node) => {
                    const currentRoot = depth === 0 ? node : rootNode;
                    const li = document.createElement('li');
                    li.className = 'list-group-item';
                    li.dataset.id = String(node.id);

                    const row = document.createElement('div');
                    row.className = 'd-flex flex-wrap align-items-center justify-content-between gap-2 py-1';

                    const left = document.createElement('div');
                    left.className = 'd-flex align-items-center gap-2';

                    const handle = document.createElement('i');
                    handle.className = 'bx bx-grid-vertical text-muted cursor-move drag-handle';
                    left.appendChild(handle);

                    const title = document.createElement('span');
                    title.className = node.strong === 'bold' ? 'fw-bold' : 'fw-semibold';
                    title.textContent = node.name;
                    left.appendChild(title);

                    const urlCode = document.createElement('code');
                    urlCode.className = 'small text-muted';
                    urlCode.textContent = node.to;
                    left.appendChild(urlCode);

                    if (depth === 0) {
                        const badge = document.createElement('span');
                        badge.className = 'badge bg-label-info';
                        badge.textContent = String(node.level) === '2' ? 'لول ۲ تب‌دار' : 'لول ۱';
                        left.appendChild(badge);
                    }

                    const actions = document.createElement('div');
                    actions.className = 'd-flex align-items-center gap-1';

                    if (canAddChild(depth, currentRoot)) {
                        const addChildBtn = document.createElement('button');
                        addChildBtn.type = 'button';
                        addChildBtn.className = 'btn btn-xs btn-outline-success';
                        addChildBtn.innerHTML = `<i class="bx bx-plus"></i> ${depth === 0 ? 'زیرمنو' : 'آیتم تب'}`;
                        addChildBtn.addEventListener('click', () => openCreateModal(node.id));
                        actions.appendChild(addChildBtn);
                    }

                    const editBtn = document.createElement('button');
                    editBtn.type = 'button';
                    editBtn.className = 'btn btn-xs btn-outline-primary';
                    editBtn.innerHTML = '<i class="bx bx-edit-alt"></i>';
                    editBtn.title = 'ویرایش';
                    editBtn.addEventListener('click', () => openEditModal(node));
                    actions.appendChild(editBtn);

                    const delBtn = document.createElement('button');
                    delBtn.type = 'button';
                    delBtn.className = 'btn btn-xs btn-outline-danger';
                    delBtn.innerHTML = '<i class="bx bx-trash"></i>';
                    delBtn.title = 'حذف';
                    delBtn.addEventListener('click', () => openDeleteModal(node));
                    actions.appendChild(delBtn);

                    row.appendChild(left);
                    row.appendChild(actions);
                    li.appendChild(row);

                    if (node.children && node.children.length > 0) {
                        const childWrapper = document.createElement('div');
                        childWrapper.className = 'mt-2 ms-4';
                        childWrapper.appendChild(renderNodeList(node.children, depth + 1, currentRoot));
                        li.appendChild(childWrapper);
                    }

                    ul.appendChild(li);
                });

                if (typeof Sortable !== 'undefined') {
                    Sortable.create(ul, {
                        handle: '.drag-handle',
                        animation: 150,
                        onEnd: function (evt) {
                            if (evt.oldIndex === evt.newIndex) return;
                            const [moved] = nodes.splice(evt.oldIndex, 1);
                            nodes.splice(evt.newIndex, 0, moved);
                            setDirty(true);
                            renderTree();
                        }
                    });
                }

                return ul;
            }

            function renderTree() {
                container.innerHTML = '';
                if (!menuTree || menuTree.length === 0) {
                    container.innerHTML = '<p class="text-muted text-center py-4 mb-0">هنوز آیتمی در منو ثبت نشده است.</p>';
                    return;
                }
                container.appendChild(renderNodeList(menuTree, 0, null));
            }

            async function requestJson(url, method, payload = null) {
                const res = await fetch(url, {
                    method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: payload ? JSON.stringify(payload) : null,
                });
                const data = await res.json();
                if (!res.ok) {
                    const firstErr = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'خطا در عملیات');
                    throw new Error(firstErr);
                }
                return data;
            }

            async function persistOrder() {
                const data = await requestJson(routes.sync, 'POST', { menu_items: menuTree });
                menuTree = data.menus;
                setDirty(false);
                renderTree();
                showFeedback('success', data.message);
            }

            async function persistIfDirty() {
                if (isDirty) {
                    await persistOrder();
                }
            }

            function openCreateModal(parentId = null) {
                document.getElementById('menuModalTitle').textContent = parentId ? 'افزودن زیرمنو' : 'افزودن آیتم ریشه';
                document.getElementById('menu-item-id').value = '';
                document.getElementById('menu-parent-id').value = parentId ?? '';
                document.getElementById('menu-name').value = '';
                document.getElementById('menu-to').value = '';
                document.getElementById('level-1').checked = true;
                document.getElementById('strong-normal').checked = true;
                document.getElementById('root-only-fields').classList.toggle('d-none', Boolean(parentId));
                document.getElementById('modal-error').classList.add('d-none');
                itemModal.show();
            }

            function openEditModal(node) {
                document.getElementById('menuModalTitle').textContent = 'ویرایش آیتم منو';
                document.getElementById('menu-item-id').value = node.id;
                document.getElementById('menu-parent-id').value = node.parent_id ?? '';
                document.getElementById('menu-name').value = node.name;
                document.getElementById('menu-to').value = node.to;

                const isRoot = !node.parent_id;
                document.getElementById('root-only-fields').classList.toggle('d-none', !isRoot);
                if (isRoot) {
                    document.getElementById('level-2').checked = String(node.level) === '2';
                    document.getElementById('level-1').checked = String(node.level) !== '2';
                    document.getElementById('strong-bold').checked = node.strong === 'bold';
                    document.getElementById('strong-normal').checked = node.strong !== 'bold';
                }

                document.getElementById('modal-error').classList.add('d-none');
                itemModal.show();
            }

            function openDeleteModal(node) {
                deleteTargetId = node.id;
                document.getElementById('delete-item-name').textContent = node.name;
                deleteModal.show();
            }

            document.getElementById('btn-add-root').addEventListener('click', () => openCreateModal(null));
            saveOrderBtn.addEventListener('click', () => persistOrder().catch((err) => showFeedback('danger', err.message)));
            saveOrderBannerBtn.addEventListener('click', () => persistOrder().catch((err) => showFeedback('danger', err.message)));

            document.getElementById('menu-item-form').addEventListener('submit', async function (e) {
                e.preventDefault();
                const errorBox = document.getElementById('modal-error');
                errorBox.classList.add('d-none');

                const id = document.getElementById('menu-item-id').value;
                const parentId = document.getElementById('menu-parent-id').value;
                const name = document.getElementById('menu-name').value.trim();
                const to = document.getElementById('menu-to').value.trim();
                const existingNames = collectNames(menuTree, id ? Number(id) : null);

                if (existingNames.has(name.toLowerCase())) {
                    errorBox.textContent = 'این نام قبلاً در منو استفاده شده است.';
                    errorBox.classList.remove('d-none');
                    return;
                }

                const payload = {
                    name,
                    to,
                    parent_id: parentId ? Number(parentId) : null,
                    level: !parentId ? document.querySelector('input[name="level"]:checked').value : null,
                    strong: !parentId ? document.querySelector('input[name="strong"]:checked').value : null,
                };

                try {
                    await persistIfDirty();
                    const data = id
                        ? await requestJson(`${routes.updateBase}/${id}`, 'PUT', payload)
                        : await requestJson(routes.store, 'POST', payload);
                    menuTree = data.menus;
                    renderTree();
                    itemModal.hide();
                    showFeedback('success', data.message);
                } catch (err) {
                    errorBox.textContent = err.message;
                    errorBox.classList.remove('d-none');
                }
            });

            document.getElementById('btn-confirm-delete').addEventListener('click', async function () {
                if (!deleteTargetId) return;
                try {
                    await persistIfDirty();
                    const data = await requestJson(`${routes.updateBase}/${deleteTargetId}`, 'DELETE');
                    menuTree = data.menus;
                    renderTree();
                    deleteModal.hide();
                    showFeedback('success', data.message);
                } catch (err) {
                    showFeedback('danger', err.message);
                }
            });

            renderTree();
        });
    </script>
@endpush
