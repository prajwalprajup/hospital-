<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    echo "Patient count: " . \App\Models\Patient::count() . "\n";
    
    // Simulate what the form does
    $data = [
        'first_name' => 'Test',
        'last_name' => 'User',
        'date_of_birth' => '1990-01-01',
        'gender' => 'Male',
        'patient_code' => 'PAT-2026-9999',
        'status' => 'active'
    ];
    
    $p = \App\Models\Patient::create($data);
    echo "Successfully created test patient ID: " . $p->id . "\n";
} catch (\Exception $e) {
    echo "ERROR OCCURRED: " . $e->getMessage() . "\n";
}
