<?php
require_once __DIR__ . '/../repositories/ProductRepository.php';

class ProductService {
    private $repository;
    
    public function __construct() {
        $this->repository = new ProductRepository();
    }
    
    public function getAllProducts() {
        return $this->repository->getAll();
    }
    
    public function getProduct($id) {
        if (!$id || !is_numeric($id)) {
            throw new Exception("ID inválido");
        }
        
        $product = $this->repository->getById($id);
        if (!$product) {
            throw new Exception("Produto não encontrado");
        }
        
        return $product;
    }
    
    public function createProduct($data) {
        $this->validateProduct($data);
        return $this->repository->create($data);
    }
    
    public function updateProduct($id, $data) {
        $this->validateProduct($data);
        return $this->repository->update($id, $data);
    }
    
    public function deleteProduct($id) {
        $product = $this->getProduct($id); // Verifica se existe
        return $this->repository->delete($id);
    }
    
    private function validateProduct($data) {
        if (empty($data['name'])) {
            throw new Exception("Nome é obrigatório");
        }
        if (empty($data['price']) || $data['price'] <= 0) {
            throw new Exception("Preço deve ser maior que zero");
        }
    }
    
    public function uploadImage($file) {
        if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
            throw new Exception("Erro no upload da imagem");
        }
        
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (!in_array($file['type'], $allowedTypes)) {
            throw new Exception("Tipo de arquivo não permitido");
        }
        
        $uploadDir = __DIR__ . '/../../uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileName = time() . '_' . basename($file['name']);
        $uploadPath = $uploadDir . $fileName;
        
        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            throw new Exception("Erro ao salvar imagem");
        }
        
        return 'uploads/' . $fileName;
    }
}
?>