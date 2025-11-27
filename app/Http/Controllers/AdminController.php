<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\PermissionAudit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show admin settings page.
     */
    public function settings()
    {
        $this->authorize('manageTeam', User::class);

        $users = User::with('roles')->paginate(15);
        $roles = Role::all();
        $permissions = Permission::all()->groupBy(function($permission) {
            // Group permissions by category
            $name = $permission->name;
            if (str_contains($name, 'project')) return 'Projects';
            if (str_contains($name, 'task')) return 'Tasks';
            if (str_contains($name, 'user') || str_contains($name, 'team') || str_contains($name, 'profile')) return 'Team';
            if (str_contains($name, 'time') || str_contains($name, 'log')) return 'Time Tracker';
            if (str_contains($name, 'holiday')) return 'Holidays';
            if (str_contains($name, 'report')) return 'Reports';
            if (str_contains($name, 'permission') || str_contains($name, 'role')) return 'Permissions';
            return 'Other';
        });

        return view('admin.settings', compact('users', 'roles', 'permissions'));
    }

    /**
     * Store a new user.
     */
    public function storeUser(UpdateUserRequest $request)
    {
        $this->authorize('create', User::class);

        $data = $request->validated(); 
        $data['password'] = Hash::make($data['password'] ?? 'password123');
        $data['is_active'] = $data['is_active'] ?? true;

        $user = User::create($data);

        if ($request->filled('role')) {
            $user->assignRole($request->role);
            PermissionAudit::log($user->id, 'role_assigned', $request->role, "Role '{$request->role}' assigned to user");
        }

        PermissionAudit::log($user->id, 'user_created', null, 'User account created');

        return back()->with('success', 'User created successfully.');
    }

    /**
     * Update a user.
     */
    public function updateUser(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $data = $request->validated();

        // Handle password update
        if ($request->filled('password')) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        // Handle role change
        if ($request->filled('role')) {
            $oldRoles = $user->roles->pluck('name')->toArray();
            $user->syncRoles([$request->role]);
            
            if (!in_array($request->role, $oldRoles)) {
                PermissionAudit::log($user->id, 'role_assigned', $request->role, "Role changed to '{$request->role}'");
            }
        }

        PermissionAudit::log($user->id, 'user_updated', null, 'User profile updated');

        return back()->with('success', 'User updated successfully.');
    }

    /**
     * Delete a user.
     */
    public function destroyUser(User $user)
    {
        $this->authorize('delete', $user);

        PermissionAudit::log($user->id, 'user_deleted', null, "User '{$user->name}' deleted");

        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    /**
     * Show permissions management page.
     */
    public function permissions()
    {
        $this->authorize('managePermissions', User::class);

        $users = User::with(['roles', 'permissions'])->get();
        $roles = Role::with('permissions')->get();
        $permissions = Permission::all()->groupBy(function($permission) {
            $name = $permission->name;
            if (str_contains($name, 'project')) return 'Projects';
            if (str_contains($name, 'task')) return 'Tasks';
            if (str_contains($name, 'user') || str_contains($name, 'team') || str_contains($name, 'profile')) return 'Team';
            if (str_contains($name, 'time') || str_contains($name, 'log')) return 'Time Tracker';
            if (str_contains($name, 'holiday')) return 'Holidays';
            if (str_contains($name, 'report')) return 'Reports';
            if (str_contains($name, 'permission') || str_contains($name, 'role')) return 'Permissions';
            return 'Other';
        });

        return view('admin.permissions', compact('users', 'roles', 'permissions'));
    }

    /**
     * Assign permission to user.
     */
    public function assignPermission(Request $request)
    {
        $this->authorize('managePermissions', User::class);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permission' => 'required|exists:permissions,name',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->givePermissionTo($request->permission);

        PermissionAudit::log($user->id, 'permission_granted', $request->permission, "Permission '{$request->permission}' granted");

        return back()->with('success', 'Permission assigned successfully.');
    }

    /**
     * Revoke permission from user.
     */
    public function revokePermission(Request $request)
    {
        $this->authorize('managePermissions', User::class);

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permission' => 'required|exists:permissions,name',
        ]);

        $user = User::findOrFail($request->user_id);
        $user->revokePermissionTo($request->permission);

        PermissionAudit::log($user->id, 'permission_revoked', $request->permission, "Permission '{$request->permission}' revoked");

        return back()->with('success', 'Permission revoked successfully.');
    }

    /**
     * Show audit log.
     */
    public function auditLog()
    {
        $this->authorize('managePermissions', User::class);

        $audits = PermissionAudit::with(['user', 'changedBy'])
            ->latest()
            ->paginate(50);

        return view('admin.audit-log', compact('audits'));
    }
}
