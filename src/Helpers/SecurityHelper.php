<?php
/**
 * Fichier: src/Helpers/SecurityHelper.php
 * Fonctions de sécurité
 */

namespace Senshop\Helpers;

class SecurityHelper {
    /**
     * Nettoie une chaîne pour éviter XSS
     */
    public static function escape($string) {
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Hashage sécurisé d'un mot de passe
     */
    public static function hashPassword($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
    
    /**
     * Vérification d'un mot de passe
     */
    public static function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Génère un token CSRF
     */
    public static function generateCsrfToken() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $token = bin2hex(random_bytes(32));
        $_SESSION[CSRF_TOKEN_NAME] = $token;
        return $token;
    }
    
    /**
     * Vérifie un token CSRF
     */
    public static function verifyCsrfToken($token) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
            return false;
        }
        return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }
    
    /**
     * Valide un email
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    
    /**
     * Valide un numéro de téléphone sénégalais
     */
    public static function validateSenegalPhone($phone) {
        return preg_match('/^(77|78|76|75|70)[0-9]{7}$/', $phone);
    }
    
    /**
     * Nettoyer l'input utilisateur
     */
    public static function sanitizeInput($data) {
        if (is_array($data)) {
            return array_map([self::class, 'sanitizeInput'], $data);
        }
        return trim(strip_tags($data));
    }
    
    /**
     * Valide un montant (positif, décimal)
     */
    public static function validateAmount($amount) {
        return is_numeric($amount) && $amount > 0;
    }
    
    /**
     * Génère un token unique
     */
    public static function generateToken($length = 32) {
        return bin2hex(random_bytes($length));
    }
    
    /**
     * Échappe une chaîne pour les requêtes SQL (complément à PDO)
     */
    public static function escapeSql($string) {
        return addslashes($string);
    }
}