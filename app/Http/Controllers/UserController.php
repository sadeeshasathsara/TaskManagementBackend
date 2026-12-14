<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use App\Models\Branch;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{

    // Display a listing of system users

    public function index(Request $request)
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        $userCompanyId = $authUser ? $authUser->company_id : null;

        $query = User::with(['company', 'branch', 'roles', 'permissions']);

        if (!$isSuperAdmin && $userCompanyId) {
            $query->where('company_id', $userCompanyId);
        }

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
            $query->where('is_active', $request->status === 'active');
        }

        $users = $query->latest()->paginate(15)->withQueryString();
        $roles = Role::pluck('name', 'name');

        $companies = Company::where('is_active', true)
            ->when(!$isSuperAdmin && $userCompanyId, function ($q) use ($userCompanyId) {
                $q->where('id', $userCompanyId);
            })
            ->get();

        $branches = Branch::where('is_active', true)
            ->when(!$isSuperAdmin && $userCompanyId, function ($q) use ($userCompanyId) {
                $q->where('company_id', $userCompanyId);
            })
            ->get();

        return view('users.index', compact('users', 'roles', 'companies', 'branches', 'isSuperAdmin'));
    }

    
     // Show the form for creating a new user.
    
    public function create()
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        $userCompanyId = $authUser ? $authUser->company_id : null;

        $roles = Role::all();

        $companies = Company::where('is_active', true)
            ->when(!$isSuperAdmin && $userCompanyId, function ($q) use ($userCompanyId) {
                $q->where('id', $userCompanyId);
            })
            ->get();

        $branches = Branch::where('is_active', true)
            ->when(!$isSuperAdmin && $userCompanyId, function ($q) use ($userCompanyId) {
                $q->where('company_id', $userCompanyId);
            })
            ->get();

        $permissions = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });

        return view('users.create', compact('roles', 'companies', 'branches', 'permissions', 'isSuperAdmin'));
    }

    
     // Store a newly created user.
    
    public function store(Request $request)
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        $userCompanyId = $authUser ? $authUser->company_id : null;

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'exists:roles,name'],
            'company_id' => [$isSuperAdmin ? 'nullable' : 'nullable', 'exists:companies,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $companyId = $isSuperAdmin ? $request->company_id : $userCompanyId;

        // Verify branch belongs to the company if provided
        $branchId = $request->branch_id;
        if ($branchId && $companyId) {
            $branchExists = Branch::where('id', $branchId)->where('company_id', $companyId)->exists();
            if (!$branchExists) {
                $branchId = null;
            }
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $user->assignRole($request->role);

        if ($request->filled('permissions')) {
            $user->syncPermissions($request->permissions);
        }

        activity('user_management')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'name'        => $user->name,
                'email'       => $user->email,
                'role'        => $request->role,
                'permissions' => $request->permissions ?? [],
            ])
            ->log("Created user '{$user->name}' with role '{$request->role}'");

        return redirect()->route('users.index')->with('success', "User '{$user->name}' created successfully.");
    }

    
     // Show the form for editing the specified user and their direct permissions.
     
    public function edit(User $user)
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        $userCompanyId = $authUser ? $authUser->company_id : null;

        if (!$isSuperAdmin && $userCompanyId && $user->company_id !== $userCompanyId) {
            abort(403, 'Unauthorized access to user from another company.');
        }

        $roles = Role::all();

        $companies = Company::where('is_active', true)
            ->when(!$isSuperAdmin && $userCompanyId, function ($q) use ($userCompanyId) {
                $q->where('id', $userCompanyId);
            })
            ->get();

        $branches = Branch::where('is_active', true)
            ->when(!$isSuperAdmin && $userCompanyId, function ($q) use ($userCompanyId) {
                $q->where('company_id', $userCompanyId);
            })
            ->get();

        $userRole = $user->roles->first()?->name;

        $permissions = Permission::all()->groupBy(function ($perm) {
            return explode('.', $perm->name)[0];
        });
        $userDirectPermissions = $user->permissions->pluck('name')->toArray();

        return view('users.edit', compact('user', 'roles', 'companies', 'branches', 'userRole', 'permissions', 'userDirectPermissions', 'isSuperAdmin'));
    }

    
     // Update the specified user, role, and direct permissions in storage.
     
    public function update(Request $request, User $user)
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        $userCompanyId = $authUser ? $authUser->company_id : null;

        if (!$isSuperAdmin && $userCompanyId && $user->company_id !== $userCompanyId) {
            abort(403, 'Unauthorized access to user from another company.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', 'exists:roles,name'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'is_active' => ['nullable', 'boolean'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $companyId = $isSuperAdmin ? $request->company_id : ($user->company_id ?? $userCompanyId);

        $branchId = $request->branch_id;
        if ($branchId && $companyId) {
            $branchExists = Branch::where('id', $branchId)->where('company_id', $companyId)->exists();
            if (!$branchExists) {
                $branchId = null;
            }
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'company_id' => $companyId,
            'branch_id' => $branchId,
            'is_active' => $request->boolean('is_active'),
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);
        $user->syncRoles([$request->role]);
        $user->syncPermissions($request->permissions ?? []);

        activity('user_management')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties([
                'name'        => $user->name,
                'email'       => $user->email,
                'role'        => $request->role,
                'permissions' => $request->permissions ?? [],
            ])
            ->log("Updated user '{$user->name}' details, role, and permissions");

        return redirect()->route('users.index')->with('success', "User '{$user->name}' updated successfully.");
    }

    
     // Remove the specified user from storage.
     
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        if (!$isSuperAdmin && $authUser->company_id && $user->company_id !== $authUser->company_id) {
            abort(403, 'Unauthorized access to delete user from another company.');
        }

        $userName = $user->name;
        $user->delete();

        activity('user_management')
            ->causedBy(auth()->user())
            ->withProperties(['name' => $userName])
            ->log("Deleted user account '{$userName}'");

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    
     // Toggle the active status of a user.
     
    public function toggleStatus(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        if (!$isSuperAdmin && $authUser->company_id && $user->company_id !== $authUser->company_id) {
            abort(403, 'Unauthorized action.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $statusText = $user->is_active ? 'activated' : 'deactivated';

        activity('user_management')
            ->performedOn($user)
            ->causedBy(auth()->user())
            ->withProperties(['is_active' => $user->is_active])
            ->log("User '{$user->name}' was {$statusText}");

        return back()->with('success', "User '{$user->name}' has been {$statusText}.");
    }
}
