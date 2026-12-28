<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $permissions = Permission::query()
            ->withCount('roles')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('fa_name', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.permissions.index', compact('permissions', 'search'));
    }

    public function create(): View
    {
        return view('admin.permissions.create');
    }

    public function store(PermissionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Permission::create([
            'name' => $validated['name'],
            'fa_name' => $validated['fa_name'] ?? null,
            'guard_name' => $validated['guard_name'] ?? config('auth.defaults.guard', 'web'),
        ]);

        return redirect()
            ->route('dashboard.permissions.index')
            ->with('success', 'دسترسی با موفقیت ایجاد شد.');
    }

    public function edit(Permission $permission): View
    {
        return view('admin.permissions.edit', compact('permission'));
    }

    public function update(PermissionRequest $request, Permission $permission): RedirectResponse
    {
        $validated = $request->validated();

        $permission->update([
            'name' => $validated['name'],
            'fa_name' => $validated['fa_name'] ?? null,
            'guard_name' => $validated['guard_name'] ?? $permission->guard_name,
        ]);

        return redirect()
            ->route('dashboard.permissions.index')
            ->with('success', 'دسترسی با موفقیت بروزرسانی شد.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $permission->delete();

        return redirect()
            ->route('dashboard.permissions.index')
            ->with('success', 'دسترسی با موفقیت حذف شد.');
    }
}
