<?php

require_once '../models/User.php';

class AdminController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    /**
     * Récupère tous les utilisateurs.
     */
    public function getUsers() {
        return $this->userModel->getAllUsers();
    }

    /**
     * Ajoute un nouvel utilisateur.
     */
    public function addUser($username, $password, $role) {
        return $this->userModel->createUser($username, $password, $role);
    }

    /**
     * Supprime un utilisateur.
     */
    public function deleteUser($userId) {
        return $this->userModel->deleteUser($userId);
    }
}

// Gestion des actions spécifiques (exemple d'utilisation directe)
if (isset($_GET['action'])) {
    $adminController = new AdminController();

    if ($_GET['action'] === 'delete_user' && isset($_POST['user_id'])) {
        $adminController->deleteUser(intval($_POST['user_id']));
        header("Location: ../views/admin/manage_users.php");
        exit;
    }
}
?>
