<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use Illuminate\Http\Request;

class BranchController extends Controller
{
   
     // Display a listing of branches.
    
    public function index(Request $request)
    {
        $authUser = $request->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        $userCompanyId = $authUser ? $authUser->company_id : null;

        $query = Branch::with('company')->withCount('users');

        if (!$isSuperAdmin) {
            $query->where('company_id', $userCompanyId);
        } elseif ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('branch_code', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($request->has('is_active') && $request->is_active !== null && $request->is_active !== '') {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        $perPage = min((int) $request->input('per_page', 15), 100);
        $branches = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Branches retrieved successfully',
            'data'    => $branches->items(),
            'pagination' => [
                'current_page' => $branches->currentPage(),
                'per_page'     => $branches->perPage(),
                'total'        => $branches->total(),
                'last_page'    => $branches->lastPage(),
            ],
        ]);
    }

    
     // Store a newly created branch.
     
    public function store(Request $request)
    {
        $authUser = $request->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $this->authorize('create', Branch::class);

        $request->validate([
            'company_id'     => [$isSuperAdmin ? 'required' : 'nullable', 'exists:companies,id'],
            'name'           => ['required', 'string', 'max:255'],
            'branch_code'    => ['required', 'string', 'max:50'],
            'phone'          => ['nullable', 'string', 'max:50'],
            'address'        => ['nullable', 'string', 'max:500'],
            'is_main_branch' => ['nullable', 'boolean'],
            'is_active'      => ['nullable', 'boolean'],
        ]);

        $companyId = $isSuperAdmin ? $request->company_id : ($authUser->company_id ?? null);

        if (empty($companyId)) {
            return response()->json([
                'success' => false,
                'message' => 'Company assignment is required to create a branch.',
            ], 422);
        }

        $isMainBranch = $request->boolean('is_main_branch');
        if ($isMainBranch) {
            Branch::where('company_id', $companyId)->update(['is_main_branch' => false]);
        }

        $branch = Branch::create([
            'company_id'     => $companyId,
            'name'           => $request->name,
            'branch_code'    => strtoupper(trim($request->branch_code)),
            'phone'          => $request->phone,
            'address'        => $request->address,
            'is_main_branch' => $isMainBranch,
            'is_active'      => $request->boolean('is_active', true),
        ]);

        $branch->load('company')->loadCount('users');

        return response()->json([
            'success' => true,
            'message' => 'Branch created successfully',
            'data'    => $branch,
        ], 201);
    }

  
     // Display the specified branch.
     
    public function show(Branch $branch)
    {
        $this->authorize('view', $branch);

        $branch->load('company')->loadCount('users');

        return response()->json([
            'success' => true,
            'data'    => $branch,
        ]);
    }

    // Update the specified branch.
     
    public function update(Request $request, Branch $branch)
    {
        $authUser = $request->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $this->authorize('update', $branch);

        $request->validate([
            'company_id'     => [$isSuperAdmin ? 'required' : 'nullable', 'exists:companies,id'],
            'name'           => ['required', 'string', 'max:255'],
            'branch_code'    => ['required', 'string', 'max:50'],
            'phone'          => ['nullable', 'string', 'max:50'],
            'address'        => ['nullable', 'string', 'max:500'],
            'is_main_branch' => ['nullable', 'boolean'],
            'is_active'      => ['nullable', 'boolean'],
        ]);

        $companyId = $isSuperAdmin 
            ? ($request->filled('company_id') ? $request->company_id : $branch->company_id)
            : $branch->company_id;

        $isMainBranch = $request->boolean('is_main_branch');
        if ($isMainBranch) {
            Branch::where('company_id', $companyId)
                ->where('id', '!=', $branch->id)
                ->update(['is_main_branch' => false]);
        }

        $branch->update([
            'company_id'     => $companyId,
            'name'           => $request->name,
            'branch_code'    => strtoupper(trim($request->branch_code)),
            'phone'          => $request->phone,
            'address'        => $request->address,
            'is_main_branch' => $isMainBranch,
            'is_active'      => $request->boolean('is_active', true),
        ]);

        $branch->load('company')->loadCount('users');

        return response()->json([
            'success' => true,
            'message' => 'Branch updated successfully',
            'data'    => $branch,
        ]);
    }

 
     // Remove the specified branch.
    
    public function destroy(Branch $branch)
    {
        $this->authorize('delete', $branch);

        if ($branch->users()->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete branch '{$branch->name}' because user accounts are assigned to it.",
            ], 422);
        }

        $branch->delete();

        return response()->json([
            'success' => true,
            'message' => 'Branch deleted successfully.',
        ]);
    }

  
     // Toggle branch active status.
     
    public function toggleStatus(Branch $branch)
    {
        $this->authorize('update', $branch);

        $branch->update(['is_active' => !$branch->is_active]);

        $statusText = $branch->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'success'   => true,
            'is_active' => (bool) $branch->is_active,
            'message'   => "Branch '{$branch->name}' has been {$statusText}.",
        ]);
    }


     // Return active branches for a company.
    
    public function getByCompany(Request $request, $companyId = null)
    {
        $authUser = $request->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $targetCompanyId = $isSuperAdmin ? $companyId : ($authUser ? $authUser->company_id : null);

        $query = Branch::where('is_active', true)->orderBy('name');

        if ($targetCompanyId) {
            $query->where('company_id', $targetCompanyId);
        }

        $branches = $query->get(['id', 'name', 'branch_code', 'company_id', 'is_main_branch']);

        return response()->json([
            'success' => true,
            'data'    => $branches,
        ]);
    }
}
