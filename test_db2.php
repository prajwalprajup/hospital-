<?php
function tryConnection($host, $port, $user, $pass) {
    try {
        $pdo = new PDO("mysql:host=$host;port=$port", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Create database
        $pdo->exec("CREATE DATABASE IF NOT EXISTS hms");
        echo "Success with pass: " . ($pass === '' ? 'empty' : $pass) . "\n";
        return true;
    } catch (PDOException $e) {
        echo "Failed with pass: " . ($pass === '' ? 'empty' : $pass) . " - " . $e->getMessage() . "\n";
        return false;
    }
}

$passwords = ["", "Praju2534##@"];
foreach ($passwords as $p) {
    if (tryConnection('127.0.0.1', 3307, 'root', $p)) {
        break;
    }
}
