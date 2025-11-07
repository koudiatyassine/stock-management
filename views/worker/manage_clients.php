<?php
// views/worker/manage_clients.php

session_start();
require_once '../../models/Client.php';

// Vérifie si l'utilisateur est connecté et a le rôle worker
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'worker') {
    header("Location: ../auth/login.php");
    exit;
}


$clientModel = new Client();

// Gestion des actions CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $name = trim($_POST['name']);
        $email = trim($_POST['email']);
        $phone = trim($_POST['phone']);

        if (!empty($name) && !empty($email) && !empty($phone)) {
            $clientModel->createClient($name, $email, $phone);
            $_SESSION['success'] = "Client ajouté avec succès.";
        } else {
            $_SESSION['error'] = "Veuillez remplir tous les champs.";
        }
    }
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

.table {
    width: 100%;
    border-collapse: collapse;
    margin: 20px 0;
}

.table th,
.table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

.table th {
    background-color: #007BFF;
    color: white;
}

.table tr:nth-child(even) {
    background-color: #f9f9f9;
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
            echo '<div class="alert">' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <h2>Ajouter un Client</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            <div>
                <label for="name">Nom</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div>
                <label for="phone">Téléphone</label>
                <input type="text" id="phone" name="phone" required>
            </div>
            <button type="submit">Ajouter</button>
        </form>

        <h2>Liste des Clients</h2>
        <table class="table">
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
                        <td><?php echo htmlspecialchars($client['id']); ?></td>
                        <td><?php echo htmlspecialchars($client['name']); ?></td>
                        <td><?php echo htmlspecialchars($client['email']); ?></td>
                        <td><?php echo htmlspecialchars($client['phone']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
