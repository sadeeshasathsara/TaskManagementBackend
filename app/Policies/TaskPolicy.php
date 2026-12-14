<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('Super Admin') ||
               $user->can('tasks.view') ||
               $user->hasAnyRole(['Supervisor', 'Company Admin']);
    }

    public function view(User $user, Task $task): bool
    {
        return $user->hasRole('Super Admin') ||
               (($user->can('tasks.view') || $user->hasAnyRole(['Supervisor', 'Company Admin']))
                   && $user->company_id === $task->company_id);
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Super Admin') ||
               (($user->can('tasks.create') || $user->hasAnyRole(['Supervisor', 'Company Admin']))
                   && ! empty($user->company_id));
    }

    public function update(User $user, Task $task): bool
    {
        return $user->hasRole('Super Admin') ||
               (($user->can('tasks.edit') || $user->hasAnyRole(['Supervisor', 'Company Admin']))
                   && $user->company_id === $task->company_id);
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->hasRole('Super Admin') ||
               (($user->can('tasks.delete') || $user->hasAnyRole(['Supervisor', 'Company Admin']))
                   && $user->company_id === $task->company_id);
    }
}
