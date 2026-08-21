<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'Cardiology',          'description' => 'Heart and cardiovascular system'],
            ['name' => 'Neurology',            'description' => 'Brain, spinal cord and nervous system'],
            ['name' => 'Orthopedics',          'description' => 'Bones, joints, muscles and ligaments'],
            ['name' => 'Pediatrics',           'description' => 'Medical care for infants, children and adolescents'],
            ['name' => 'Gynecology',           'description' => "Women's reproductive health"],
            ['name' => 'Dermatology',          'description' => 'Skin, hair and nails'],
            ['name' => 'Ophthalmology',        'description' => 'Eyes and vision'],
            ['name' => 'ENT',                  'description' => 'Ear, Nose and Throat'],
            ['name' => 'Oncology',             'description' => 'Cancer diagnosis and treatment'],
            ['name' => 'Psychiatry',           'description' => 'Mental health and behavioral disorders'],
            ['name' => 'Radiology',            'description' => 'Medical imaging and diagnostics'],
            ['name' => 'Emergency Medicine',   'description' => 'Acute illness and injury'],
            ['name' => 'General Surgery',      'description' => 'Surgical procedures for various conditions'],
            ['name' => 'Internal Medicine',    'description' => 'Adult diseases and preventive care'],
            ['name' => 'Urology',              'description' => 'Urinary tract and male reproductive system'],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(['name' => $dept['name']], $dept);
        }
    }
}
