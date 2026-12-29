<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserRoleController extends Controller
{
    public function usersIndex(Request $request)
    {
        $query = User::with('roleRecord')->orderBy('id', 'desc');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        if ($request->filled('role_id')) {
            $query->where('role_id', $request->role_id);
        }

        $users = $query->paginate(20)->withQueryString();
        $roles = Role::orderBy('id')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'nullable|boolean',
        ]);

        $role = Role::findOrFail($validated['role_id']);
        $legacyRole = in_array($role->name, ['super_admin', 'admin'], true) ? 'admin' : 'client';

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $legacyRole,
            'role_id' => $role->id,
            'is_active' => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        ActivityLog::record(
            'users',
            'created',
            "Created staff user {$user->name} ({$user->email}) with role {$role->display_name}",
            $user,
            null,
            ['name' => $user->name, 'email' => $user->email, 'role' => $role->name]
        );

        return redirect()->route('admin.users.index')->with('success', "User {$user->name} created successfully.");
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => 'nullable|string|max:30',
            'role_id' => 'required|exists:roles,id',
            'password' => 'nullable|string|min:6|confirmed',
            'is_active' => 'nullable|boolean',
        ]);

        $old = ['name' => $user->name, 'email' => $user->email, 'role_id' => $user->role_id, 'is_active' => $user->is_active];

        $role = Role::findOrFail($validated['role_id']);
        $legacyRole = in_array($role->name, ['super_admin', 'admin'], true) ? 'admin' : 'client';

        // Prevent locking out oneself
        $isActive = ($user->id === auth()->id()) ? true : $request->boolean('is_active');

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $legacyRole,
            'role_id' => $role->id,
            'is_active' => $isActive,
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        ActivityLog::record(
            'users',
            'updated',
            "Updated user {$user->name} ({$role->display_name})",
            $user,
            $old,
            ['name' => $user->name, 'email' => $user->email, 'role_id' => $role->id, 'is_active' => $isActive]
        );

        return redirect()->route('admin.users.index')->with('success', "User {$user->name} updated successfully.");
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own active account.');
        }

        $snapshot = ['name' => $user->name, 'email' => $user->email, 'role' => $user->role_slug];
        $user->delete();

        ActivityLog::record(
            'users',
            'deleted',
            "Deleted user {$snapshot['name']} ({$snapshot['email']})",
            null,
            $snapshot,
            null
        );

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function rolesIndex()
    {
        $roles = Role::with('permissions')->withCount('users')->orderBy('id')->get();
        $permissionsByModule = Permission::orderBy('module')->orderBy('id')->get()->groupBy('module');

        return view('admin.roles.index', compact('roles', 'permissionsByModule'));
    }

    public function updateRolePermissions(Request $request, Role $role)
    {
        if ($role->name === 'super_admin') {
            return back()->with('error', 'Super Admin always retains full unrestricted permissions.');
        }

        $validated = $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $oldPerms = $role->permissions()->pluck('slug')->all();
        $newIds = $validated['permissions'] ?? [];
        $role->permissions()->sync($newIds);
        $newPerms = $role->permissions()->pluck('slug')->all();

        ActivityLog::record(
            'roles',
            'updated',
            "Updated permissions for role {$role->display_name} (" . count($newPerms) . " permissions)",
            $role,
            ['permissions' => $oldPerms],
            ['permissions' => $newPerms]
        );

        return redirect()->route('admin.roles.index')->with('success', "Permissions updated for {$role->display_name}.");
    }
}
