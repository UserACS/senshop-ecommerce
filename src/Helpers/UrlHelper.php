<?php
/**
 * Fichier: src/Helpers/UrlHelper.php
 * Helper pour la génération des URLs
 * CRÉÉ: centralise la logique d'URL pour éviter les incohérences
 */

if (!function_exists('product_image_url')) {
    /**
     * Retourne l'URL complète d'une image produit
     * Fonctionne peu importe ce qui est stocké en base :
     * - "/uploads/products/image.jpg"
     * - "image.jpg"
     * - null ou vide → retourne null
     */
    function product_image_url($image_url) {
        if (empty($image_url)) {
            return null;
        }
        return APP_URL . '/public/uploads/products/' . basename($image_url);
    }

    /**
     * Retourne l'URL complète d'une image quelconque depuis public/uploads/
     */
    function upload_url($path) {
        if (empty($path)) {
            return null;
        }
        return APP_URL . '/public' . '/' . ltrim($path, '/');
    }

    /**
     * Retourne une URL de route
     */
    function route($path) {
        return APP_URL . '/' . ltrim($path, '/');
    }
}
