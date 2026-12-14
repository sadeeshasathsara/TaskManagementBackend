<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Company::class, 'company');
    }

   
     // Display a listing of companies with statistics and search filtering.
    
    public function index(Request $request)
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $query = Company::withCount(['branches', 'users']);

        // Non-Super Admins can only see their own company
        if (!$isSuperAdmin) {
            $userCompanyId = $authUser->company_id ?? session('company_id');
            $query->where('id', $userCompanyId);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $companies = $query->latest()->paginate(15)->withQueryString();

        // Stats calculation
        $statsQuery = Company::query();
        if (!$isSuperAdmin) {
            $statsQuery->where('id', $authUser->company_id ?? session('company_id'));
        }
        $totalCompanies = (clone $statsQuery)->count();
        $activeCompanies = (clone $statsQuery)->where('is_active', true)->count();
        $inactiveCompanies = $totalCompanies - $activeCompanies;

        return view('companies.index', compact('companies', 'totalCompanies', 'activeCompanies', 'inactiveCompanies'));
    }

    
     // Show form.
    
    public function create()
    {
        return redirect()->route('companies.index');
    }

    
     // Show edit form.
    
    public function edit(Company $company)
    {
        return redirect()->route('companies.index');
    }

    // Store a newly created company.

    public function store(Request $request)
    {
        $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'code'             => ['required', 'string', 'max:50', 'unique:companies,code'],
            'email'            => ['nullable', 'email', 'max:255'],
            'phone'            => ['nullable', 'string', 'max:50'],
            'address'          => ['nullable', 'string', 'max:500'],
            'is_active'        => ['nullable', 'boolean'],
            'hrm_enabled'      => ['nullable', 'boolean'],
            'hrm_api_base_url' => ['nullable', 'string', 'max:500'],
        ]);

        $company = Company::create([
            'name'             => $request->name,
            'code'             => strtoupper(trim($request->code)),
            'email'            => $request->email,
            'phone'            => $request->phone,
            'address'          => $request->address,
            'is_active'        => $request->boolean('is_active', true),
            'hrm_enabled'      => $request->boolean('hrm_enabled', false),
            'hrm_api_base_url' => $request->filled('hrm_api_base_url') ? trim($request->hrm_api_base_url) : null,
        ]);

        activity('companies')
            ->performedOn($company)
            ->causedBy(auth()->user())
            ->withProperties([
                'name' => $company->name,
                'code' => $company->code,
            ])
            ->log("Created new company '{$company->name}' ({$company->code})");

        return redirect()->route('companies.index')->with('success', "Company '{$company->name}' created successfully.");
    }


     // Update the specified company in storage.
    
    public function update(Request $request, Company $company)
    {
        $request->validate([
            'name'             => ['required', 'string', 'max:255'],
            'code'             => ['required', 'string', 'max:50', 'unique:companies,code,' . $company->id],
            'email'            => ['nullable', 'email', 'max:255'],
            'phone'            => ['nullable', 'string', 'max:50'],
            'address'          => ['nullable', 'string', 'max:500'],
            'is_active'        => ['nullable', 'boolean'],
            'hrm_enabled'      => ['nullable', 'boolean'],
            'hrm_api_base_url' => ['nullable', 'string', 'max:500'],
        ]);

        $company->update([
            'name'             => $request->name,
            'code'             => strtoupper(trim($request->code)),
            'email'            => $request->email,
            'phone'            => $request->phone,
            'address'          => $request->address,
            'is_active'        => $request->boolean('is_active'),
            'hrm_enabled'      => $request->boolean('hrm_enabled'),
            'hrm_api_base_url' => $request->filled('hrm_api_base_url') ? trim($request->hrm_api_base_url) : null,
        ]);

        activity('companies')
            ->performedOn($company)
            ->causedBy(auth()->user())
            ->withProperties([
                'name' => $company->name,
                'code' => $company->code,
            ])
            ->log("Updated company '{$company->name}' details");

        return redirect()->route('companies.index')->with('success', "Company '{$company->name}' updated successfully.");
    }

  
     // Remove the specified company from storage.
    
    public function destroy(Company $company)
    {
        if ($company->branches()->exists()) {
            return back()->with('error', "Cannot delete company '{$company->name}' because it has {$company->branches()->count()} active branch(es) registered.");
        }

        if ($company->users()->exists()) {
            return back()->with('error', "Cannot delete company '{$company->name}' because {$company->users()->count()} user account(s) are assigned to it.");
        }

        $companyName = $company->name;

        activity('companies')
            ->causedBy(auth()->user())
            ->withProperties(['name' => $companyName])
            ->log("Deleted company '{$companyName}'");

        $company->delete();

        return redirect()->route('companies.index')->with('success', "Company '{$companyName}' deleted successfully.");
    }

   
     // Toggle the active status of a company.
     
    public function toggleStatus(Company $company)
    {
        $this->authorize('update', $company);

        $company->update(['is_active' => !$company->is_active]);

        $statusText = $company->is_active ? 'activated' : 'deactivated';

        activity('companies')
            ->performedOn($company)
            ->causedBy(auth()->user())
            ->withProperties(['is_active' => $company->is_active])
            ->log("Company '{$company->name}' was {$statusText}");

        $msg = "Company '{$company->name}' has been {$statusText}.";
        if (!$company->is_active) {
            $msg .= " All associated branches and users have been deactivated.";
        }

        return back()->with('success', $msg);
    }
}
 