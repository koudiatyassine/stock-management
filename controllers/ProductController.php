<?php
// controllers/ClientController.php

require_once '../models/Client.php';

class ClientController {
    private $clientModel;

    public function __construct() {
        $this->clientModel = new Client();
    }

    /**
     * Récupère tous les clients.
     */
    public function getClients() {
        return $this->clientModel->getAllClients();
    }

    /**
     * Ajoute un nouveau client.
     */
    public function addClient($name, $email, $phone) {
        return $this->clientModel->createClient($name, $email, $phone);
    }

    /**
     * Supprime un client.
     */
    public function deleteClient($clientId) {
        return $this->clientModel->deleteClient($clientId);
    }
}

// Gestion des actions spécifiques (exemple d'utilisation directe)
if (isset($_GET['action'])) {
    $clientController = new ClientController();

    if ($_GET['action'] === 'delete_client' && isset($_POST['client_id'])) {
        $clientController->deleteClient(intval($_POST['client_id']));
        header("Location: ../views/admin/manage_clients.php");
        exit;
    }
}
?>
