<?php

session_start();

// Vérifie si l'utilisateur est connecté et s'il a le rôle admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord Admin</title>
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

/* Dashboard Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
}

.dashboard-item {
    background: #007BFF;
    color: white;
    padding: 15px;
    border-radius: 5px;
    text-align: center;
    font-size: 18px;
    transition: transform 0.2s, background-color 0.2s;
    cursor: pointer;
}

.dashboard-item:hover {
    background-color: #0056b3;
    transform: translateY(-5px);
}

.dashboard-item a {
    color: white;
    text-decoration: none;
    font-weight: bold;
}

.dashboard-item a:hover {
    text-decoration: underline;
}
</style>

</head>
<body>
    <header>
        <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['user']['username']); ?> (Admin)</h1>
        <nav>
            <a href="manage_users.php">Gérer les Utilisateurs</a>
            <a href="manage_clients.php">Gérer les Clients</a>
            <a href="manage_products.php">Gérer les Produits</a>
            <a href="manage_invoices.php">Gérer les Factures</a>
            <a href="../../controllers/AuthController.php?action=logout">Déconnexion</a>
        </nav>
    </header>
    <div class="container">
        <h2>Tableau de Bord Admin</h2>
        <p>Cliquez sur une des options du menu en haut pour commencer.</p>
    </div>
</body>
</html>
