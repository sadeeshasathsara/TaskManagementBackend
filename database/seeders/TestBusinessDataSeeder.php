<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestBusinessDataSeeder extends Seeder
{
    // Seed test company, branches, supervisor, and 10 employees per branch
    public function run(): void
    {
        $this->call(TaskManagementSeeder::class);

        $company = Company::firstOrCreate(
            ['code' => 'ACME'],
            [
                'name'      => 'ACME Service PVT LTD',
                'email'     => 'info@acme.com',
                'phone'     => '0712345621',
                'address'   => '123, Business Avenue, Colombo',
                'is_active' => true,
            ]
        );

        $colomboBranch = Branch::firstOrCreate(
            ['company_id' => $company->id, 'branch_code' => 'BR-COL'],
            [
                'name'           => 'Colombo Central Branch',
                'phone'          => '0712563840',
                'address'        => '45 Main Street, Colombo',
                'is_main_branch' => true,
                'is_active'      => true,
            ]
        );

        $matharaBranch = Branch::firstOrCreate(
            ['company_id' => $company->id, 'branch_code' => 'BR-MAR'],
            [
                'name'           => 'Mathara Branch',
                'phone'          => '0716394639',
                'address'        => '45 Katukola Street, Mathara',
                'is_main_branch' => false,
                'is_active'      => true,
            ]
        );

        $supervisor = User::firstOrCreate(
            ['email' => 'sarath@acme.com'],
            [
                'name'       => 'Sarath Labugama',
                'password'   => Hash::make('Password@123'),
                'company_id' => $company->id,
                'branch_id'  => $colomboBranch->id,
                'is_active'  => true,
            ]
        );
        $supervisor->syncRoles(['Supervisor']);

        $colomboEmployees = [
            ['name' => 'Kasun Perera', 'email' => 'kasun.perera@acme.com'],
            ['name' => 'Nimali Fernando', 'email' => 'nimali.fernando@acme.com'],
            ['name' => 'Tharindu Silva', 'email' => 'tharindu.silva@acme.com'],
            ['name' => 'Dilshan Jayawardena', 'email' => 'dilshan.j@acme.com'],
            ['name' => 'Sachini Wickramasinghe', 'email' => 'sachini.w@acme.com'],
            ['name' => 'Ravindu Bandara', 'email' => 'ravindu.b@acme.com'],
            ['name' => 'Chathura Gunasekara', 'email' => 'chathura.g@acme.com'],
            ['name' => 'Malsha Ratnayake', 'email' => 'malsha.r@acme.com'],
            ['name' => 'Isuru Senanayake', 'email' => 'isuru.s@acme.com'],
            ['name' => 'Dinithi Rajapaksa', 'email' => 'dinithi.r@acme.com'],
        ];

        foreach ($colomboEmployees as $emp) {
            $user = User::firstOrCreate(
                ['email' => $emp['email']],
                [
                    'name'       => $emp['name'],
                    'password'   => Hash::make('Password@123'),
                    'company_id' => $company->id,
                    'branch_id'  => $colomboBranch->id,
                    'is_active'  => true,
                ]
            );
            $user->syncRoles(['Employee']);
        }

        $matharaEmployees = [
            ['name' => 'Nuwan Jayasinghe', 'email' => 'nuwan.j@acme.com'],
            ['name' => 'Hasini Wijesinghe', 'email' => 'hasini.w@acme.com'],
            ['name' => 'Dinesh Kumara', 'email' => 'dinesh.k@acme.com'],
            ['name' => 'Amaya De Silva', 'email' => 'amaya.d@acme.com'],
            ['name' => 'Pradeep Liyanage', 'email' => 'pradeep.l@acme.com'],
            ['name' => 'Sanduni Amarasinghe', 'email' => 'sanduni.a@acme.com'],
            ['name' => 'Lahiru Madushanka', 'email' => 'lahiru.m@acme.com'],
            ['name' => 'Thilini Herath', 'email' => 'thilini.h@acme.com'],
            ['name' => 'Gayan Karunaratne', 'email' => 'gayan.k@acme.com'],
            ['name' => 'Pavithra Samarasinghe', 'email' => 'pavithra.s@acme.com'],
        ];

        foreach ($matharaEmployees as $emp) {
            $user = User::firstOrCreate(
                ['email' => $emp['email']],
                [
                    'name'       => $emp['name'],
                    'password'   => Hash::make('Password@123'),
                    'company_id' => $company->id,
                    'branch_id'  => $matharaBranch->id,
                    'is_active'  => true,
                ]
            );
            $user->syncRoles(['Employee']);
        }
    }
}
