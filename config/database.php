<?php

$configFile = __DIR__ . '/database.local.php';

if (!file_exists($configFile)) {
    throw new RuntimeException('Missing database.local.php configuration.');
}

$dbConfig = require $configFile;

$dsn = sprintf(
    'pgsql:host=%s;port=%s;dbname=%s',
    $dbConfig['host'],
    $dbConfig['port'],
    $dbConfig['database']
);

try {
    $pdo = new PDO(
        $dsn,
        $dbConfig['username'],
        $dbConfig['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    error_log('Database connection failed: ' . $e->getMessage());
    throw new RuntimeException('Unable to connect to the database.');
}

return $pdo;