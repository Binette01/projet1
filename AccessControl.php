<?php
class AccessControl {
    // Vérifie si l'utilisateur est connecté
    public static function isAuthenticated() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return isset($_SESSION['user_id']);
    }

    // Vérifie si l'utilisateur est Admin
    public static function isAdmin() {
        return self::isAuthenticated() && $_SESSION['role'] === 'Admin';
    }

    // Restreint l'accès aux administrateurs uniquement
    public static function requireAdmin() {
        if (!self::isAdmin()) {
            header("Location: formulaire.php");
            exit();
        }
    }
}
?>