<?php
$db_file = __DIR__ . '/database.sqlite';
$dsn = 'sqlite:' . $db_file;
try {
    $pdo = new PDO($dsn);
    echo "Success!";
} catch (Exception $e) {
    echo $e->getMessage();
}
