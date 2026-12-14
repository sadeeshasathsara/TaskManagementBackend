<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class TaskManagementSeeder extends Seeder
{
    // Seed baseline roles and permissions for tasks
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $taskPermissions = [
            'tasks.view',
            'tasks.create',
            'tasks.edit',
            'tasks.delete',
        ];

        foreach ($taskPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdminRole = Role::where('name', 'Super Admin')
            ->where('guard_name', 'web')
            ->first();
        if ($superAdminRole) {
            $superAdminRole->givePermissionTo($taskPermissions);
        }

        $companyAdminRole = Role::where('name', 'Company Admin')
            ->where('guard_name', 'web')
            ->first();
        if ($companyAdminRole) {
            $companyAdminRole->givePermissionTo($taskPermissions);
        }

        $supervisorRole = Role::firstOrCreate([
            'name'       => 'Supervisor',
            'guard_name' => 'web',
        ]);
        $supervisorRole->syncPermissions(array_merge($taskPermissions, ['users.view']));

        Role::firstOrCreate([
            'name'       => 'Employee',
            'guard_name' => 'web',
        ]);
    }
}
