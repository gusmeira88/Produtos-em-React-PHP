<?php
require_once __DIR__ . '/../../config/database.php';

class ProductRepository {
    private $db;
    
    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
    }
    
    public function getAll() {
        try {
            $query = "SELECT * FROM products ORDER BY created_at DESC";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            throw new Exception("Erro ao buscar produtos: " . $e->getMessage());
        }
    }
    
    public function getById($id) {
        try {
            $query = "SELECT * FROM products WHERE id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            throw new Exception("Erro ao buscar produto: " . $e->getMessage());
        }
    }
    
    public function create($data) {
        try {
            $query = "INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($query);
            $stmt->execute([
                $data['name'],
                $data['description'] ?? '',
                $data['price'],
                $data['image'] ?? null
            ]);
            return $this->db->lastInsertId();
        } catch(PDOException $e) {
            throw new Exception("Erro ao criar produto: " . $e->getMessage());
        }
    }
    
    public function update($id, $data) {
        try {
            $query = "UPDATE products SET name = ?, description = ?, price = ?, image = ?, updated_at = NOW() WHERE id = ?";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([
                $data['name'],
                $data['description'] ?? '',
                $data['price'],
                $data['image'] ?? null,
                $id
            ]);
        } catch(PDOException $e) {
            throw new Exception("Erro ao atualizar produto: " . $e->getMessage());
        }
    }
    
    public function delete($id) {
        try {
            $query = "DELETE FROM products WHERE id = ?";
            $stmt = $this->db->prepare($query);
            return $stmt->execute([$id]);
        } catch(PDOException $e) {
            throw new Exception("Erro ao excluir produto: " . $e->getMessage());
        }
    }
}
?>