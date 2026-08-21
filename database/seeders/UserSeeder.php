<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = \App\Models\User::updateOrCreate(
            ['email' => 'admin@hms.com'],
            ['name' => 'Super Admin', 'password' => bcrypt('password')]
        );
        $admin->syncRoles(['super_admin']);

        $doctor = \App\Models\User::updateOrCreate(
            ['email' => 'doctor@hms.com'],
            ['name' => 'Dr. John Doe', 'password' => bcrypt('password')]
        );
        $doctor->syncRoles(['doctor']);

        $receptionist = \App\Models\User::updateOrCreate(
            ['email' => 'reception@hms.com'],
            ['name' => 'Jane Smith', 'password' => bcrypt('password')]
        );
        $receptionist->syncRoles(['receptionist']);
    }
}
