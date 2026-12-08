<?php

$baseDir = __DIR__;
$dbPath = $baseDir . '/boutique.db';

if (!is_dir($baseDir)) {
    mkdir($baseDir, 0775, true);
}

$pdo = new PDO('sqlite:' . $dbPath, null, null, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
$pdo->exec('PRAGMA foreign_keys = ON;');

$schemaPath = $baseDir . '/schema.sql';
$seedPath = $baseDir . '/seed.sql';

$pdo->exec(file_get_contents($schemaPath));
if (file_exists($seedPath)) {
    $pdo->exec(file_get_contents($seedPath));
}

echo "Base SQLite créée et initialisée : " . $dbPath . PHP_EOL;