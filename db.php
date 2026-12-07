<?php
/**
 * db.php - single place for the database connection (PDO).
 * Every page does: require_once 'db.php';  and then uses $pdo.
 */

$dbHost = 'localhost';
$dbName = 'library_inventory';
$dbUser = 'root';   // XAMPP default
$dbPass = '';       // XAMPP default (empty)

$dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw errors as exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // rows as associative arrays
    PDO::ATTR_EMULATE_PREPARES   => false,                    // use real prepared statements
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
} catch (PDOException $e) {
    // Do not show the raw error (it can leak credentials/host info).
    http_response_code(500);
    exit('Database connection failed. Please check db.php and make sure MySQL is running '
        . 'and the "library_inventory" database was imported.');
}