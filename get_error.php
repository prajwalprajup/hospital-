<?php
$logFile = __DIR__ . '/storage/logs/laravel.log';
if (!file_exists($logFile)) {
    die("Log file not found");
}
$content = file_get_contents($logFile);
$errors = explode('[2026-', $content);
$lastError = '[2026-' . array_pop($errors);
echo mb_strimwidth($lastError, 0, 1500, '...');
