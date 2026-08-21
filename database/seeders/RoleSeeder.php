<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define permissions
        $permissions = [
            'patients.view', 'patients.create', 'patients.edit', 'patients.delete',
            'appointments.view', 'appointments.manage',
            'reports.view', 'reports.export',
            'staff.manage', 'users.manage', 'system.admin'
        ];

        foreach ($permissions as $permission) {
            \Spatie\Permission\Models\Permission::findOrCreate($permission);
        }

        // Define roles and assign permissions
        $superAdmin = \Spatie\Permission\Models\Role::findOrCreate('super_admin');
        $superAdmin->givePermissionTo($permissions);

        $doctor = \Spatie\Permission\Models\Role::findOrCreate('doctor');
        $doctor->givePermissionTo([
            'patients.view', 'patients.create', 'patients.edit',
            'appointments.view', 'appointments.manage'
        ]);

        $receptionist = \Spatie\Permission\Models\Role::findOrCreate('receptionist');
        $receptionist->givePermissionTo([
            'patients.view', 'appointments.view', 'appointments.manage'
        ]);
    }
}
