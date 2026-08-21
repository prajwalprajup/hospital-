<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $pdo = \Illuminate\Support\Facades\DB::connection()->getPdo();
    echo "Laravel connected successfully!\n";
} catch (\Exception $e) {
    echo "Laravel connection failed:\n";
    echo $e->getMessage() . "\n";
}
