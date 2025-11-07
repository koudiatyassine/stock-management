<?php
// models/Invoice.php

require_once 'Database.php';

class Invoice extends Database {
    /**
     * Récupère toutes les factures.
    */
    public function getAllInvoices() {
        $query = "
            SELECT i.id, i.date, i.total, c.name AS client_name
            FROM invoices i
            INNER JOIN clients c ON i.client_id = c.id
            ORDER BY i.date DESC
        ";
        $stmt = $this->pdo->query($query);
        return $stmt->fetchAll();
    }

    /**
     * Crée une nouvelle facture.
     *
     * $clientId ID du client.
     * $products Tableau associatif produit_id => quantité.
     */
    public function createInvoice($clientId, $products) {
        try {
            $this->pdo->beginTransaction();

            // Insère la facture
            $query = "INSERT INTO invoices (client_id, date, total) VALUES (:client_id, NOW(), 0)";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['client_id' => $clientId]);
            $invoiceId = $this->pdo->lastInsertId();

            $total = 0;

            // Insère les détails de la facture et calcule le total
            foreach ($products as $productId => $quantity) {
                // Vérifie le prix du produit
                $productQuery = "SELECT price, stock FROM products WHERE id = :product_id";
                $productStmt = $this->pdo->prepare($productQuery);
                $productStmt->execute(['product_id' => $productId]);
                $product = $productStmt->fetch();

                if (!$product || $product['stock'] < $quantity) {
                    throw new Exception("Le stock est insuffisant pour le produit ID $productId.");
                }

                $subtotal = $product['price'] * $quantity;
                $total += $subtotal;

                $detailQuery = "
                    INSERT INTO invoice_details (invoice_id, product_id, quantity, subtotal)
                    VALUES (:invoice_id, :product_id, :quantity, :subtotal)
                ";
                $detailStmt = $this->pdo->prepare($detailQuery);
                $detailStmt->execute([
                    'invoice_id' => $invoiceId,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal
                ]);

                // Met à jour le stock du produit
                $updateStockQuery = "UPDATE products SET stock = stock - :quantity WHERE id = :product_id";
                $updateStockStmt = $this->pdo->prepare($updateStockQuery);
                $updateStockStmt->execute(['quantity' => $quantity, 'product_id' => $productId]);
            }

            // Met à jour le total de la facture
            $updateInvoiceQuery = "UPDATE invoices SET total = :total WHERE id = :id";
            $updateInvoiceStmt = $this->pdo->prepare($updateInvoiceQuery);
            $updateInvoiceStmt->execute(['total' => $total, 'id' => $invoiceId]);

            $this->pdo->commit();
            return $invoiceId;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }

    /**
     * Supprime une facture et restaure les stocks des produits associés.
     */
    public function deleteInvoice($invoiceId) {
        try {
            $this->pdo->beginTransaction();

            // Récupère les détails de la facture
            $query = "SELECT product_id, quantity FROM invoice_details WHERE invoice_id = :invoice_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute(['invoice_id' => $invoiceId]);
            $details = $stmt->fetchAll();

            // Restaure les stocks pour chaque produit
            foreach ($details as $detail) {
                $updateStockQuery = "
                    UPDATE products 
                    SET stock = stock + :quantity 
                    WHERE id = :product_id
                ";
                $updateStockStmt = $this->pdo->prepare($updateStockQuery);
                $updateStockStmt->execute([
                    'quantity' => $detail['quantity'],
                    'product_id' => $detail['product_id']
                ]);
            }

            // Supprime les détails de la facture
            $deleteDetailsQuery = "DELETE FROM invoice_details WHERE invoice_id = :invoice_id";
            $deleteDetailsStmt = $this->pdo->prepare($deleteDetailsQuery);
            $deleteDetailsStmt->execute(['invoice_id' => $invoiceId]);

            // Supprime la facture
            $deleteInvoiceQuery = "DELETE FROM invoices WHERE id = :invoice_id";
            $deleteInvoiceStmt = $this->pdo->prepare($deleteInvoiceQuery);
            $deleteInvoiceStmt->execute(['invoice_id' => $invoiceId]);

            $this->pdo->commit();
            return true;
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return false;
        }
    }
}
?>
