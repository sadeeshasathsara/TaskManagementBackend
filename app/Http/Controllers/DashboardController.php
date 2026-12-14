<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Company;
use App\Models\User;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DashboardController extends Controller
{
    public function index()
    {
        $authUser = auth()->user();
        $isSuperAdmin = $authUser && $authUser->hasRole('Super Admin');
        $companyId = $authUser?->company_id;

        $usersQuery = User::query();
        $branchesQuery = Branch::query();

        if (! $isSuperAdmin && $companyId) {
            $usersQuery->where('company_id', $companyId);
            $branchesQuery->where('company_id', $companyId);
        }

        $stats = [
            'total_users'       => (clone $usersQuery)->count(),
            'active_users'      => (clone $usersQuery)->where('is_active', true)->count(),
            'total_companies'   => $isSuperAdmin ? Company::count() : ($companyId ? 1 : 0),
            'total_branches'    => (clone $branchesQuery)->count(),
            'total_roles'       => Role::count(),
            'total_permissions' => Permission::count(),
        ];

        $recentActivities = Activity::with('causer')
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard', compact('stats', 'recentActivities', 'isSuperAdmin'));
    }
}
