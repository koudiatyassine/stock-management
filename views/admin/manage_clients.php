<?php

session_start();
require_once '../../models/Client.php';

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'worker'])) {
    header("Location: ../auth/login.php");
    exit;
}

$clientModel = new Client();

// Gestion des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);

            if (!empty($name) && !empty($email) && !empty($phone)) {
                $clientModel->createClient($name, $email, $phone);
                $_SESSION['success'] = "Client ajouté avec succès.";
            } else {
                $_SESSION['error'] = "Veuillez remplir tous les champs.";
            }
        } elseif ($_POST['action'] === 'delete') {
            $clientId = intval($_POST['client_id']);
            if ($clientId > 0) {
                $clientModel->deleteClient($clientId);
                $_SESSION['success'] = "Client supprimé avec succès.";
                header("Location: manage_clients.php");
                exit;
            } else {
                $_SESSION['error'] = "Une erreur s'est produite lors de la suppression.";
            }
        } elseif ($_POST['action'] === 'update') {
            $id = intval($_POST['id']);
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);

            if (!empty($name) && !empty($email) && !empty($phone)) {
                $success = $clientModel->updateClient($id, $name, $email, $phone);

                if ($success) {
                    $_SESSION['success'] = "Client mis à jour avec succès.";
                } else {
                    $_SESSION['error'] = "Erreur lors de la mise à jour du client.";
                }
            } else {
                $_SESSION['error'] = "Tous les champs sont obligatoires.";
            }
        }
    }
    header("Location: manage_clients.php");
    exit;
}

// Récupère tous les clients
$clients = $clientModel->getAllClients();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Clients</title>
    <style>
/* Global Styles */
body {
    font-family: Arial, sans-serif;
    background-color: #f9f9f9;
    margin: 0;
    padding: 0;
    color: #333;
}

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

nav {
    margin-top: 10px;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 0 10px;
    font-size: 14px;
}

nav a:hover {
    text-decoration: underline;
}

.container {
    max-width: 960px;
    margin: 20px auto;
    padding: 20px;
    background: white;
    border-radius: 5px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

/* Form Styling */
form {
    margin: 20px auto;
    padding: 20px;
    background: #ffffff;
    border: 1px solid #ddd;
    border-radius: 5px;
}

form label {
    font-weight: bold;
    margin-bottom: 5px;
    display: block;
    color: #555;
}

form input[type="text"],
form input[type="email"] {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    color: #333;
}

form button {
    background-color: #007BFF;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    font-size: 14px;
    cursor: pointer;
    display: block;
    width: 100%;
    text-align: center;
}

form button:hover {
    background-color: #0056b3;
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

input[type="text"], input[type="email"] {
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
    <h1>Gérer les Clients</h1>
    <nav>
        <a href="dashboard.php">Tableau de Bord</a>
        <a href="../../controllers/AuthController.php?action=logout">Déconnexion</a>
    </nav>
</header>

<div class="container">
    <?php
    if (isset($_SESSION['success'])) {
        echo '<div class="alert success">' . htmlspecialchars($_SESSION['success']) . '</div>';
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo '<div class="alert error">' . htmlspecialchars($_SESSION['error']) . '</div>';
        unset($_SESSION['error']);
    }
    ?>

    <h2>Ajouter un Client</h2>
    <form method="POST" action="">
        <input type="hidden" name="action" value="add">
        <label for="name">Nom</label>
        <input type="text" id="name" name="name" required>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="phone">Téléphone</label>
        <input type="text" id="phone" name="phone" required>
        <button type="submit">Ajouter</button>
    </form>

    <h2>Liste des Clients</h2>
    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <!-- Formulaire pour la mise à jour -->
                <form method="POST" action="">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($client['id']); ?>">
                    <td><?php echo htmlspecialchars($client['id']); ?></td>
                    <td><input type="text" name="name" value="<?php echo htmlspecialchars($client['name']); ?>" required></td>
                    <td><input type="email" name="email" value="<?php echo htmlspecialchars($client['email']); ?>" required></td>
                    <td><input type="text" name="phone" value="<?php echo htmlspecialchars($client['phone']); ?>" required></td>
                    <td>
                        <button type="submit" class="action-button edit-button">Modifier</button>
                    </td>
                </form>

                <!-- Formulaire pour la suppression -->
                <form method="POST" action="" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce client ?')">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="client_id" value="<?php echo htmlspecialchars($client['id']); ?>">
                    <td>
                        <button type="submit" class="action-button delete-button">Supprimer</button>
                    </td>
                </form>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>



