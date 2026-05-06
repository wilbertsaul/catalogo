-- Crear base de datos (ejecutar en phpMyAdmin o MySQL)
CREATE DATABASE IF NOT EXISTS catalogo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE catalogo;

-- Crear tabla de productos
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(255) NULL,
    nombre VARCHAR(255) NOT NULL,
    precio_unidad DECIMAL(10,2) NOT NULL,
    precio_mayor DECIMAL(10,2) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX idx_nombre (nombre),
    INDEX idx_codigo (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar algunos productos de ejemplo
INSERT INTO products (codigo, nombre, precio_unidad, precio_mayor, created_at, updated_at) VALUES
('P001', 'Arroz Costeño 1kg', 4.50, 4.20, NOW(), NOW()),
('P002', 'Azúcar Blanca 1kg', 3.80, 3.50, NOW(), NOW()),
('P003', 'Aceite Primor 1L', 8.50, 8.00, NOW(), NOW()),
('P004', 'Leche Gloria 1L', 4.20, 3.90, NOW(), NOW()),
('P005', 'Fideos Tallarín 500g', 2.50, 2.20, NOW(), NOW());
