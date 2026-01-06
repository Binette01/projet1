<?php

// Récupère les produits depuis la BDD
require_once __DIR__ . '/../PROJET1/connexion_base.php'; // adapter le chemin si nécessaire

$produits = [];
try {
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT id, name, prix, quantite FROM produits'); // adapter le nom de la table/colonnes si besoin
    $produits = $stmt->fetchAll();
} catch (Exception $e) {
    error_log('Erreur récupération produits : ' . $e->getMessage());
    // $produits reste un tableau vide pour éviter l'erreur d'affichage
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Catalogue de Produits</h2>
    <?php if (empty($produits)): ?>
        <div class="alert alert-info">Aucun produit trouvé.</div>
    <?php endif; ?>
    <table class="table table-striped">
        <head>
            <tr>
                <th>Nom</th><th>Prix</th><th>Stock</th><th>Action</th>
            </tr>
        </head>
        <body>
            <?php foreach($produits as $produit): ?>
            <tr>
                <td><?= htmlspecialchars($produit['name'], ENT_QUOTES) ?></td>
                <td><?= htmlspecialchars($produit['prix'], ENT_QUOTES) ?> €</td>
                <td><?= htmlspecialchars($produit['quantite'], ENT_QUOTES) ?></td>
                <td><a href="details.php?id=<?= (int)$produit['id'] ?>" class="btn btn-info btn-sm">Détails</a></td>
            </tr>
            <?php endforeach; ?>
        </body>
    </table>
</body>
</html>