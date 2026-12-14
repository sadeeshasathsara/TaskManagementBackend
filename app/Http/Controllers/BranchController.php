<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Company;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Branch::class, 'branch');
    }

  
     // Display a listing of branches with company filtering and statistics.

    public function index(Request $request)
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        $userCompanyId = $authUser->company_id ?? session('company_id');

        $query = Branch::with('company')->withCount('users');

        // Tenant Scoping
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

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $branches = $query->latest()->paginate(15)->withQueryString();

        // Statistics
        $statsQuery = Branch::query();
        if (!$isSuperAdmin) {
            $statsQuery->where('company_id', $userCompanyId);
        }
        $totalBranches = (clone $statsQuery)->count();
        $activeBranches = (clone $statsQuery)->where('is_active', true)->count();
        $mainBranches = (clone $statsQuery)->where('is_main_branch', true)->count();

        // Companies for dropdown 
        $companies = Company::where('is_active', true)
            ->when(!$isSuperAdmin, function ($q) use ($userCompanyId) {
                $q->where('id', $userCompanyId);
            })
            ->orderBy('name')
            ->get();

        return view('branches.index', compact('branches', 'companies', 'totalBranches', 'activeBranches', 'mainBranches', 'isSuperAdmin'));
    }

    
     // Show form
     
    public function create()
    {
        return redirect()->route('branches.index');
    }

    // Show edit form

    public function edit(Branch $branch)
    {
        return redirect()->route('branches.index');
    }

    // Store a newly created branch in storage.
    
    public function store(Request $request)
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $request->validate([
            'company_id'     => [$isSuperAdmin ? 'required' : 'nullable', 'exists:companies,id'],
            'name'           => ['required', 'string', 'max:255'],
            'branch_code'    => ['required', 'string', 'max:50'],
            'phone'          => ['nullable', 'string', 'max:50'],
            'address'        => ['nullable', 'string', 'max:500'],
            'is_main_branch' => ['nullable', 'boolean'],
            'is_active'      => ['nullable', 'boolean'],
        ]);

        // Auto-assign company_id for Company Admins
        $companyId = $isSuperAdmin ? $request->company_id : ($authUser->company_id ?? session('company_id'));

        if (empty($companyId)) {
            return back()->with('error', 'Company assignment is required to create a branch.');
        }

        $isMainBranch = $request->boolean('is_main_branch');

        // If marked as main branch, reset other main branches in the same company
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

        activity('branches')
            ->performedOn($branch)
            ->causedBy(auth()->user())
            ->withProperties([
                'name'        => $branch->name,
                'branch_code' => $branch->branch_code,
                'company_id'  => $branch->company_id,
            ])
            ->log("Created branch '{$branch->name}' ({$branch->branch_code})");

        return redirect()->route('branches.index')->with('success', "Branch '{$branch->name}' created successfully.");
    }

    
     // Update the specified branch in storage.

    public function update(Request $request, Branch $branch)
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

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
            'is_active'      => $request->boolean('is_active'),
        ]);

        activity('branches')
            ->performedOn($branch)
            ->causedBy(auth()->user())
            ->withProperties([
                'name'        => $branch->name,
                'branch_code' => $branch->branch_code,
            ])
            ->log("Updated branch '{$branch->name}' details");

        return redirect()->route('branches.index')->with('success', "Branch '{$branch->name}' updated successfully.");
    }

    
     // Remove the specified branch from storage.
    public function destroy(Branch $branch)
    {
        if ($branch->users()->exists()) {
            return back()->with('error', "Cannot delete branch '{$branch->name}' because {$branch->users()->count()} user account(s) are assigned to it.");
        }

        $branchName = $branch->name;

        activity('branches')
            ->causedBy(auth()->user())
            ->withProperties(['name' => $branchName])
            ->log("Deleted branch '{$branchName}'");

        $branch->delete();

        return redirect()->route('branches.index')->with('success', "Branch '{$branchName}' deleted successfully.");
    }


     // Toggle the active status of a branch.
    
    public function toggleStatus(Branch $branch)
    {
        $this->authorize('update', $branch);

        $branch->update(['is_active' => !$branch->is_active]);

        $statusText = $branch->is_active ? 'activated' : 'deactivated';

        activity('branches')
            ->performedOn($branch)
            ->causedBy(auth()->user())
            ->withProperties(['is_active' => $branch->is_active])
            ->log("Branch '{$branch->name}' was {$statusText}");

        return back()->with('success', "Branch '{$branch->name}' has been {$statusText}.");
    }


     // Get active branches for a given company.
    
    public function getByCompany($companyId = null)
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $targetCompanyId = $isSuperAdmin ? $companyId : ($authUser->company_id ?? session('company_id'));

        $query = Branch::where('is_active', true)->orderBy('name');

        if ($targetCompanyId) {
            $query->where('company_id', $targetCompanyId);
        }

        $branches = $query->get(['id', 'name', 'branch_code', 'company_id', 'is_main_branch']);

        return response()->json($branches);
    }
}
