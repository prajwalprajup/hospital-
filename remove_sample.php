<?php
$file = __DIR__ . '/resources/views/auth/login.blade.php';
$content = file_get_contents($file);

// Find the start of the block
$startStr = '<!-- Sample Credentials Info -->';
$endStr = '</div>';

$pos1 = strpos($content, $startStr);
if ($pos1 !== false) {
    $pos2 = strpos($content, $endStr, $pos1);
    if ($pos2 !== false) {
        $content = substr($content, 0, $pos1) . substr($content, $pos2 + strlen($endStr));
        file_put_contents($file, $content);
        echo "Removed sample credentials.\n";
    }
}
