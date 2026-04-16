<?php
// config/db.php

$db_file = __DIR__ . '/../database.sqlite';
$dsn = 'sqlite:' . $db_file;

try {
    $pdo = new PDO($dsn);
    // Set error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create the books table if it doesn't exist
    $createTableQuery = "
    CREATE TABLE IF NOT EXISTS books (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        author TEXT NOT NULL,
        isbn TEXT,
        status TEXT NOT NULL DEFAULT 'Available',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $pdo->exec($createTableQuery);

} catch (PDOException $e) {
    // If there is an error, return a json response with the error
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Database exception: ' . $e->getMessage()]);
    exit();
}
?>
