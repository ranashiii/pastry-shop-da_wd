<?php
$c = require __DIR__ . '/config.php';

try {
    $pdo = new PDO(
        "pgsql:host={$c['host']};port={$c['port']};dbname={$c['db']};sslmode=require",
        $c['user'],
        $c['pass'],
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    //error_log($e->getMessage());    
    echo $e->getMessage();  // temporary, remove after fixing

    exit('Database connection failed.');
}