<?php

try {
    $pdo = require __DIR__ . '/../config/database.php';

    echo "\n====================================\n";
    echo "       RUPEETRACK DATABASE TEST\n";
    echo "====================================\n";

    echo "Connection: SUCCESS\n";

    $result = $pdo->query(
        'SELECT current_database() AS database_name'
    );

    $database = $result->fetch();

    echo "Database: " . $database['database_name'] . "\n";
    echo "PostgreSQL connection is working!\n";

} catch (Throwable $e) {
    echo "\nConnection: FAILED\n";
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}