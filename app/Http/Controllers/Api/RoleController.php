<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    
     // Display a listing of roles with permission count and user count.
     
    public function index(Request $request)
    {
        $roles = Role::with('permissions:id,name')->withCount('users')->get();

        return response()->json([
            'success' => true,
            'message' => 'Roles retrieved successfully.',
            'data'    => $roles,
        ]);
    }

    
     // Store a newly created role with optional permissions.
    
    public function store(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255', 'unique:roles,name'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role = Role::create([
            'name'       => $request->name,
            'guard_name' => 'web',
        ]);

        if ($request->filled('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        $role->load('permissions:id,name');

        return response()->json([
            'success' => true,
            'message' => "Role '{$role->name}' created successfully.",
            'data'    => $role,
        ], 201);
    }

    
     // Display the specified role with its assigned permissions.
    
    public function show(Role $role)
    {
        $role->load('permissions:id,name')->loadCount('users');

        return response()->json([
            'success' => true,
            'data'    => $role,
        ]);
    }

    
     // Update the specified role and its permissions.
    
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255', 'unique:roles,name,' . $role->id],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        if ($role->name === 'Super Admin' && $request->name !== 'Super Admin') {
            return response()->json([
                'success' => false,
                'message' => 'The Super Admin role name cannot be renamed.',
            ], 422);
        }

        $role->update(['name' => $request->name]);

        if ($role->name === 'Super Admin') {
            $role->syncPermissions(Permission::all());
        } else {
            $role->syncPermissions($request->permissions ?? []);
        }

        $role->load('permissions:id,name')->loadCount('users');

        return response()->json([
            'success' => true,
            'message' => "Role '{$role->name}' updated successfully.",
            'data'    => $role,
        ]);
    }

    
     // Remove the specified role.
     
    public function destroy(Role $role)
    {
        if ($role->name === 'Super Admin') {
            return response()->json([
                'success' => false,
                'message' => 'The Super Admin role cannot be deleted.',
            ], 422);
        }

        if ($role->users()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete role '{$role->name}' because {$role->users()->count()} user(s) are currently assigned to it.",
            ], 422);
        }

        $roleName = $role->name;
        $role->delete();

        return response()->json([
            'success' => true,
            'message' => "Role '{$roleName}' deleted successfully.",
        ]);
    }
}
