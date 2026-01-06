<?php
require_once 'AccessControl.php';
AccessControl::requireAdmin(); // Seul l'admin accède à cette page 

$categorieObj = new Categorie($db);
$categories = $categorieObj->getAllCategories();
?>

<div class="container mt-5">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3>Ajouter un nouveau produit</h3>
        </div>
        <div class="card-body">
            <form action="process_add_product.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nom du produit</label>
                    [cite_start]<input type="text" name="name" class="form-control" required> 
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    [cite_start]<textarea name="description" class="form-control" rows="3"></textarea> 
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Prix (€)</label>
                        [cite_start]<input type="number" step="0.01" name="prix" class="form-control" required> 
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Quantité en stock</label>
                        [cite_start]<input type="number" name="quantite" class="form-control" required> 
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Catégorie</label>
                    <select name="categorie_id" class="form-select" required>
                        <option value="">-- Sélectionner une catégorie --</option>
                        <?php foreach($categories as $cat): ?>
                            [cite_start]<option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option> 
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Enregistrer le produit</button>
                <a href="admin_dashboard.php" class="btn btn-secondary">Annuler</a>
            </form>
        </div>
    </div>
</div>