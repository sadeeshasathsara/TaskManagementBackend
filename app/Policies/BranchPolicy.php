<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Branch;

class BranchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Super Admin') ||
               $user->can('branches.view') ||
               $user->hasAnyRole(['Company Admin', 'Super Admin']);
    }

    public function view(User $user, Branch $branch): bool
    {
        return $user->hasRole('Super Admin') ||
               $user->company_id === $branch->company_id;
    }

    public function create(User $user): bool
    {
        // Super Admin can create for any company Company Admin can create if they belong to a company
        return $user->hasRole('Super Admin') ||
               (($user->can('branches.create') || $user->hasRole('Company Admin')) && !empty($user->company_id));
    }

    public function update(User $user, Branch $branch): bool
    {
        return $user->hasRole('Super Admin') ||
               (($user->can('branches.edit') || $user->hasRole('Company Admin')) && $user->company_id === $branch->company_id);
    }

    public function delete(User $user, Branch $branch): bool
    {
        return $user->hasRole('Super Admin') ||
               (($user->can('branches.delete') || $user->hasRole('Company Admin')) && $user->company_id === $branch->company_id);
    }
}
