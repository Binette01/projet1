<?php
require_once 'Database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // 1. Création de l'Administrateur par défaut [cite: 23, 79]
    $pass_admin = password_hash('admin123', PASSWORD_BCRYPT); // [cite: 24, 48]
    $sql_user = "INSERT INTO Utilisateur (username, email, password, role) 
                 VALUES ('admin', 'admin@projet.com', :pass, 'Admin')";
    $stmtUser = $db->prepare($sql_user);
    $stmtUser->execute([':pass' => $pass_admin]);
    echo "Admin créé : login 'admin', password 'admin123'<br>";

    // 2. Création des Catégories [cite: 31, 51]
    $categories = [
        ['Informatique', 'Ordinateurs et accessoires'],
        ['Téléphonie', 'Smartphones et tablettes'],
        ['Audio', 'Casques et enceintes']
    ];
    $stmtCat = $db->prepare("INSERT INTO Categories (name, description) VALUES (?, ?)");
    foreach ($categories as $cat) {
        $stmtCat->execute($cat);
    }
    echo "Catégories créées.<br>";

    // 3. Création des Produits de test [cite: 26, 54]
    $produits = [
        ['MacBook Air', 'Puce M2, 8Go RAM', 1200.00, 10, 1],
        ['iPhone 15', '128Go Noir', 900.00, 15, 2],
        ['AirPods Pro', 'Réduction de bruit', 250.00, 30, 3]
    ];
    $stmtProd = $db->prepare("INSERT INTO Produits (name, description, prix, quantite, categorie_id) VALUES (?, ?, ?, ?, ?)");
    foreach ($produits as $prod) {
        $stmtProd->execute($prod);
    }
    echo "Produits ajoutés avec succès !";

} catch (Exception $e) {
    echo "Erreur ou données déjà présentes : " . $e->getMessage();
}
?>