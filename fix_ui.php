<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// 1. Seed Departments if missing
if (\App\Models\Department::count() === 0) {
    \App\Models\Department::insert([
        ['name' => 'Cardiology', 'description' => 'Heart and blood vessels', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Pediatrics', 'description' => 'Child health', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Neurology', 'description' => 'Brain and nervous system', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Orthopedics', 'description' => 'Bones and muscles', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'General Surgery', 'description' => 'General surgery', 'created_at' => now(), 'updated_at' => now()],
    ]);
    echo "Departments seeded.\\n";
}

// 2. Fix Header in Appointments
$apptFile = __DIR__ . '/resources/views/appointments/index.blade.php';
$html = file_get_contents($apptFile);

$staticHeader = '<div class="text-right hidden sm:block">
<p class="text-sm font-bold leading-tight">Dr. Puneeth Raj Kumar</p>
<p class="text-xs text-slate-500">Chief Registrar</p>
</div>';

$dynamicHeader = '<div class="text-right hidden sm:block">
<p class="text-sm font-bold leading-tight whitespace-nowrap">{{ Auth::user()->name ?? \'Staff\' }}</p>
<p class="text-xs text-slate-500 whitespace-nowrap">{{ count(Auth::user()->roles) > 0 ? Auth::user()->roles[0]->name : \'\' }}</p>
</div>';

$html = str_replace($staticHeader, $dynamicHeader, $html);
file_put_contents($apptFile, $html);
echo "Appointments header fixed.\\n";

// 3. Fix New Patient button in Patients directory
$patientsFile = __DIR__ . '/resources/views/patients/index.blade.php';
$html = file_get_contents($patientsFile);

$staticButton = '<button class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded text-sm font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">person_add</span>
                        New Patient
                    </button>';

$dynamicButton = '<a href="{{ route(\'patients.create\') }}" class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded text-sm font-bold flex items-center gap-2 transition-colors">
<span class="material-symbols-outlined text-[18px]">person_add</span>
                        New Patient
                    </a>';

$html = str_replace($staticButton, $dynamicButton, $html);
file_put_contents($patientsFile, $html);
echo "New Patient button fixed.\\n";
