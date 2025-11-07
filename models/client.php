<?php

require_once 'Database.php';

class Client extends Database {
    /**
     * Récupère tous les clients.
     */
    public function getAllClients() {
        $query = "SELECT * FROM clients";
        $stmt = $this->pdo->query($query);
        return $stmt->fetchAll();
    }

    /**
     * Ajoute un nouveau client.
     */
    public function createClient($name, $email, $phone) {
        $query = "INSERT INTO clients (name, email, phone) VALUES (:name, :email, :phone)";
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute(['name' => $name, 'email' => $email, 'phone' => $phone]);
    }

    /**
     * Modifie un client.
     */
    public function updateClient($id, $name, $email, $phone) {
        $query = "UPDATE clients SET name = :name, email = :email, phone = :phone WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Supprime un client.
     */
    public function deleteClient($id) {
        $query = "DELETE FROM clients WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        return $stmt->execute(['id' => $id]);
    }
}
?>
