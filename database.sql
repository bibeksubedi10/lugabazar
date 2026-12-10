-- Create Database
CREATE DATABASE IF NOT EXISTS lugabazar
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE lugabazar;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NULL,
    first_name VARCHAR(100) NULL,
    last_name VARCHAR(100) NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(30) NULL,
    address TEXT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255), -- path to product image
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Cart Table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert sample products
INSERT INTO products (name, description, price, image, category)
VALUES
('Traditional Saree', 'Beautiful red saree with golden border', 4500.00, 'images/saree1.jpg', 'Women'),
('Daura Suruwal', 'Classic Nepali men''s wear', 3500.00, 'images/daura1.jpg', 'Men'),
('Kurta Set', 'Stylish kurta set for festive occasions', 2800.00, 'images/kurta1.jpg', 'Women'),
('Jacket', 'Modern casual jacket for winter', 3200.00, 'images/jacket1.jpg', 'Men');

-- Insert default admin user
INSERT INTO users (name, email, password, role)
VALUES 
('Admin User', 'admin@lugabazar.com', '$2y$10$RcWNfyC7u8IfZ0KELJy.U.iW7idh6NxXZdk4quMRfgNbmRQHTjsSm', 'admin');

