<?php
// Fichier : PasswordService.php

class PasswordService {
    /**
     * Vérifie si le mot de passe respecte les recommandations de la CNIL.
     */
    public function isValidCnil(string $password): bool {
        if (strlen($password) < 12) return false; // Longueur
        if (!preg_match('/[a-z]/', $password)) return false; // Minuscule
        if (!preg_match('/[A-Z]/', $password)) return false; // Majuscule
        if (!preg_match('/[0-9]/', $password)) return false; // Chiffre
        if (!preg_match('/[^a-zA-Z0-9]/', $password)) return false; // Caractère spécial
        
        return true;
    }
}
?>