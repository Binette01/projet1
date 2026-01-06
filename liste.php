<?php
require_once 'Database.php';
require_once 'Produit.php';

$database = new Database();
$db = $database->getConnection();
$produitObj = new Produit($db);
$produits = $produitObj->readAll(); // Récupère le catalogue complet [cite: 54]
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Catalogue des Produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h1 class="mb-4">Notre Catalogue</h1>
        <div class="row">
            <?php foreach($produits as $p): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                            <h6 class="card-subtitle mb-2 text-muted">
                                Catégorie : <?= htmlspecialchars($p['category_name']) ?>
                            </h6>
                            <p class="card-text text-truncate"><?= htmlspecialchars($p['description']) ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-primary fs-5"><?= $p['prix'] ?> €</span>
                                <small class="<?= $p['quantite'] > 0 ? 'text-success' : 'text-danger' ?>">
                                    Stock : <?= $p['quantite'] ?>
                                </small>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top-0">
                            <a href="produit_details.php?id=<?= $p['id'] ?>" class="btn btn-outline-info w-100">Voir les détails</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>