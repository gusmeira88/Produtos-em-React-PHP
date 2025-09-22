<?php
require_once __DIR__ . '/../services/ProductService.php';

class ProductController {
    private $service;
    
    public function __construct() {
        $this->service = new ProductService();
    }
    
    public function index() {
        try {
            $products = $this->service->getAllProducts();
            $this->jsonResponse(['success' => true, 'data' => $products]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
    
    public function show($id) {
        try {
            $product = $this->service->getProduct($id);
            $this->jsonResponse(['success' => true, 'data' => $product]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 404);
        }
    }
    
    public function store() {
        try {
            $data = $this->getRequestData();
            

            if (isset($_FILES['image'])) {
                $data['image'] = $this->service->uploadImage($_FILES['image']);
            }
            
            $id = $this->service->createProduct($data);
            $this->jsonResponse(['success' => true, 'data' => ['id' => $id]], 201);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
    
    public function update($id) {
        try {
            $data = $this->getRequestData();
            

            if (isset($_FILES['image'])) {
                $data['image'] = $this->service->uploadImage($_FILES['image']);
            }
            
            $this->service->updateProduct($id, $data);
            $this->jsonResponse(['success' => true]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
    
    public function destroy($id) {
        try {
            $this->service->deleteProduct($id);
            $this->jsonResponse(['success' => true]);
        } catch (Exception $e) {
            $this->jsonResponse(['success' => false, 'error' => $e->getMessage()], 400);
        }
    }
    
    private function getRequestData() {
        //
        if ($_SERVER['CONTENT_TYPE'] && strpos($_SERVER['CONTENT_TYPE'], 'multipart/form-data') !== false) {
            return $_POST;
        }
        
        // Para JSON
        $input = file_get_contents('php://input');
        $data = json_decode($input, true);
        return $data ?: [];
    }
    
    private function jsonResponse($data, $status = 200) {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}
?>