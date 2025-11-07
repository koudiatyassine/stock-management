<?php
// views/admin/manage_invoices.php

session_start();
require_once '../../models/Invoice.php';
require_once '../../models/Client.php';
require_once '../../models/Product.php';

// Vérifie si l'utilisateur est connecté et a le rôle admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$invoiceModel = new Invoice();
$clientModel = new Client();
$productModel = new Product();

// Gestion des actions POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'add') {
        $clientId = intval($_POST['client_id']);
        $products = $_POST['products'] ?? [];
        $quantities = $_POST['products_quantity'] ?? [];

        if ($clientId > 0 && !empty($products)) {
            $invoiceData = [];
            foreach ($products as $productId => $selected) {
                $quantity = intval($quantities[$productId] ?? 0);
                if ($quantity > 0) {
                    $invoiceData[$productId] = $quantity;
                }
            }

            if (!empty($invoiceData)) {
                $invoiceId = $invoiceModel->createInvoice($clientId, $invoiceData);
                if ($invoiceId) {
                    $_SESSION['success'] = "Facture créée avec succès (ID: $invoiceId).";
                } else {
                    $_SESSION['error'] = "Une erreur s'est produite lors de la création de la facture.";
                }
            } else {
                $_SESSION['error'] = "Veuillez sélectionner des produits avec des quantités valides.";
            }
        } else {
            $_SESSION['error'] = "Veuillez sélectionner un client et au moins un produit.";
        }
    } elseif (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $invoiceId = intval($_POST['invoice_id']);
        if ($invoiceId > 0) {
            $success = $invoiceModel->deleteInvoice($invoiceId);
            if ($success) {
                $_SESSION['success'] = "Facture supprimée avec succès.";
            } else {
                $_SESSION['error'] = "Une erreur s'est produite lors de la suppression de la facture.";
            }
        }
    }
}

// Récupère les données pour l'affichage
$invoices = $invoiceModel->getAllInvoices();
$clients = $clientModel->getAllClients();
$products = $productModel->getAllProducts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Factures</title>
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

form select,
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
}

table td, table th {
    padding: 10px;
    text-align: center;
    vertical-align: middle;
    border: 1px solid #ddd;
}

/* Bouton de suppression dans le tableau */
button.delete-button {
    background-color: #f44336;
    color: white;
    padding: 8px 12px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
    display: inline-block; 
    width: auto; 

}

button.delete-button:hover {
    background-color: #d32f2f;
}

button.delete-button:active {
    transform: scale(0.98);
}
    </style>

</head>
<body>
    <header>
        <h1>Gérer les Factures</h1>
        <nav>
            <a href="dashboard.php">Tableau de Bord</a>
            <a href="../../controllers/AuthController.php?action=logout">Déconnexion</a>
        </nav>
    </header>
    <div class="container">
        <!-- Messages de feedback -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert success"><?php echo htmlspecialchars($_SESSION['success']); ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert error"><?php echo htmlspecialchars($_SESSION['error']); ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Formulaire pour ajouter une facture -->
        <h2>Créer une Facture</h2>
        <form method="POST" action="">
            <input type="hidden" name="action" value="add">
            <label for="client_id">Client</label>
            <select id="client_id" name="client_id" required>
                <option value="">-- Sélectionner un Client --</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?php echo htmlspecialchars($client['id']); ?>">
                        <?php echo htmlspecialchars($client['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Produits</label>
            <?php foreach ($products as $product): ?>
                <div>
                    <input type="checkbox" id="product_<?php echo $product['id']; ?>" name="products[<?php echo $product['id']; ?>]" value="1">
                    <label for="product_<?php echo $product['id']; ?>">
                        <?php echo htmlspecialchars($product['name']); ?> (Stock: <?php echo $product['stock']; ?>, Prix: <?php echo $product['price']; ?>)
                    </label>
                    <input type="number" name="products_quantity[<?php echo $product['id']; ?>]" min="1" max="<?php echo $product['stock']; ?>" placeholder="Quantité">
                </div>
            <?php endforeach; ?>

            <button type="submit">Créer</button>
        </form>

        <!-- Liste des factures -->
        <h2>Liste des Factures</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($invoice['id']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['client_name']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['date']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['total']); ?></td>
                        <td>
                            <form method="POST" action="" style="margin: 0;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="invoice_id" value="<?php echo htmlspecialchars($invoice['id']); ?>">
                                <button type="submit" class="delete-button" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette facture ?')">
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

