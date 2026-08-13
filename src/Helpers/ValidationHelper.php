<?php
/**
 * Fichier: src/Helpers/ValidationHelper.php
 * Validation des données
 */

namespace Senshop\Helpers;

class ValidationHelper {
    private $errors = [];
    private $data = [];
    
    public function __construct($data) {
        $this->data = $data;
    }
    
    /**
     * Valide qu'un champ est requis
     */
    public function required($field, $message = null) {
        if (!isset($this->data[$field]) || trim($this->data[$field]) === '') {
            $this->errors[$field] = $message ?? "Le champ $field est requis";
        }
        return $this;
    }
    
    /**
     * Valide qu'un champ est un email valide
     */
    public function email($field, $message = null) {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = $message ?? "L'email n'est pas valide";
        }
        return $this;
    }
    
    /**
     * Valide la longueur d'un champ
     */
    public function minLength($field, $min, $message = null) {
        if (isset($this->data[$field]) && strlen($this->data[$field]) < $min) {
            $this->errors[$field] = $message ?? "Le champ $field doit contenir au moins $min caractères";
        }
        return $this;
    }
    
    public function maxLength($field, $max, $message = null) {
        if (isset($this->data[$field]) && strlen($this->data[$field]) > $max) {
            $this->errors[$field] = $message ?? "Le champ $field doit contenir au maximum $max caractères";
        }
        return $this;
    }
    
    /**
     * Valide qu'un champ est numérique
     */
    public function numeric($field, $message = null) {
        if (isset($this->data[$field]) && !is_numeric($this->data[$field])) {
            $this->errors[$field] = $message ?? "Le champ $field doit être numérique";
        }
        return $this;
    }
    
    /**
     * Valide qu'un champ est un entier
     */
    public function integer($field, $message = null) {
        if (isset($this->data[$field]) && !filter_var($this->data[$field], FILTER_VALIDATE_INT)) {
            $this->errors[$field] = $message ?? "Le champ $field doit être un entier";
        }
        return $this;
    }
    
    /**
     * Valide qu'un champ est dans une liste de valeurs
     */
    public function in($field, $values, $message = null) {
        if (isset($this->data[$field]) && !in_array($this->data[$field], $values)) {
            $this->errors[$field] = $message ?? "La valeur du champ $field n'est pas valide";
        }
        return $this;
    }
    
    /**
     * Valide la confirmation d'un champ (ex: mot de passe)
     */
    public function confirm($field, $confirmField, $message = null) {
        if (isset($this->data[$field]) && isset($this->data[$confirmField])) {
            if ($this->data[$field] !== $this->data[$confirmField]) {
                $this->errors[$field] = $message ?? "Les champs ne correspondent pas";
            }
        }
        return $this;
    }
    
    /**
     * Vérifie si la validation est passée
     */
    public function passes() {
        return empty($this->errors);
    }
    
    /**
     * Récupère les erreurs
     */
    public function errors() {
        return $this->errors;
    }
    
    /**
     * Récupère les données validées
     */
    public function validated() {
        return $this->data;
    }
}