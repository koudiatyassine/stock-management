<?php
// views/admin/manage_products.php

session_start();
require_once '../../models/Product.php';

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], ['admin', 'worker'])) {
    header("Location: ../auth/login.php");
    exit;
}

$productModel = new Product();

// Gestion des actions CRUD
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $name = trim($_POST['name']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock']);

        if (!empty($name) && $price > 0 && $stock >= 0) {
            $productModel->createProduct($name, $price, $stock);
            $_SESSION['success'] = "Produit ajouté avec succès.";
        } else {
            $_SESSION['error'] = "Veuillez remplir tous les champs correctement.";
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $productId = intval($_POST['product_id']);
        if ($productId > 0) {
            $productModel->deleteProduct($productId);
            $_SESSION['success'] = "Produit supprimé avec succès.";
        } else {
            $_SESSION['error'] = "Une erreur s'est produite lors de la suppression.";
        }
    }elseif (isset($_POST['action']) && $_POST['action'] === 'update') {
        $id = intval($_POST['id']);
        $name = trim($_POST['name']);
        $price = floatval($_POST['price']);
        $stock = intval($_POST['stock']);

        if (!empty($name) && !empty($price) && !empty($stock)) {
            $success = $productModel->updateProduct($id ,$name , $price , $stock);
            if ($success) {
                $_SESSION['success'] = "Produit mis à jour avec succès.";
                } else {
                    $_SESSION['error'] = "Erreur lors de la mise à jour du produit.";
                }
        }else {
            $_SESSION['error'] = "Tous les champs sont obligatoires.";
        }
    }
    header("Location: manage_products.php");
    exit;
}

// Récupère tous les produits
$products = $productModel->getAllProducts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Produits</title>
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
form input[type="number"] {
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

input[type="text"]{
    width: 90%;
    padding: 5px;
    box-sizing: border-box;
}

.action-button {
    display: inline-block; /* Assure que les boutons s'ajustent */
    padding: 5px 10px;
    margin: 0; /* Pas d'espace supplémentaire dans la cellule */
    border: none;
    border-radius: 4px;
    color: white;
    cursor: pointer;
    font-size: 14px;
}

.delete-button {
    background-color: #f44336;
}

.edit-button {
    background-color: #4CAF50;
}

.action-button:hover {
    opacity: 0.8;
}

.success {
    color: green;
    font-weight: bold;
}

.error {
    color: red;
    font-weight: bold;
}

/* Style pour aligner les boutons individuellement */
td {
    text-align: center; /* Centre le contenu horizontalement */
    vertical-align: middle; /* Centre le contenu verticalement */
    padding: 5px;
}

</style>
</head>
<body>
    <header>
        <h1>Gérer les Produits</h1>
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

        <h2>Ajouter un Produit</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            <div>
                <label for="name">Nom</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div>
                <label for="price">Prix</label>
                <input type="number" step="0.01" id="price" name="price" required>
            </div>
            <div>
                <label for="stock">Stock</label>
                <input type="number" id="stock" name="stock" required>
            </div>
            <button type="submit">Ajouter</button>
        </form>

        <h2>Liste des Produits</h2>
            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prix</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            
                                <form method="POST" action="">
                                    <!-- Champs pour la mise à jour du produit -->
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($product['id']); ?>">

                                    <td><?php echo htmlspecialchars($product['id']); ?></td>
                                    <td><input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required></td>
                                    <td><input type="number" name="price" value="<?php echo htmlspecialchars($product['price']); ?>" required></td>
                                    <td><input type="number" name="stock" min="0" value="<?php echo htmlspecialchars($product['stock']); ?>" required></td>
                                    <td>
                                        <button type="submit" class="action-button edit-button">Modifier</button>
                                    </td>
                                </form>
                            <td>
                                <form method="POST" action="">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['id']); ?>">
                                    <button type="submit" class="action-button delete-button" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

    </div>
</body>
</html>
