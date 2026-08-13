<?php
/**
 * Fichier: src/Helpers/ExportHelper.php
 * Helper pour les exports PDF et Excel
 */

namespace Senshop\Helpers;

use TCPDF;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Csv;

class ExportHelper {
    
    /**
     * Exporte une facture en PDF
     */
    public function exportInvoice($order, $items) {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator(APP_NAME);
        $pdf->SetAuthor(APP_NAME);
        $pdf->SetTitle('Facture #' . $order['order_number']);
        $pdf->SetSubject('Facture');
        
        $pdf->AddPage();
        
        // En-tête
        $html = $this->buildInvoiceHTML($order, $items);
        $pdf->writeHTML($html, true, false, true, false, '');
        
        // Output
        $pdf->Output('Facture_' . $order['order_number'] . '.pdf', 'D');
        exit;
    }
    
    /**
     * Exporte un bon de livraison en PDF
     */
    public function exportDeliveryNote($order, $items) {
        $pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
        
        $pdf->SetCreator(APP_NAME);
        $pdf->SetAuthor(APP_NAME);
        $pdf->SetTitle('Bon de livraison #' . $order['order_number']);
        
        $pdf->AddPage();
        
        $html = $this->buildDeliveryNoteHTML($order, $items);
        $pdf->writeHTML($html, true, false, true, false, '');
        
        $pdf->Output('Bon_de_livraison_' . $order['order_number'] . '.pdf', 'D');
        exit;
    }
    
    /**
     * Exporte les commandes en CSV
     */
    public function exportOrdersCSV($orders) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=commandes.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['N° Commande', 'Client', 'Email', 'Téléphone', 'Montant', 'Statut', 'Paiement', 'Date']);
        
        foreach ($orders as $order) {
            fputcsv($output, [
                $order['order_number'],
                $order['full_name'],
                $order['email'],
                $order['phone'],
                $order['total_amount'],
                $order['status'],
                $order['payment_method'],
                $order['created_at']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Exporte les produits en CSV
     */
    public function exportProductsCSV($products) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=produits.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Nom', 'Catégorie', 'Prix', 'Stock', 'Statut']);
        
        foreach ($products as $product) {
            fputcsv($output, [
                $product['id'],
                $product['name'],
                $product['category_name'] ?? '',
                $product['price'],
                $product['stock_quantity'],
                $product['is_active'] ? 'Actif' : 'Inactif'
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Exporte les utilisateurs en CSV
     */
    public function exportUsersCSV($users) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=utilisateurs.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Nom', 'Email', 'Téléphone', 'Rôle', 'Points', 'Date d\'inscription']);
        
        foreach ($users as $user) {
            fputcsv($output, [
                $user['id'],
                $user['full_name'],
                $user['email'],
                $user['phone'],
                $user['role'],
                $user['points'],
                $user['created_at']
            ]);
        }
        
        fclose($output);
        exit;
    }
    
    /**
     * Construit le HTML de la facture
     */
    private function buildInvoiceHTML($order, $items) {
        $itemsHtml = '';
        foreach ($items as $item) {
            $itemsHtml .= "
                <tr>
                    <td style='padding: 5px; border-bottom: 1px solid #ddd;'>{$item['name']}</td>
                    <td style='padding: 5px; border-bottom: 1px solid #ddd; text-align: center;'>{$item['quantity']}</td>
                    <td style='padding: 5px; border-bottom: 1px solid #ddd; text-align: right;'>" . number_format($item['unit_price'], 0, ',', ' ') . " FCFA</td>
                    <td style='padding: 5px; border-bottom: 1px solid #ddd; text-align: right;'>" . number_format($item['total_price'], 0, ',', ' ') . " FCFA</td>
                </tr>
            ";
        }
        
        return "
        <style>
            .header { background: #1a56db; color: white; padding: 20px; text-align: center; }
            .title { font-size: 24px; font-weight: bold; }
            .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
        </style>
        <div class='header'>
            <h1>" . APP_NAME . "</h1>
            <p>Facture #{$order['order_number']}</p>
        </div>
        <div style='padding: 20px;'>
            <p><strong>Client :</strong> {$order['full_name']}</p>
            <p><strong>Email :</strong> {$order['email']}</p>
            <p><strong>Téléphone :</strong> {$order['phone']}</p>
            <p><strong>Date :</strong> " . date('d/m/Y H:i', strtotime($order['created_at'])) . "</p>
            
            <h3 style='margin-top: 20px;'>Détails de la commande</h3>
            <table style='width: 100%; border-collapse: collapse;'>
                <thead>
                    <tr style='background: #f3f4f6;'>
                        <th style='padding: 8px; text-align: left;'>Produit</th>
                        <th style='padding: 8px; text-align: center;'>Qté</th>
                        <th style='padding: 8px; text-align: right;'>Prix unitaire</th>
                        <th style='padding: 8px; text-align: right;'>Total</th>
                    </tr>
                </thead>
                <tbody>
                    {$itemsHtml}
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan='3' style='padding: 10px; text-align: right;'><strong>Sous-total</strong></td>
                        <td style='padding: 10px; text-align: right;'>" . number_format($order['total_amount'] + $order['discount_amount'] - $order['shipping_fee'], 0, ',', ' ') . " FCFA</td>
                    </tr>
                    <tr>
                        <td colspan='3' style='padding: 10px; text-align: right;'>Livraison</td>
                        <td style='padding: 10px; text-align: right;'>" . number_format($order['shipping_fee'], 0, ',', ' ') . " FCFA</td>
                    </tr>
                    <tr>
                        <td colspan='3' style='padding: 10px; text-align: right;'>Réduction</td>
                        <td style='padding: 10px; text-align: right;'>-" . number_format($order['discount_amount'], 0, ',', ' ') . " FCFA</td>
                    </tr>
                    <tr style='font-size: 18px; font-weight: bold;'>
                        <td colspan='3' style='padding: 10px; text-align: right;'>Total</td>
                        <td style='padding: 10px; text-align: right; color: #1a56db;'>" . number_format($order['total_amount'], 0, ',', ' ') . " FCFA</td>
                    </tr>
                </tfoot>
            </table>
            
            <p style='margin-top: 20px;'><strong>Adresse de livraison :</strong></p>
            <p>" . nl2br($order['shipping_address']) . "</p>
            
            <div class='footer'>
                <p>Merci de votre confiance !</p>
                <p>" . APP_NAME . " - " . date('Y') . "</p>
            </div>
        </div>
        ";
    }
    
    /**
     * Construit le HTML du bon de livraison
     */
    private function buildDeliveryNoteHTML($order, $items) {
        $itemsHtml = '';
        foreach ($items as $item) {
            $itemsHtml .= "
                <tr>
                    <td style='padding: 5px; border-bottom: 1px solid #ddd;'>{$item['name']}</td>
                    <td style='padding: 5px; border-bottom: 1px solid #ddd; text-align: center;'>{$item['quantity']}</td>
                </tr>
            ";
        }
        
        return "
        <style>
            .header { background: #16a34a; color: white; padding: 20px; text-align: center; }
            .title { font-size: 24px; font-weight: bold; }
            .footer { text-align: center; padding: 20px; font-size: 12px; color: #666; }
            .badge { background: #d1fae5; color: #065f46; padding: 5px 10px; border-radius: 5px; }
        </style>
        <div class='header'>
            <h1>" . APP_NAME . "</h1>
            <p>Bon de livraison #{$order['order_number']}</p>
        </div>
        <div style='padding: 20px;'>
            <p><strong>Client :</strong> {$order['full_name']}</p>
            <p><strong>Téléphone :</strong> {$order['phone']}</p>
            <p><strong>Date :</strong> " . date('d/m/Y H:i', strtotime($order['created_at'])) . "</p>
            <p><strong>Statut :</strong> <span class='badge'>{$order['status']}</span></p>
            
            <h3 style='margin-top: 20px;'>Articles à livrer</h3>
            <table style='width: 100%; border-collapse: collapse;'>
                <thead>
                    <tr style='background: #f3f4f6;'>
                        <th style='padding: 8px; text-align: left;'>Produit</th>
                        <th style='padding: 8px; text-align: center;'>Quantité</th>
                    </tr>
                </thead>
                <tbody>
                    {$itemsHtml}
                </tbody>
            </table>
            
            <div style='margin-top: 20px; padding: 15px; background: #f3f4f6; border-radius: 5px;'>
                <p><strong>Adresse de livraison :</strong></p>
                <p>" . nl2br($order['shipping_address']) . "</p>
            </div>
            
            <div class='footer'>
                <p>Bon de livraison - " . APP_NAME . "</p>
            </div>
        </div>
        ";
    }
}