<?php


require '../models/User.php';
session_start();

class AuthController {
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            if (empty($username) || empty($password)) {
                $_SESSION['error'] = "Veuillez remplir tous les champs.";
                header("Location: ../views/auth/login.php");
                exit;
            }

            $user = new User();
            $authenticatedUser = $user->authenticate($username, $password);

            if ($authenticatedUser) {
                $_SESSION['user'] = $authenticatedUser; 
                if ($authenticatedUser['role'] === 'admin') {
                    header("Location: ../views/admin/dashboard.php");
                } else {
                    header("Location: ../views/worker/dashboard.php");
                }
                exit;
            } else {
                $_SESSION['error'] = "Identifiants incorrects.";
                header("Location: ../views/auth/login.php");
                exit;
            }
        }
    }

    
    public function logout() {
        session_start();
        session_destroy(); // Destroy the session
        header("Location: ../views/auth/login.php"); // Redirect to login page
        exit;
    }
}

if (isset($_GET['action'])) {
    $authController = new AuthController();

    if ($_GET['action'] === 'login') {
        $authController->login();
    } elseif ($_GET['action'] === 'logout') {
        $authController->logout();
    }
}
?>
