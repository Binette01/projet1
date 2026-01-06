<?php
class Dashboard {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Récupérer les statistiques globales 
    public function getStats() {
        $stats = [];
        
        // Nombre total de produits 
        $stats['total_produits'] = $this->conn->query("SELECT COUNT(*) FROM Produits")->fetchColumn();
        
        // Nombre total de catégories 
        $stats['total_categories'] = $this->conn->query("SELECT COUNT(*) FROM Categories")->fetchColumn();
        
        // Nombre total d'utilisateurs 
        $stats['total_utilisateurs'] = $this->conn->query("SELECT COUNT(*) FROM Utilisateur")->fetchColumn();
        
        return $stats;
    }

    // Récupérer les activités récentes (derniers produits ajoutés) 
    public function getRecentActivities() {
        $query = "SELECT name, created_at FROM Produits ORDER BY created_at DESC LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
