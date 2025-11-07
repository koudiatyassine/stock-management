<?php
// controllers/InvoiceController.php

require_once '../models/Invoice.php';

class InvoiceController {
    private $invoiceModel;

    public function __construct() {
        $this->invoiceModel = new Invoice();
    }

    /**
     * Récupère toutes les factures.
     */
    public function getInvoices() {
        return $this->invoiceModel->getAllInvoices();
    }

    /**
     * Crée une nouvelle facture.
     */
    public function addInvoice($clientId, $products) {
        return $this->invoiceModel->createInvoice($clientId, $products);
    }

    /**
     * Supprime une facture.
     */
    public function deleteInvoice($invoiceId) {
        return $this->invoiceModel->deleteInvoice($invoiceId);
    }
}

// Gestion des actions spécifiques (exemple d'utilisation directe)
if (isset($_GET['action'])) {
    $invoiceController = new InvoiceController();

    if ($_GET['action'] === 'delete_invoice' && isset($_POST['invoice_id'])) {
        $invoiceController->deleteInvoice(intval($_POST['invoice_id']));
        header("Location: ../views/admin/manage_invoices.php");
        exit;
    }
}
?>
