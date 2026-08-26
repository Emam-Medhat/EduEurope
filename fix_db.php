<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;port=3306', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Dropping database edugate_db..." . PHP_EOL;
    $pdo->exec("DROP DATABASE IF EXISTS `edugate_db`");
    echo "Done." . PHP_EOL;

    echo "Creating database edugate_db..." . PHP_EOL;
    $pdo->exec("CREATE DATABASE `edugate_db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "Done." . PHP_EOL;

    echo "All good! Database recreated clean." . PHP_EOL;
} catch (Exception $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}
