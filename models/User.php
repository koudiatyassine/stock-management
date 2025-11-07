<?php

require_once 'Database.php'; 

class User extends Database {
    /**
     * Authentifie un utilisateurs par son nom d'utilisateur et son mot de passe.
     */
    public function authenticate($username, $password) {
        $query = "SELECT * FROM users WHERE username = :username AND password = :password";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute([
            'username' => $username,
            'password' => md5($password)
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Crée un nouvel utilisateur dans la base de donées.
     */
    public function createUser($username, $password, $role) {
        $query = "INSERT INTO users (username, password, role) VALUES (:username, :password, :role)";
        $stmt = $this->pdo->prepare($query);

        return $stmt->execute([
            'username' => $username,
            'password' => md5($password),
            'role' => $role
        ]);
    }

    /**
     * Récupérer tous les utilisateurs de la base de données.
    */
    public function getAllUsers() {
        $query = "SELECT id, username, role FROM users";
        $stmt = $this->pdo->query($query);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Modifie un utilisateur.
     */
    public function updateUser($id , $username , $role) {
        $query = "UPDATE users SET username = :username, role = :role WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':role', $role);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    /**
     * Supprime un utilisateur.
     */
    public function deleteUser($id) {
        $query = "DELETE FROM users WHERE id = :id";
        $stmt = $this->pdo->prepare($query);

        return $stmt->execute(['id' => $id]);
    }
}
?>
