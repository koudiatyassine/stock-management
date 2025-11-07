<?php
// views/worker/manage_invoices.php

session_start();
require_once '../../models/Invoice.php';
require_once '../../models/Client.php';
require_once '../../models/Product.php';

// Vérifie si l'utilisateur est connecté et a le rôle worker
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'worker') {
    header("Location: ../auth/login.php");
    exit;
}

$invoiceModel = new Invoice();
$clientModel = new Client();
$productModel = new Product();

// Gestion des actions POST pour ajouter une facture
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $clientId = intval($_POST['client_id']);
    $products = $_POST['products'] ?? []; // Produit => sélectionné ou non
    $quantities = $_POST['products_quantity'] ?? []; // Quantités associées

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
            margin-top: 20px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input[type="number"], select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        button {
            padding: 10px 15px;
            background-color: #007BFF;
            color: white;
            font-size: 14px;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th, .table td {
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

        .alert {
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 5px;
        }

        .alert.success {
            background-color: #4CAF50;
            color: white;
        }

        .alert.error {
            background-color: #f44336;
            color: white;
        }
    </style></head>
<body>

    <header>
        <h1>Gérer les Factures</h1>
        <nav>
            <a href="dashboard.php">Tableau de Bord</a>
            <a href="../../controllers/AuthController.php?action=logout">Déconnexion</a>
        </nav>
    </header>
    <div class="container">
        <h1>Gérer les Factures (Worker)</h1>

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
                </tr>
            </thead>
            <tbody>
                <?php foreach ($invoices as $invoice): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($invoice['id']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['client_name']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['date']); ?></td>
                        <td><?php echo htmlspecialchars($invoice['total']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
