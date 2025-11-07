<?php 
    // require_once 'create_database.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
/* Global Styles */
body {
    font-family: 'Arial', sans-serif;
    background: linear-gradient(135deg, #4c69ba, #3b5998);
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    color: #333;
}

/* Login Box */
.login-container {
    width: 100%;
    max-width: 400px;
    background: white;
    padding: 30px 25px;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    text-align: center;
}

.login-container h1 {
    font-size: 28px;
    margin-bottom: 20px;
    color: #1877f2;
    font-weight: bold;
}

/* Form Styling */
.login-container form {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.login-container input[type="text"],
.login-container input[type="password"] {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    background: #f5f6f7;
    transition: border-color 0.3s ease;
}

.login-container input[type="text"]:focus,
.login-container input[type="password"]:focus {
    border-color: #1877f2;
    outline: none;
    background: white;
}

.login-container button {
    padding: 12px 15px;
    background-color: #1877f2;
    color: white;
    font-size: 16px;
    font-weight: bold;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

.login-container button:hover {
    background-color: #145dbf;
    transform: translateY(-2px);
}

.login-container button:active {
    transform: translateY(0);
}

/* Links Below Form */
.login-container .footer-link {
    margin-top: 15px;
    font-size: 14px;
    color: #606770;
}

.login-container .footer-link a {
    color: #1877f2;
    text-decoration: none;
    font-weight: bold;
}

.login-container .footer-link a:hover {
    text-decoration: underline;
}

/* Error Message Styling */
.alert {
    margin-bottom: 15px;
    padding: 10px;
    color: white;
    background-color: #f02849;
    border-radius: 5px;
    font-size: 14px;
}

/* Correction pour la boîte */
.login-container {
    width: 100%;
    max-width: 400px;
    background: white;
    padding: 30px 20px; /* Réduire légèrement le padding si nécessaire */
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    text-align: center;
    box-sizing: border-box; /* Assure que le padding est inclus dans la largeur */
}

/* Correction pour les champs */
.login-container input[type="text"],
.login-container input[type="password"] {
    width: calc(100% - 20px); /* Réduit la largeur pour éviter le débordement */
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 16px;
    background: #f5f6f7;
    transition: border-color 0.3s ease;
    box-sizing: border-box; /* Inclut le padding dans la largeur */
}


    </style>
</head>
<body>
    <div class="login-container">
        <h1>Connexion</h1>
        <?php
        session_start();
        if (isset($_SESSION['error'])) {
            echo '<div class="alert">' . htmlspecialchars($_SESSION['error']) . '</div>';
            unset($_SESSION['error']);
        }
        ?>
        <form method="POST" action="../../controllers/AuthController.php?action=login">
            <input type="text" id="username" name="username" placeholder="Nom d'utilisateur" required>
            <input type="password" id="password" name="password" placeholder="Mot de passe" required>
            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>
