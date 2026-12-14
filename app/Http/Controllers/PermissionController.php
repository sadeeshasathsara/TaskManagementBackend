<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{

     // Display a comprehensive listing of all permissions grouped by module.
     
    public function index()
    {
        $permissions = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });

        $roles = Role::with('permissions')->get();

        return view('permissions.index', compact('permissions', 'roles'));
    }

    /**
     * Store a new custom permission.
     */
    public function store(Request $request)
    {
        $request->validate([
            'module' => ['required', 'string', 'max:50'],
            'action' => ['required', 'string', 'max:50'],
        ]);

        $permissionName = strtolower(trim($request->module)) . '.' . strtolower(trim($request->action));

        if (Permission::where('name', $permissionName)->where('guard_name', 'web')->exists()) {
            return back()->with('error', "Permission '{$permissionName}' already exists.");
        }

        $permission = Permission::create([
            'name' => $permissionName,
            'guard_name' => 'web',
        ]);

        activity('permission_management')
            ->performedOn($permission)
            ->causedBy(auth()->user())
            ->withProperties(['name' => $permissionName])
            ->log("Created custom permission '{$permissionName}'");

        return redirect()->route('permissions.index')->with('success', "Permission '{$permissionName}' created successfully.");
    }

    /**
     * Delete a custom permission.
     */
    public function destroy(Permission $permission)
    {
        $name = $permission->name;

        activity('permission_management')
            ->causedBy(auth()->user())
            ->withProperties(['name' => $name])
            ->log("Deleted permission '{$name}'");

        $permission->delete();

        return redirect()->route('permissions.index')->with('success', "Permission '{$name}' deleted successfully.");
    }
}
