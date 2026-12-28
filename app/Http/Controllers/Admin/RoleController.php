<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $roles = Role::query()
            ->with('permissions:id,name,fa_name')
            ->withCount('users')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('fa_name', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.roles.index', compact('roles', 'search'));
    }

    public function create(): View
    {
        $permissions = Permission::query()->orderBy('name')->get();

        return view('admin.roles.create', compact('permissions'));
    }

    public function store(RoleRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $role = Role::create([
            'name' => $validated['name'],
            'fa_name' => $validated['fa_name'] ?? null,
            'guard_name' => $validated['guard_name'] ?? config('auth.defaults.guard', 'web'),
        ]);

        $permissions = Permission::query()
            ->whereIn('id', $validated['permissions'] ?? [])
            ->get();

        $role->syncPermissions($permissions);

        return redirect()
            ->route('dashboard.roles.index')
            ->with('success', 'نقش با موفقیت ایجاد شد.');
    }

    public function edit(Role $role): View
    {
        $role->load('permissions:id');
        $permissions = Permission::query()->orderBy('name')->get();

        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(RoleRequest $request, Role $role): RedirectResponse
    {
        $validated = $request->validated();

        $role->update([
            'name' => $role->name === 'super-admin' ? 'super-admin' : $validated['name'],
            'fa_name' => $validated['fa_name'] ?? null,
            'guard_name' => $validated['guard_name'] ?? $role->guard_name,
        ]);

        $permissions = Permission::query()
            ->whereIn('id', $validated['permissions'] ?? [])
            ->get();

        $role->syncPermissions($permissions);

        return redirect()
            ->route('dashboard.roles.index')
            ->with('success', 'نقش با موفقیت بروزرسانی شد.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->name === 'super-admin') {
            return redirect()
                ->route('dashboard.roles.index')
                ->with('error', 'امکان حذف نقش super-admin وجود ندارد.');
        }

        $role->delete();

        return redirect()
            ->route('dashboard.roles.index')
            ->with('success', 'نقش با موفقیت حذف شد.');
    }
}
