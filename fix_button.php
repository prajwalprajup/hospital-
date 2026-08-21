<?php
$file = __DIR__ . '/resources/views/patients/index.blade.php';
$html = file_get_contents($file);

// Find the button using preg_replace to handle arbitrary whitespace
$pattern = '/<button class="bg-[^>]+>.*?person_add.*?New Patient.*?<\/button>/s';
$replacement = '<a href="{{ route(\'patients.create\') }}" class="bg-primary hover:bg-primary/90 text-white px-4 py-2 rounded text-sm font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-[18px]">person_add</span>
    New Patient
</a>';

$html = preg_replace($pattern, $replacement, $html);
file_put_contents($file, $html);
echo "Button Fixed.\n";
