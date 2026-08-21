<?php
try {
    $pdo = new PDO('mysql:host=localhost;port=3306', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS hms");
    echo "No password works.\n";
} catch (PDOException $e) {
    echo "No password failed: " . $e->getMessage() . "\n";
}
try {
    $pdo = new PDO('mysql:host=localhost;port=3306', 'root', 'root');
    echo "root/root works.\n";
} catch (PDOException $e) {
    echo "root/root failed: " . $e->getMessage() . "\n";
}
