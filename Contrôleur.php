<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validation des entrées côté serveur 
    $name = htmlspecialchars($_POST['name']); 
    $prix = floatval($_POST['prix']);
    $quantite = intval($_POST['quantite']);
    $cat_id = intval($_POST['categorie_id']);
    
    $produit = new Produit($db);
    if ($produit->create($name, $_POST['description'], $prix, $quantite, $cat_id)) { 
        header("Location: manage_products.php?success=1");
    } else {
        echo "Erreur lors de l'ajout.";
    }
}