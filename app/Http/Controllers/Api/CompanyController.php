<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    // Display a listing of companies.
     
    public function index(Request $request)
    {
        $authUser = $request->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');

        $query = Company::withCount(['branches', 'users']);

        if (!$isSuperAdmin) {
            $userCompanyId = $authUser ? $authUser->company_id : null;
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

        if ($request->has('is_active') && $request->is_active !== null && $request->is_active !== '') {
            $query->where('is_active', filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN));
        }

        $perPage = min((int) $request->input('per_page', 15), 100);
        $companies = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Companies retrieved successfully',
            'data'    => $companies->items(),
            'pagination' => [
                'current_page' => $companies->currentPage(),
                'per_page'     => $companies->perPage(),
                'total'        => $companies->total(),
                'last_page'    => $companies->lastPage(),
            ],
        ]);
    }

    
     // Store a newly created company.
    
    public function store(Request $request)
    {
        $this->authorize('create', Company::class);

        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'code'      => ['required', 'string', 'max:50', 'unique:companies,code'],
            'email'     => ['nullable', 'email', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:50'],
            'address'   => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $company = Company::create([
            'name'      => $request->name,
            'code'      => strtoupper(trim($request->code)),
            'email'     => $request->email,
            'phone'     => $request->phone,
            'address'   => $request->address,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $company->loadCount(['branches', 'users']);

        return response()->json([
            'success' => true,
            'message' => 'Company created successfully',
            'data'    => $company,
        ], 201);
    }

  
     // Display the specified company.
    
    public function show(Company $company)
    {
        $this->authorize('view', $company);

        $company->loadCount(['branches', 'users'])->load(['branches' => function ($q) {
            $q->where('is_active', true);
        }]);

        return response()->json([
            'success' => true,
            'data'    => $company,
        ]);
    }

    
     // Update the specified company.
    
    public function update(Request $request, Company $company)
    {
        $this->authorize('update', $company);

        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'code'      => ['required', 'string', 'max:50', 'unique:companies,code,' . $company->id],
            'email'     => ['nullable', 'email', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:50'],
            'address'   => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $company->update([
            'name'      => $request->name,
            'code'      => strtoupper(trim($request->code)),
            'email'     => $request->email,
            'phone'     => $request->phone,
            'address'   => $request->address,
            'is_active' => $request->boolean('is_active', true),
        ]);

        $company->loadCount(['branches', 'users']);

        return response()->json([
            'success' => true,
            'message' => 'Company updated successfully',
            'data'    => $company,
        ]);
    }


     // Remove the specified company.
     
    public function destroy(Company $company)
    {
        $this->authorize('delete', $company);

        if ($company->branches()->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete company '{$company->name}' because branches are assigned to it.",
            ], 422);
        }

        if ($company->users()->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete company '{$company->name}' because user accounts are assigned to it.",
            ], 422);
        }

        $company->delete();

        return response()->json([
            'success' => true,
            'message' => 'Company deleted successfully.',
        ]);
    }

  
     // Toggle status.
    
    public function toggleStatus(Company $company)
    {
        $this->authorize('update', $company);

        $company->update(['is_active' => !$company->is_active]);

        $statusText = $company->is_active ? 'activated' : 'deactivated';

        return response()->json([
            'success'   => true,
            'is_active' => (bool) $company->is_active,
            'message'   => "Company '{$company->name}' has been {$statusText}.",
        ]);
    }
}
