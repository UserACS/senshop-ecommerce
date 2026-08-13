<?php
/**
 * Fichier: src/Helpers/EmailHelper.php
 * Gestion des emails avec PHPMailer
 */

namespace Senshop\Helpers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class EmailHelper {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        
        // Configuration SMTP
        $this->mail->isSMTP();
        $this->mail->Host = MAIL_HOST;
        $this->mail->Port = MAIL_PORT;
        $this->mail->SMTPAuth = true;
        $this->mail->Username = MAIL_USERNAME;
        $this->mail->Password = MAIL_PASSWORD;
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        
        // Expéditeur
        $this->mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $this->mail->isHTML(true);
        $this->mail->CharSet = 'UTF-8';
    }
    
    /**
     * Envoie un email de confirmation de commande
     */
    public function sendOrderConfirmation($order, $items) {
        try {
            $this->mail->addAddress($order['email'], $order['full_name']);
            $this->mail->Subject = 'Confirmation de commande #' . $order['order_number'];
            
            $html = $this->buildOrderConfirmationHtml($order, $items);
            $this->mail->Body = $html;
            $this->mail->AltBody = strip_tags($html);
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Erreur email: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    /**
     * Envoie un email de notification de livraison
     */
    public function sendDeliveryNotification($order, $delivery) {
        try {
            $this->mail->addAddress($order['email'], $order['full_name']);
            $this->mail->Subject = 'Votre commande #' . $order['order_number'] . ' est en cours de livraison';
            
            $html = $this->buildDeliveryNotificationHtml($order, $delivery);
            $this->mail->Body = $html;
            $this->mail->AltBody = strip_tags($html);
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Erreur email: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    /**
     * Envoie un email de bienvenue
     */
    public function sendWelcomeEmail($user) {
        try {
            $this->mail->addAddress($user['email'], $user['full_name']);
            $this->mail->Subject = 'Bienvenue sur ' . APP_NAME;
            
            $html = $this->buildWelcomeEmailHtml($user);
            $this->mail->Body = $html;
            $this->mail->AltBody = strip_tags($html);
            
            return $this->mail->send();
        } catch (Exception $e) {
            error_log("Erreur email: " . $this->mail->ErrorInfo);
            return false;
        }
    }
    
    /**
     * Construit le HTML de confirmation de commande
     */
    private function buildOrderConfirmationHtml($order, $items) {
        $itemsHtml = '';
        foreach ($items as $item) {
            $itemsHtml .= "
                <tr>
                    <td style='padding: 8px; border-bottom: 1px solid #eee;'>{$item['name']}</td>
                    <td style='padding: 8px; border-bottom: 1px solid #eee; text-align: center;'>{$item['quantity']}</td>
                    <td style='padding: 8px; border-bottom: 1px solid #eee; text-align: right;'>" . number_format($item['unit_price'], 0, ',', ' ') . " FCFA</td>
                    <td style='padding: 8px; border-bottom: 1px solid #eee; text-align: right;'>" . number_format($item['total_price'], 0, ',', ' ') . " FCFA</td>
                </tr>
            ";
        }
        
        $html = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1a56db; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .total { font-size: 18px; font-weight: bold; color: #1a56db; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Confirmation de commande</h1>
                </div>
                <div class='content'>
                    <p>Bonjour <strong>{$order['full_name']}</strong>,</p>
                    <p>Votre commande <strong>#{$order['order_number']}</strong> a été confirmée.</p>
                    <p><strong>Date :</strong> " . date('d/m/Y H:i', strtotime($order['created_at'])) . "</p>
                    <p><strong>Méthode de paiement :</strong> {$order['payment_method']}</p>
                    
                    <h3>Détails de la commande</h3>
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
                                <td colspan='3' style='padding: 8px; text-align: right;'><strong>Sous-total</strong></td>
                                <td style='padding: 8px; text-align: right;'>" . number_format($order['total_amount'] + $order['discount_amount'] - $order['shipping_fee'], 0, ',', ' ') . " FCFA</td>
                            </tr>
                            <tr>
                                <td colspan='3' style='padding: 8px; text-align: right;'>Livraison</td>
                                <td style='padding: 8px; text-align: right;'>" . number_format($order['shipping_fee'], 0, ',', ' ') . " FCFA</td>
                            </tr>
                            " . ($order['discount_amount'] > 0 ? "
                            <tr>
                                <td colspan='3' style='padding: 8px; text-align: right;'>Réduction</td>
                                <td style='padding: 8px; text-align: right; color: #dc2626;'>-" . number_format($order['discount_amount'], 0, ',', ' ') . " FCFA</td>
                            </tr>
                            " : "") . "
                            <tr style='font-size: 18px; font-weight: bold;'>
                                <td colspan='3' style='padding: 8px; text-align: right;'>Total</td>
                                <td style='padding: 8px; text-align: right; color: #1a56db;'>" . number_format($order['total_amount'], 0, ',', ' ') . " FCFA</td>
                            </tr>
                        </tfoot>
                    </table>
                    
                    <h3>Adresse de livraison</h3>
                    <p>" . nl2br($order['shipping_address']) . "</p>
                    
                    <p style='margin-top: 20px;'>
                        <a href='" . APP_URL . "/orders/{$order['id']}' style='background: #1a56db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>
                            Suivre ma commande
                        </a>
                    </p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . APP_NAME . " - Tous droits réservés</p>
                    <p>Cet email a été envoyé automatiquement, merci de ne pas y répondre.</p>
                </div>
            </div>
        </body>
        </html>
        ";
        
        return $html;
    }
    
    /**
     * Construit le HTML de notification de livraison
     */
    private function buildDeliveryNotificationHtml($order, $delivery) {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #16a34a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .tracking { background: #f3f4f6; padding: 15px; border-radius: 5px; text-align: center; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Votre commande est en route !</h1>
                </div>
                <div class='content'>
                    <p>Bonjour <strong>{$order['full_name']}</strong>,</p>
                    <p>Votre commande <strong>#{$order['order_number']}</strong> est en cours de livraison.</p>
                    
                    <div class='tracking'>
                        <p><strong>Numéro de suivi :</strong> {$delivery['tracking_number']}</p>
                        <p><strong>Statut :</strong> {$delivery['delivery_status']}</p>
                    </div>
                    
                    <p>Vous pouvez suivre votre commande en cliquant sur le lien ci-dessous :</p>
                    <p style='text-align: center;'>
                        <a href='" . APP_URL . "/orders/{$order['id']}' style='background: #16a34a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>
                            Suivre ma commande
                        </a>
                    </p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . APP_NAME . " - Tous droits réservés</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
    
    /**
     * Construit le HTML de bienvenue
     */
    private function buildWelcomeEmailHtml($user) {
        return "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1a56db; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; }
                .footer { text-align: center; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>Bienvenue sur " . APP_NAME . " !</h1>
                </div>
                <div class='content'>
                    <p>Bonjour <strong>{$user['full_name']}</strong>,</p>
                    <p>Nous sommes ravis de vous compter parmi nos clients !</p>
                    <p>Sur " . APP_NAME . ", vous pouvez :</p>
                    <ul>
                        <li>Découvrir notre catalogue de produits</li>
                        <li>Passer des commandes en toute sécurité</li>
                        <li>Payer avec Wave, Orange Money ou Free Money</li>
                        <li>Suivre vos livraisons en temps réel</li>
                        <li>Gagner des points de fidélité</li>
                    </ul>
                    <p style='text-align: center;'>
                        <a href='" . APP_URL . "/shop' style='background: #1a56db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>
                            Commencer mes achats
                        </a>
                    </p>
                </div>
                <div class='footer'>
                    <p>&copy; " . date('Y') . " " . APP_NAME . " - Tous droits réservés</p>
                </div>
            </div>
        </body>
        </html>
        ";
    }
}