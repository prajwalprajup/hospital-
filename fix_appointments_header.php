<?php
$file = __DIR__ . '/resources/views/appointments/index.blade.php';
$html = file_get_contents($file);

// Replace the name part
$patternName = '/<p class="text-sm font-bold leading-tight">Dr\. Puneeth Raj Kumar<\/p>/';
$replacementName = '<p class="text-sm font-bold leading-tight whitespace-nowrap">{{ Auth::user()->name ?? \'Staff\' }}</p>';
$html = preg_replace($patternName, $replacementName, $html);

// Replace the role part
$patternRole = '/<p class="text-xs text-slate-500">Chief Registrar<\/p>/';
$replacementRole = '<p class="text-xs text-slate-500 whitespace-nowrap">{{ count(Auth::user()->roles) > 0 ? Auth::user()->roles[0]->name : \'Staff\' }}</p>';
$html = preg_replace($patternRole, $replacementRole, $html);

file_put_contents($file, $html);
echo "Header reliably replaced.\n";
