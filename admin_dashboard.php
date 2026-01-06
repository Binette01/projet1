<?php
session_start();
// Vérification de sécurité : accès restreint à l'admin [cite: 23, 38]
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

require_once 'Database.php';
require_once 'Dashboard.php';

$database = new Database();
$db = $database->getConnection();
$dashboard = new Dashboard($db);

$stats = $dashboard->getStats();
$recent_products = $dashboard->getRecentActivities();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de Bord Administrateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <span class="navbar-brand">Admin Panel - Gestion de Stock</span>
        <a href="logout.php" class="btn btn-outline-danger">Déconnexion</a>
    </div>
</nav>

<div class="container">
    [cite_start]<h2 class="mb-4">Statistiques Globales [cite: 35]</h2>
    
    <div class="row text-white">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary p-3">
                <h5>Produits</h5>
                <div class="display-6"><?php echo $stats['total_produits']; ?></div>
                <a href="manage_products.php" class="text-white mt-2 d-block">Gérer les produits →</a>
            </div>
        </div>
        
        <div class="col-md-4 mb-3">
            <div class="card bg-success p-3">
                <h5>Catégories</h5>
                <div class="display-6"><?php echo $stats['total_categories']; ?></div>
                <a href="manage_categories.php" class="text-white mt-2 d-block">Gérer les catégories →</a>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card bg-warning p-3">
                <h5>Utilisateurs</h5>
                <div class="display-6"><?php echo $stats['total_utilisateurs']; ?></div>
                <a href="view_users.php" class="text-white mt-2 d-block">Voir les utilisateurs →</a>
            </div>
        </div>
    </div>

    <div class="row mt-5">
        <div class="col-md-12">
            [cite_start]<h3>Activités Récentes [cite: 36]</h3>
            <div class="card">
                <ul class="list-group list-group-flush">
                    <?php foreach($recent_products as $product): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            Nouveau produit ajouté : <strong><?php echo htmlspecialchars($product['name']); ?></strong>
                            <small class="text-muted"><?php echo $product['created_at']; ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

</body>
</html>