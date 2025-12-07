<?php
// connection.php

$host = 'mysql-fidan.alwaysdata.net';            // on AlwaysData you will change this
$db   = 'fidan_hwpjdb';         // your DB name from the screenshot
$user = 'fidan';         // <-- change
$pass = 'Alizada.06';     // <-- change

$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}
