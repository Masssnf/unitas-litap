<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();

        // DAFTAR ROLE
        $roles = [
            'Super Admin',
            'Admin LPPM',
            'Dosen',
            'Reviewer',
            'Pimpinan',
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate([
                'name' => $role,
                'guard_name' => 'web',
            ]);
        }

        // DAFTAR PERMISSION
        $permissions = [
            'dashboard.view',

            // Manajemen pengguna
            'users.view',
            'users.create',
            'users.update',
            'users.delete',

            // Master data
            'master-data.view',
            'master-data.manage',

            // Periode dan skema
            'periods.view',
            'periods.manage',
            'schemes.view',
            'schemes.manage',

            // Proposal
            'proposals.create',
            'proposals.view-own',
            'proposals.view-all',
            'proposals.update-own',
            'proposals.submit',
            'proposals.verify',
            'proposals.assign-reviewer',
            'proposals.review',
            'proposals.approve',

            // Pelaksanaan dan laporan
            'reports.submit',
            'reports.view',
            'reports.verify',
            'reports.monitor',
            'reports.review',

            // Luaran
            'outputs.submit',
            'outputs.verify',

            // Pengaturan
            'settings.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        // SUPER ADMIN: SEMUA PERMISSION
        $superAdmin = Role::findByName('Super Admin');

        $superAdmin->syncPermissions(
            Permission::all()
        );

        // ADMIN LPPM
        Role::findByName('Admin LPPM')
            ->syncPermissions([
                'dashboard.view',
                'users.view',
                'master-data.view',
                'master-data.manage',
                'periods.view',
                'periods.manage',
                'schemes.view',
                'schemes.manage',
                'proposals.view-all',
                'proposals.verify',
                'proposals.assign-reviewer',
                'reports.view',
                'reports.verify',
                'reports.monitor',
                'outputs.verify',
            ]);

        // DOSEN
        Role::findByName('Dosen')
            ->syncPermissions([
                'dashboard.view',
                'proposals.create',
                'proposals.view-own',
                'proposals.update-own',
                'proposals.submit',
                'reports.submit',
                'outputs.submit',
            ]);

        // REVIEWER
        Role::findByName('Reviewer')
            ->syncPermissions([
                'dashboard.view',
                'proposals.view-all',
                'proposals.review',
                'reports.view',
                'reports.review',
            ]);

        // PIMPINAN
        Role::findByName('Pimpinan')
            ->syncPermissions([
                'dashboard.view',
                'proposals.view-all',
                'proposals.approve',
                'reports.view',
                'reports.monitor',
                'outputs.verify',
            ]);

        // MEMBUAT AKUN SUPER ADMIN
        $superAdminUser = User::firstOrCreate(
            [
                'email' => env(
                    'SUPERADMIN_EMAIL',
                    'superadmin@unitas.ac.id'
                ),
            ],
            [
                'name' => env(
                    'SUPERADMIN_NAME',
                    'Super Administrator'
                ),
                'password' => Hash::make(
                    env(
                        'SUPERADMIN_PASSWORD',
                        'GantiPassword123!'
                    )
                ),
                'email_verified_at' => now(),
            ]
        );

        // MEMBERIKAN ROLE SUPER ADMIN
        $superAdminUser->syncRoles([
            'Super Admin',
        ]);

        app(PermissionRegistrar::class)
            ->forgetCachedPermissions();
    }
}