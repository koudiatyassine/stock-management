<?php
// index.php
session_start(); // Démarre une session pour gérer l'état de l'utilisateur

// Vérifie et crée la base de données si nécessaire
require_once __DIR__ . '/scripts/create_database.php';

// Vérifie si l'utilisateur est connecté
if (isset($_SESSION['user'])) {
    // Redirige vers le tableau de bord approprié en fonction du rôle
    if ($_SESSION['user']['role'] === 'admin') {
        header("Location: views/admin/dashboard.php");
    } elseif ($_SESSION['user']['role'] === 'worker') {
        header("Location: views/worker/dashboard.php");
    }
    exit;
} else {
    // Redirige vers la page de connexion si l'utilisateur n'est pas connecté
    header("Location: views/auth/login.php");
    exit;
}
?>
