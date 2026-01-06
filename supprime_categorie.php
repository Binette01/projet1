<?php
session_start();
// Seul l'administrateur peut effectuer cette action [cite: 23, 82]
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    die("Accès refusé.");
}

require_once 'Database.php';
require_once 'Categorie.php';

if (isset($_GET['id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $categorie = new Categorie($db);

    $result = $categorie->delete($_GET['id']);

    // Redirection avec un message flash
    header("Location: manage_categories.php?status=" . ($result['status'] ? 'success' : 'error') . "&msg=" . urlencode($result['message']));
    exit();
}
?>