-- Script de criação do banco de dados para o projeto Delivery
-- Executar via MySQL do XAMPP

-- Criar o banco
DROP DATABASE IF EXISTS delivery;
CREATE DATABASE delivery;
USE delivery;

-- Tabela 1: Admin do Sistema
CREATE TABLE admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabela 2: Categorias
CREATE TABLE categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    ativo TINYINT DEFAULT 1
);

-- Tabela 3: Produtos
CREATE TABLE produtos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    categoria_id INT,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(8,2) NOT NULL,
    disponivel TINYINT DEFAULT 1,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Tabela 4: Pedidos
CREATE TABLE pedidos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    cliente_nome VARCHAR(100) NOT NULL,
    cliente_telefone VARCHAR(20) NOT NULL,
    endereco TEXT NOT NULL,
    itens TEXT NOT NULL,
    total DECIMAL(8,2) NOT NULL,
    status VARCHAR(20) DEFAULT 'pendente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Inserir admin padrão (senha: admin123)
INSERT INTO admin_users (username, password) VALUES 
('admin', '$2y$10$WEWfg7IlsHP870ei10q2KOJBD52G0Uqu0S11n6rJiLf3Y9Jor450W');

-- Inserir algumas categorias de exemplo
INSERT INTO categorias (nome) VALUES 
('Lanches'),
('Bebidas'),
('Sobremesas'),
('Pizzas');

-- Inserir alguns produtos de exemplo
INSERT INTO produtos (categoria_id, nome, preco) VALUES 
(1, 'Hambúrguer Clássico', 15.90),
(1, 'X-Bacon', 18.50),
(1, 'X-Tudo', 22.90),
(2, 'Coca-Cola 350ml', 4.50),
(2, 'Suco de Laranja', 6.00),
(3, 'Pudim', 7.50),
(3, 'Brigadeiro', 3.00),
(4, 'Pizza Margherita', 25.90),
(4, 'Pizza Calabresa', 28.90);

-- Verificar se tudo foi criado
SHOW TABLES;
SELECT 'Banco criado com sucesso!' as status;