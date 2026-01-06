<?php

// ...existing code...
class Produit {
    public PDO $conn;
    public string $table = 'produits'; // adapter si nécessaire

    public function __construct(PDO $pdo) {
        $this->conn = $pdo;
    }

    public function create(string $name, ?string $description, float $prix, int $quantite, ?int $categorie_id): bool {
        $query = "INSERT INTO {$this->table} (name, description, prix, quantite, categorie_id) VALUES (:name, :description, :prix, :quantite, :categorie_id)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':prix' => $prix,
            ':quantite' => $quantite,
            ':categorie_id' => $categorie_id
        ]);
    }

    public function readAll(): array {
        $query = "SELECT p.*, c.name as category_name FROM {$this->table} p LEFT JOIN categories c ON p.categorie_id = c.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function readById(int $id): ?array {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function update(int $id, string $name, ?string $description, float $prix, int $quantite, ?int $categorie_id): bool {
        $query = "UPDATE {$this->table} SET name = :name, description = :description, prix = :prix, quantite = :quantite, categorie_id = :categorie_id WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':prix' => $prix,
            ':quantite' => $quantite,
            ':categorie_id' => $categorie_id,
            ':id' => $id
        ]);
    }

    public function delete(int $id): bool {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([':id' => $id]);
    }
}
// ...existing code...