<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class PermissionController extends Controller
{
  
     // Display a comprehensive listing of permissions grouped by module.
    public function index()
    {
        $permissions = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });

        return response()->json([
            'success' => true,
            'message' => 'Permissions retrieved successfully.',
            'data'    => $permissions,
        ]);
    }

   
     //Store a new custom permission.
    
    public function store(Request $request)
    {
        $request->validate([
            'module' => ['required', 'string', 'max:50'],
            'action' => ['required', 'string', 'max:50'],
        ]);

        $permissionName = strtolower(trim($request->module)) . '.' . strtolower(trim($request->action));

        if (Permission::where('name', $permissionName)->where('guard_name', 'web')->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Permission '{$permissionName}' already exists.",
            ], 422);
        }

        $permission = Permission::create([
            'name'       => $permissionName,
            'guard_name' => 'web',
        ]);

        return response()->json([
            'success' => true,
            'message' => "Permission '{$permissionName}' created successfully.",
            'data'    => $permission,
        ], 201);
    }

    
     // Delete a custom permission.
     
    public function destroy(Permission $permission)
    {
        $name = $permission->name;
        $permission->delete();

        return response()->json([
            'success' => true,
            'message' => "Permission '{$name}' deleted successfully.",
        ]);
    }
}
