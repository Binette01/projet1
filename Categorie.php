<?php
class Categorie {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function delete($id) {
        // 1. Vérification : y a-t-il des produits associés ? 
        $checkQuery = "SELECT COUNT(*) FROM Produits WHERE categorie_id = ?";
        $stmtCheck = $this->conn->prepare($checkQuery);
        $stmtCheck->execute([$id]);
        $count = $stmtCheck->fetchColumn();

        if ($count > 0) {
            // Suppression impossible s'il y a des produits 
            return [
                'status' => false, 
                'message' => "Suppression impossible : $count produit(s) sont encore liés à cette catégorie."
            ];
        }

        // 2. Si aucune produit associé, procéder à la suppression 
        $query = "DELETE FROM Categories WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        
        if ($stmt->execute([$id])) {
            return ['status' => true, 'message' => "La catégorie a été supprimée avec succès."];
        }

        return ['status' => false, 'message' => "Une erreur est survenue lors de la suppression."];
    }
    public function getAllCategories() {
    $query = "SELECT id, name FROM Categories ORDER BY name ASC"; 
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
?>