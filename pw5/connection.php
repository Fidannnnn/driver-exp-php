<?php
/************************************************
 * db_connect.php
 * This file handles ONLY the PDO connection.
 * I include this in every PHP file that needs DB.
 ************************************************/

$host = "mysql-fidan.alwaysdata.net";           
$dbname = "fidan_pw2";       
$user = "fidan";             
$pass = "Alizada.06";    
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";

try {
    // new PDO gives me the connection object
    $pdo = new PDO($dsn, $user, $pass);

    // Make PDO scream if something is wrong
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // no echo here (because including many times is annoying)
    // If connection fails, it goes to catch below
} catch (PDOException $e) {
    // show error message and STOP EVERYTHING
    die("❌ PDO Connection failed: " . htmlspecialchars($e->getMessage()));
}
