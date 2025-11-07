<?php
// models/Database.php

require_once __DIR__ . '/../config/config.php'; // Include the database configuration file

class Database {
    protected $pdo; // PDO instance for database connection

    /**
     * Constructor to establish a database connection.
     */
    public function __construct() {
        $this->connect();
    }

    /**
     * Establishes a connection to the database using PDO.
     */
    private function connect() {
        try {
            // Create a new PDO instance
            $this->pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
                DB_USER,
                DB_PASS
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Enable exceptions
            $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // Fetch results as associative arrays
        } catch (PDOException $e) {
            // Handle connection errors
            die("Erreur de connexion à la base de données : " . $e->getMessage());
        }
    }

    /**
     * Gets the PDO instance for executing queries.
     *
     * return PDO The PDO instance.
     */
    public function getConnection() {
        return $this->pdo;
    }
}
?>
