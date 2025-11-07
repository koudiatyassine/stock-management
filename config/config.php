<?php

define('DB_HOST', 'localhost'); // Database host
define('DB_NAME', 'gestion_stock'); // Database name
define('DB_USER', 'root'); // Database username
define('DB_PASS', ''); // Database password

function getDatabaseConnection() {
    try {
        // Create a new PDO instance with error reporting enabled
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        // Handle connection errors gracefully
        die("Erreur de connexion : " . $e->getMessage());
    }
}
?>
