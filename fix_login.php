<?php
$file = __DIR__ . '/resources/views/auth/login.blade.php';
$content = file_get_contents($file);
$content = preg_replace('/const data = await response\.json\(\);.*?\}\);/s', '', $content);
file_put_contents($file, $content);
echo "Cleaned up login.blade.php";
