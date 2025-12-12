<?php
/**
 * Fonctions utilitaires pour la validation des données d'entrée
 */

/**
 * Valide qu'un champ est requis et non vide
 */
function validateRequired($value, $fieldName) {
    if (empty(trim($value))) {
        return "Le champ $fieldName est requis.";
    }
    return null;
}

/**
 * Valide le format d'une adresse email
 */
function validateEmail($email) {
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return "Adresse email invalide.";
    }
    return null;
}

/**
 * Valide la longueur d'une chaîne
 */
function validateLength($value, $min, $max, $fieldName) {
    $len = strlen(trim($value));
    if ($len < $min || $len > $max) {
        return "Le champ $fieldName doit contenir entre $min et $max caractères.";
    }
    return null;
}

/**
 * Valide qu'un entier est positif
 */
function validatePositiveInt($value, $fieldName) {
    if (!is_numeric($value) || $value <= 0) {
        return "Le champ $fieldName doit être un nombre entier positif.";
    }
    return null;
}

/**
 * Valide qu'une valeur est dans une liste autorisée
 */
function validateInArray($value, $allowed, $fieldName) {
    if (!in_array($value, $allowed)) {
        return "Le champ $fieldName doit être l'une des valeurs suivantes : " . implode(', ', $allowed);
    }
    return null;
}

/**
 * Nettoie une chaîne de caractères
 */
function sanitizeString($value) {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

/**
 * Valide une date au format YYYY-MM-DD
 */
function validateDate($date, $fieldName) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) {
        return "Le champ $fieldName doit être une date valide au format YYYY-MM-DD.";
    }
    return null;
}
?>
