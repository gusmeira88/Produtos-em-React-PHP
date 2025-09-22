CREATE DATABASE produto_crud;
USE produto_crud;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Dados de exemplo
INSERT INTO products (name, description, price) VALUES 
('Produto A', 'Descrição do produto A', 99.99),
('Produto B', 'Descrição do produto B', 149.90),
('Produto C', 'Descrição do produto C', 29.90);