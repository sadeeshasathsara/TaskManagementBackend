<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of roles with permission counts and assigned users count.
     */
    public function index()
    {
        $roles = Role::with('permissions')->withCount('users')->get();
        $permissions = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });

        return view('roles.index', compact('roles', 'permissions'));
    }

    /**
     * Show the form for creating a new role with the permission matrix.
     */
    public function create()
    {
        $permissions = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });

        return view('roles.create', compact('permissions'));
    }

    /**
     * Store a newly created role in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => 'web',
        ]);

        if ($request->filled('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        activity('role_management')
            ->performedOn($role)
            ->causedBy(auth()->user())
            ->withProperties(['name' => $role->name, 'permissions' => $request->permissions ?? []])
            ->log("Created role '{$role->name}' with " . count($request->permissions ?? []) . " permissions");

        return redirect()->route('roles.index')->with('success', "Role '{$role->name}' created successfully.");
    }

    /**
     * Show the form for editing the role and updating assigned permissions.
     */
    public function edit(Role $role)
    {
        $permissions = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });

        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Update the specified role and sync permissions.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        // Prevent renaming Super Admin
        if ($role->name === 'Super Admin' && $request->name !== 'Super Admin') {
            return back()->with('error', 'The Super Admin role name cannot be renamed.');
        }

        $oldName = $role->name;
        $role->update(['name' => $request->name]);

        // Super Admin keeps all permissions, otherwise sync requested permissions
        if ($role->name === 'Super Admin') {
            $role->syncPermissions(Permission::all());
        } else {
            $role->syncPermissions($request->permissions ?? []);
        }

        activity('role_management')
            ->performedOn($role)
            ->causedBy(auth()->user())
            ->withProperties([
                'old_name' => $oldName,
                'name'     => $role->name,
                'permissions' => $request->permissions ?? [],
            ])
            ->log("Updated role '{$role->name}' and its permissions");

        return redirect()->route('roles.index')->with('success', "Role '{$role->name}' and permissions updated successfully.");
    }

    /**
     * Remove the specified role from storage.
     */
    public function destroy(Role $role)
    {
        if ($role->name === 'Super Admin') {
            return back()->with('error', 'The Super Admin role cannot be deleted.');
        }

        if ($role->users()->count() > 0) {
            return back()->with('error', "Cannot delete role '{$role->name}' because {$role->users()->count()} user(s) are currently assigned to it.");
        }

        $roleName = $role->name;

        activity('role_management')
            ->causedBy(auth()->user())
            ->withProperties(['name' => $roleName])
            ->log("Deleted role '{$roleName}'");

        $role->delete();

        return redirect()->route('roles.index')->with('success', "Role '{$roleName}' deleted successfully.");
    }
}
