<?php

$file = __DIR__ . '/resources/views/appointments/index.blade.php';
$html = file_get_contents($file);

// The links in 1.Templates/appointment.html were /patient and /appointment
$html = str_replace('href="/patient"', 'href="{{ route(\'patients.index\') }}"', $html);
$html = str_replace('href="/appointment"', 'href="{{ route(\'appointments.index\') }}"', $html);
// Check for maindashboard.html just in case, or /dashboard
$html = str_replace('href="/dashboard"', 'href="{{ route(\'dashboard\') }}"', $html);
$html = str_replace('href="maindashboard.html"', 'href="{{ route(\'dashboard\') }}"', $html);
$html = str_replace('href="dashboard.html"', 'href="{{ route(\'dashboard\') }}"', $html);

file_put_contents($file, $html);
echo "Sidebar navigation in appointments fixed.\\n";
