<?php
$file = __DIR__ . '/resources/views/dashboard.blade.php';
$html = file_get_contents($file);

// 1. Total Patients
$html = str_replace(
    '<p class="text-2xl font-bold text-slate-900 dark:text-slate-100">128</p>',
    '<p class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $totalPatients }}</p>',
    $html
);

// 2. Appointments Today
$html = str_replace(
    '<p class="text-2xl font-bold text-slate-900 dark:text-slate-100 mt-1">42</p>',
    '<p class="text-2xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ $todayAppointments }}</p>',
    $html
);

// 3. Available Beds
$html = str_replace(
    '<p class="text-2xl font-bold text-slate-900 dark:text-slate-100">15/50</p>',
    '<p class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $availableBeds }}/50</p>',
    $html
);

// 4. Doctors Online
$html = preg_replace(
    '/<p class="text-2xl font-bold text-slate-900 dark:text-slate-100 leading-tight">\s*24\s*<\/p>/sm',
    '<p class="text-2xl font-bold text-slate-900 dark:text-slate-100 leading-tight">{{ $doctorsOnline }}</p>',
    $html
);

// 5. Active Emergencies
$html = preg_replace(
    '/<p class="text-2xl font-bold text-slate-900 dark:text-slate-100 leading-tight">\s*3\s*<\/p>/sm',
    '<p class="text-2xl font-bold text-slate-900 dark:text-slate-100 leading-tight">{{ $activeEmergencies }}</p>',
    $html
);

file_put_contents($file, $html);
echo "Dashboard variables injected.\n";
