<?php
// ... Logique de récupération d'un seul produit via $_GET['id'] ...
?>
<div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <div class="bg-light p-5 text-center border">Image Produit</div>
        </div>
        <div class="col-md-6">
            <h2><?= htmlspecialchars($produit['name']) ?></h2>
            <p class="lead"><?= htmlspecialchars($produit['description']) ?></p>
            <hr>
            <h4>Prix : <?= $produit['prix'] ?> €</h4>
            <p>Disponibilité : <strong><?= $produit['quantite'] ?> unités</strong></p>
            <p>Catégorie : <span class="badge bg-secondary"><?= htmlspecialchars($produit['category_name']) ?></span></p>
            
            <a href="register.php" class="btn btn-primary mt-3">S'inscrire pour commander</a>
        </div>
    </div>
</div>