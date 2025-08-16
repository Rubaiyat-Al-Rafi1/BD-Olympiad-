<?php
// Database connection parameters
$host = 'localhost';
$dbname = 'olympiad_bd';
$username = 'root';
$password = '';

function get_db_connection() {
    global $host, $dbname, $username, $password;
    
    try {
        // Create a PDO connection
        $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        // Log the error and return null
        error_log('Database Connection Error: ' . $e->getMessage());
        return null;
    }
}