-- Database creation
CREATE DATABASE IF NOT EXISTS invent;
USE invent;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50),
    quantity INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Data
INSERT INTO users (username, email, password_hash, role) VALUES 
('admin', 'admin@school.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'), -- password: password
('student', 'student@school.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user'); -- password: password

INSERT INTO products (name, description, price, category, quantity) VALUES
('Intro to PHP', 'A comprehensive guide to PHP programming using MySQL.', 49.99, 'Books', 10),
('Algebra II Textbook', 'Advanced high school algebra.', 89.50, 'Books', 5),
('Graphing Calculator', 'TI-84 Plus CE.', 120.00, 'Electronics', 20),
('Notebook Set', '5-pack spiral notebooks.', 15.00, 'Stationery', 50);
