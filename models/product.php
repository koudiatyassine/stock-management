<?php
// models/Product.php

require_once 'Database.php';

class Product extends Database {
    /**
     * Récupère tous les produits.
    */
    public function getAllProducts() {
        $query = "SELECT * FROM products";
        $stmt = $this->pdo->query($query);
        return $stmt->fetchAll();
    }

    /**
     * Ajoute un nouveau produit.
     */
    public function createProduct($name, $price, $stock) {
        $query = "INSERT INTO products (name, price, stock) VALUES (:name, :price, :stock)";
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute(['name' => $name, 'price' => $price, 'stock' => $stock]);
    }

     /**
     * Modifie un produit.
     */
    public function updateProduct($id , $name , $price , $stock){
        $query = "UPDATE products SET name = :name , price = :price , stock = :stock WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':name',$name);
        $stmt->bindParam(':price',$price);
        $stmt->bindParam(':stock',$stock);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Supprime un produit.
     */
    public function deleteProduct($id) {
        $query = "DELETE FROM products WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute(['id' => $id]);
    }
}
?>
