<?php

require_once __DIR__ . '/../config/config.php';

try {
    // Connect to the database server
    $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if the database exists
    $stmt = $pdo->query("SHOW DATABASES LIKE '" . DB_NAME . "'");
    if ($stmt->rowCount() > 0) {
        echo "La base de données existe déjà.<br>";
    } else {
        // Create the database
        $pdo->exec("CREATE DATABASE " . DB_NAME);
        echo "Base de données créée avec succès.<br>";
    }

    // Connect to the newly created or existing database
    $pdo->exec("USE " . DB_NAME);

    // Create tables
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('admin', 'worker') NOT NULL
        );
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS clients (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            phone VARCHAR(20) NOT NULL
        );
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            price DECIMAL(10, 2) NOT NULL,
            stock INT NOT NULL
        );
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS invoices (
            id INT AUTO_INCREMENT PRIMARY KEY,
            client_id INT NOT NULL,
            date DATETIME NOT NULL,
            total DECIMAL(10, 2) NOT NULL,
            FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
        );
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS invoice_details (
            id INT AUTO_INCREMENT PRIMARY KEY,
            invoice_id INT NOT NULL,
            product_id INT NOT NULL,
            quantity INT NOT NULL,
            subtotal DECIMAL(10, 2) NOT NULL,
            FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
        );
    ");

    // Insert jeu de données si les tables sont vides
    function insertIfEmpty($pdo, $table, $query) {
        $result = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
        if ($result == 0) {
            $pdo->exec($query);
        }
    }

    // Insert données par défaut
    insertIfEmpty($pdo, 'users', "
        INSERT INTO users (username, password, role) VALUES 
        ('admin', '" . md5('admin') . "', 'admin'),
        ('mohammed', '" . md5('mohammed') . "', 'worker'),
        ('amin', '" . md5('amin') . "', 'worker')
    ");

    insertIfEmpty($pdo, 'clients', "
        INSERT INTO clients (name, email, phone) VALUES 
        ('Client 1', 'client1@gmail.com', '1234567891'),
        ('Client 2', 'client2@gmail.com', '1234567892'),
        ('Client 3', 'client3@gmail.com', '1234567893'),
        ('Client 4', 'client4@gmail.com', '1234567894'),
        ('Client 5', 'client5@gmail.com', '1234567895')
    ");

    insertIfEmpty($pdo, 'products', "
        INSERT INTO products (name, price, stock) VALUES 
        ('Bonbons', 10.00, 100),
        ('Jus brique', 20.00, 200),
        ('Chips', 30.00, 300),
        ('Chocolat', 40.00, 400),
        ('Lait au chocolat', 50.00, 500)
    ");

    insertIfEmpty($pdo, 'invoices', "
        INSERT INTO invoices (client_id, date, total) VALUES 
        (1, NOW(), 100.00),  
        (2, NOW(), 190.00), 
        (3, NOW(), 300.00),  
        (4, NOW(), 400.00),  
        (5, NOW(), 500.00)   
    ");

    insertIfEmpty($pdo, 'invoice_details', "
        INSERT INTO invoice_details (invoice_id, product_id, quantity, subtotal) VALUES 
        (1, 1, 2, 20.00), 
        (1, 2, 4, 80.00),  
        (2, 2, 5, 100.00), 
        (2, 3, 3, 90.00),  
        (3, 3, 10, 300.00), 
        (4, 4, 5, 200.00), 
        (4, 5, 4, 200.00),
        (5, 5, 10, 500.00) 
        
    ");

    echo "Jeu de données inséré avec succès.<br>";

} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>
