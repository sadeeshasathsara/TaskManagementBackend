<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Company;

class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function view(User $user, Company $company): bool
    {
        return $user->hasRole('Super Admin') ||
               ($user->can('companies.view') && $user->company_id === $company->id) ||
               ($user->hasRole('Company Admin') && $user->company_id === $company->id);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Super Admin');
    }

    public function update(User $user, Company $company): bool
    {
        return $user->hasRole('Super Admin') ||
               (($user->can('companies.edit') || $user->hasRole('Company Admin')) && $user->company_id === $company->id);
    }

    public function delete(User $user, Company $company): bool
    {
        return $user->hasRole('Super Admin') || $user->can('companies.delete');
    }
}
