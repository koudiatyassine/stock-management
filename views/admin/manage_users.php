<?php
// views/admin/manage_users.php

session_start();
require_once '../../models/User.php';

// Vérifie si l'utilisateur est connecté et a le rôle admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$userModel = new User(); // Instancie le modèle User

// Gestion des actions CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        // Ajouter un utilisateur
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $role = $_POST['role'];

        if (!empty($username) && !empty($password) && in_array($role, ['admin', 'worker'])) {
            $userModel->createUser($username, $password, $role);
            $_SESSION['success'] = "Utilisateur ajouté avec succès.";
        } else {
            $_SESSION['error'] = "Veuillez remplir tous les champs correctement.";
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
        // Supprimer un utilisateur
        $userId = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
        if ($userId > 0) {
            if($userModel->deleteUser($userId)) {
                $_SESSION['success'] = "Utilisateur supprimé avec succès.";
            } else {
                $_SESSION['error'] = "Une erreur s'est produite lors de la suppression.";
            }
        } else {
            $_SESSION['error'] = "ID utilisateur invalide.";
        }
    }elseif ($_POST['action'] === 'update') {
        $id = intval($_POST['id']);
        $username = trim($_POST['username']);
        $role = trim($_POST['role']);

        if (!empty($username) && !empty($role)) {
            $success = $userModel->updateUser($id, $username, $role);

            if ($success) {
                $_SESSION['success'] = "Utilisateur mis à jour avec succès.";
            } else {
                $_SESSION['error'] = "Erreur lors de la mise à jour de l'utilisateur.";
            }
        } else {
            $_SESSION['error'] = "Tous les champs sont obligatoires.";
        }
    }
        header("Location: manage_users.php");
        exit;
}

// Récupère tous les utilisateurs pour affichage
$users = $userModel->getAllUsers();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Utilisateurs</title>
    <style>
/* Global Styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f9;
    margin: 0;
    padding: 0;
    color: #333;
}

/* Container */
.container {
    max-width: 960px;
    margin: 20px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

/* Header Styling */
header {
    background-color: #007BFF;
    color: white;
    padding: 15px;
    text-align: center;
}

header h1 {
    margin: 0;
    font-size: 24px;
}

header nav a {
    color: white;
    text-decoration: none;
    margin: 0 10px;
    font-size: 14px;
}

header nav a:hover {
    text-decoration: underline;
}

/* Form Styling */
form {
    margin-bottom: 20px;
}

form label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    color: #555;
}

form input[type="text"],
form input[type="password"],
form select {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    color: #333;
}

form button {
    padding: 10px 15px;
    background-color: #007BFF;
    color: white;
    font-size: 14px;
    font-weight: bold;
    border: none;
    border-radius: 5px;
}

/* Styles pour le tableau */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th, td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: center;
}

input[type="text"] {
    width: 90%;
    padding: 5px;
    box-sizing: border-box;
}

.action-button {
    display: inline-block;
    padding: 5px 10px;
    margin: 2px;
    text-decoration: none;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.edit-button {
    background-color: #4CAF50;
}

.delete-button {
    background-color: #f44336;
}

.success {
    color: green;
    font-weight: bold;
}

.error {
    color: red;
    font-weight: bold;
}
</style>
</head>
<body>
    <header>
        <h1>Gérer les Utilisateurs</h1>
        <nav>
            <a href="dashboard.php">Tableau de Bord</a>
            <a href="../../controllers/AuthController.php?action=logout">Déconnexion</a>
        </nav>
    </header>
    <div class="container">
        <!-- Affichage des messages de succès ou d'erreur -->
        <?php
        if (isset($_SESSION['success'])) {
            echo '<div class="alert success">' . htmlspecialchars($_SESSION['success']) . '</div>';
            unset($_SESSION['success']);
        }
        if (isset($_SESSION['error'])) {
            echo '<div class="alert">' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <!-- Formulaire pour ajouter un utilisateur -->
        <h2>Ajouter un Utilisateur</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            <div>
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div>
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div>
                <label for="role">Rôle</label>
                <select id="role" name="role" required>
                    <option value="admin">Admin</option>
                    <option value="worker">Travailleur</option>
                </select>
            </div>
            <button type="submit">Ajouter</button>
        </form>

        <!-- Liste des utilisateurs et actions -->
        <h2>Liste des Utilisateurs</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom d'utilisateur</th>
                    <th>Rôle</th>
                </tr>
            </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($user['id']); ?>">
                        <td><?php echo htmlspecialchars($user['id']); ?></td>
                        <td>
                            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </td>
                        <td>
                            <select name="role" required>
                                <option value="admin" <?php echo ($user['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                                <option value="worker" <?php echo ($user['role'] === 'worker') ? 'selected' : ''; ?>>Travailleur</option>
                            </select>
                        </td>
                        <td style="display: flex; gap: 10px; justify-content: center;">
                            <button type="submit" name="action" value="update" class="action-button edit-button">
                                Modifier
                            </button>
                            <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user['id']); ?>">
                            <button type="submit" name="action" value="delete" class="action-button delete-button" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                Supprimer
                            </button>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
        </tbody>

        </table>
    </div>
</body>
</html>
