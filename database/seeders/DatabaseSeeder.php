<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed a fresh User Management starter database.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = [
            'users.view', 'users.create', 'users.edit', 'users.delete',
            'companies.view', 'companies.create', 'companies.edit', 'companies.delete',
            'branches.view', 'branches.create', 'branches.edit', 'branches.delete',
            'roles.view', 'roles.create', 'roles.edit', 'roles.delete',
            'permissions.view', 'permissions.create', 'permissions.delete',
            'activity_log.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $superAdminRole->syncPermissions(Permission::all());

        $companyAdminRole = Role::firstOrCreate(['name' => 'Company Admin', 'guard_name' => 'web']);
        $companyAdminRole->syncPermissions([
            'users.view', 'users.create', 'users.edit', 'users.delete',
            'branches.view', 'branches.create', 'branches.edit', 'branches.delete',
            'roles.view', 'permissions.view', 'activity_log.view',
        ]);

        Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'Branch Manager', 'guard_name' => 'web']);

        $company = Company::firstOrCreate(
            ['code' => 'MAIN'],
            [
                'name'      => 'Head Office',
                'email'     => 'admin@example.com',
                'is_active' => true,
            ]
        );

        $branch = Branch::firstOrCreate(
            ['company_id' => $company->id, 'branch_code' => 'HQ'],
            [
                'name'           => 'Main Branch',
                'is_main_branch' => true,
                'is_active'      => true,
            ]
        );

        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name'       => 'Super Admin',
                'password'   => Hash::make('Password@123'),
                'company_id' => $company->id,
                'branch_id'  => $branch->id,
                'is_active'  => true,
            ]
        );
        $superAdmin->syncRoles(['Super Admin']);
    }
}
