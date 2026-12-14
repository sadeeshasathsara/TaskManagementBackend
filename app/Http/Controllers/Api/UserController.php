<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    
     // Display a listing of system users.
     
    public function index(Request $request)
    {
        $query = User::with(['company:id,name', 'branch:id,name', 'roles:id,name', 'permissions:id,name']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role')) {
            $query->whereHas('roles', function ($q) use ($request) {
                $q->where('name', $request->role);
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active' || $request->status === '1' || $request->status === true);
        }

        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        $perPage = min((int) $request->input('per_page', 15), 100);
        $users = $query->latest()->paginate($perPage);

        return response()->json([
            'success'    => true,
            'message'    => 'Users retrieved successfully.',
            'data'       => $users->items(),
            'pagination' => [
                'current_page' => $users->currentPage(),
                'per_page'     => $users->perPage(),
                'total'        => $users->total(),
                'last_page'    => $users->lastPage(),
            ],
        ]);
    }

    
     // Store a newly created User.
    
    public function store(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'      => ['required', 'string', 'min:8'],
            'role'          => ['required', 'exists:roles,name'],
            'company_id'    => ['nullable', 'exists:companies,id'],
            'branch_id'     => ['nullable', 'exists:branches,id'],
            'is_active'     => ['nullable', 'boolean'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $user = User::create([
            'name'       => $request->name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'company_id' => $request->company_id,
            'branch_id'  => $request->branch_id,
            'is_active'  => $request->boolean('is_active', true),
        ]);

        $user->assignRole($request->role);

        if ($request->filled('permissions')) {
            $user->syncPermissions($request->permissions);
        }

        $user->load(['roles', 'permissions', 'company', 'branch']);

        return response()->json([
            'success' => true,
            'message' => "User '{$user->name}' created successfully.",
            'data'    => $user,
        ], 201);
    }

    
     // Display the specified user.
    
    public function show(User $user)
    {
        $user->load(['roles', 'permissions', 'company', 'branch']);

        return response()->json([
            'success' => true,
            'data'    => $user,
        ]);
    }

    
     // Update the specified user.
    
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password'      => ['nullable', 'string', 'min:8'],
            'role'          => ['required', 'exists:roles,name'],
            'company_id'    => ['nullable', 'exists:companies,id'],
            'branch_id'     => ['nullable', 'exists:branches,id'],
            'is_active'     => ['nullable', 'boolean'],
            'permissions'   => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $updateData = [
            'name'       => $request->name,
            'email'      => $request->email,
            'company_id' => $request->company_id,
            'branch_id'  => $request->branch_id,
            'is_active'  => $request->has('is_active') ? $request->boolean('is_active') : $user->is_active,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);
        $user->syncRoles([$request->role]);
        $user->syncPermissions($request->permissions ?? []);

        $user->load(['roles', 'permissions', 'company', 'branch']);

        return response()->json([
            'success' => true,
            'message' => "User '{$user->name}' updated successfully.",
            'data'    => $user,
        ]);
    }

    
     // Remove the specified user.
    
    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account.',
            ], 422);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully.',
        ]);
    }

    
     // Toggle the active status of a user.
    
    public function toggleStatus(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot deactivate your own account.',
            ], 422);
        }

        $user->update(['is_active' => !$user->is_active]);
        $statusText = $user->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'success'   => true,
            'is_active' => (bool) $user->is_active,
            'message'   => "User '{$user->name}' has been {$statusText}.",
        ]);
    }

    
     //Lookups for user create / edit forms.
    
    public function lookups(Request $request)
    {
        $roles = Role::pluck('name', 'name');
        $companies = Company::where('is_active', true)->get(['id', 'name']);
        $branches = Branch::where('is_active', true)->get(['id', 'name', 'company_id']);
        $permissions = Permission::all()->pluck('name');

        return response()->json([
            'success' => true,
            'data'    => [
                'roles'       => $roles,
                'companies'   => $companies,
                'branches'    => $branches,
                'permissions' => $permissions,
            ],
        ]);
    }
}
