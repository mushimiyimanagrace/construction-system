<?php
$dsn = 'mysql:host=127.0.0.1;port=3306;charset=utf8mb4';
try {
    $pdo = new PDO($dsn, 'root', '');
    $pdo->exec('CREATE DATABASE IF NOT EXISTS construction_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    echo "OK\n";
} catch (PDOException $e) {
    echo 'ERROR: ' . $e->getMessage() . "\n";
}
