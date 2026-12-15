<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status');

        $users = User::query()
            ->with('roles:id,name,fa_name')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('cellphone', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%");
                });
            })
            ->when($status !== null && $status !== '', fn ($q) => $q->where('status', (bool) ((int) $status)))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'status'));
    }

    public function create(Request $request): View
    {
        $roles = Role::query()->orderBy('name')->get();
        $canAssignDirectPermissions = $this->canAssignDirectPermissions($request);
        $permissions = $canAssignDirectPermissions
            ? Permission::query()->orderBy('name')->get()
            : collect();

        return view('admin.users.create', compact('roles', 'permissions', 'canAssignDirectPermissions'));
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $avatar = User::resolveAvatar($request->file('avatar'));

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'cellphone' => $validated['cellphone'] ?? null,
            'title' => $validated['title'] ?? null,
            'avatar' => $avatar,
            'status' => (bool) ($validated['status'] ?? false),
            'password' => $validated['password'],
        ]);

        $this->syncUserAccess($request, $user, $validated);

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'کاربر با موفقیت ایجاد شد.');
    }

    public function show(User $user): View
    {
        $user->load(['roles:id,name,fa_name', 'permissions:id,name,fa_name']);

        return view('admin.users.show', compact('user'));
    }

    public function edit(Request $request, User $user): View
    {
        $user->load(['roles:id', 'permissions:id']);
        $roles = Role::query()->orderBy('name')->get();
        $canAssignDirectPermissions = $this->canAssignDirectPermissions($request);
        $permissions = $canAssignDirectPermissions
            ? Permission::query()->orderBy('name')->get()
            : collect();

        return view('admin.users.edit', compact('user', 'roles', 'permissions', 'canAssignDirectPermissions'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $validated = $request->validated();

        $avatar = User::resolveAvatar(
            $request->file('avatar'),
            $user->avatar,
            $request->boolean('remove_avatar')
        );

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'cellphone' => $validated['cellphone'] ?? null,
            'title' => $validated['title'] ?? null,
            'avatar' => $avatar,
            'status' => (bool) ($validated['status'] ?? false),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        $this->syncUserAccess($request, $user, $validated);

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'کاربر با موفقیت بروزرسانی شد.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('dashboard.users.index')
                ->with('error', 'امکان حذف حساب کاربری فعلی وجود ندارد.');
        }

        User::deleteStoredAvatar($user->avatar);

        $user->delete();

        return redirect()
            ->route('dashboard.users.index')
            ->with('success', 'کاربر با موفقیت حذف شد.');
    }

    private function canAssignDirectPermissions(Request $request): bool
    {
        $authUser = $request->user();

        return $authUser !== null && ($authUser->hasRole('super-admin') || $authUser->can('permission'));
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function syncUserAccess(UserRequest $request, User $user, array $validated): void
    {
        $roles = Role::query()
            ->whereIn('id', $validated['roles'] ?? [])
            ->get();

        $user->syncRoles($roles);

        if ($this->canAssignDirectPermissions($request)) {
            $permissions = Permission::query()
                ->whereIn('id', $validated['permissions'] ?? [])
                ->get();

            $user->syncPermissions($permissions);
        }
    }
}
