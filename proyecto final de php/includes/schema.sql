CREATE DATABASE IF NOT EXISTS fox_den_db;
USE fox_den_db;

-- Clear old data
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS productos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;

-- Table for users
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table for product categories
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion TEXT
);

-- Table for products
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    categoria_id INT,
    imagen_url VARCHAR(255),
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

-- Table for orders
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    total DECIMAL(10, 2) NOT NULL,
    estado ENUM('pendiente', 'completado', 'cancelado') DEFAULT 'pendiente',
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Sample data
INSERT INTO categorias (nombre, descripcion) VALUES 
('Hamburguesas', 'Deliciosas hamburguesas gourmet'),
('Pizzas', 'Pizzas artesanales con ingredientes frescos'),
('Bebidas', 'Refrescos y bebidas naturales'),
('Complementos', 'Acompañamientos perfectos para tu comida');

INSERT INTO productos (nombre, descripcion, precio, categoria_id, imagen_url) VALUES 
('Cheddar Fox Burger', 'Doble carne angus, queso cheddar fundido, cebolla caramelizada y salsa secreta Fox.', 12.99, 1, 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?q=80&w=500'),
('Spicy Wolf Burger', 'Carne con jalapeños, queso pepper jack y salsa brava.', 11.50, 1, 'https://images.unsplash.com/photo-1594212699903-ec8a3eca50f5?q=80&w=500'),
('Pizza Den Special', 'Pepperoni crocante, champiñones frescos y mezcla de 3 quesos.', 14.50, 2, 'https://images.unsplash.com/photo-1513104890138-7c749659a591?q=80&w=500'),
('Veggie Forest Pizza', 'Pimientos, cebolla morada, aceitunas y albahaca fresca.', 13.00, 2, 'https://images.unsplash.com/photo-1571407970349-bc81e7e96d47?q=80&w=500'),
('Foxy Fries', 'Papas rústicas con topping de tocino, queso derretido y cebollín.', 6.99, 4, 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?q=80&w=500'),
('Onion rings', 'Aros de cebolla crocantes con salsa BBQ.', 5.50, 4, 'https://images.unsplash.com/photo-1639024471283-03518883512d?q=80&w=500'),
('Limonada Fox', 'Limonada natural con un toque de menta y jengibre.', 3.50, 3, 'https://images.unsplash.com/photo-1523473827533-2a64d0d36748?q=80&w=500'),
('Refresco 500ml', 'Coca-Cola, Fanta o Sprite.', 2.50, 3, 'https://images.unsplash.com/photo-1622483767028-3f66f32aef97?q=80&w=500');

INSERT INTO usuarios (username, password, email, role) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@foxden.com', 'admin'); -- password: password
