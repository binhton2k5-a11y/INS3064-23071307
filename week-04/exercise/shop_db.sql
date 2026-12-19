-- =============================================================================
-- INS3064 - Week 04 - Exercise B: E-Commerce Product Database (shop_db)
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- =============================================================================

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

-- Categories table
CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Products table with price DECIMAL(10,2), default stock_qty, is_active flag, updated_at
CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NULL,
    product_name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL CHECK (price >= 0),
    stock_qty INT NOT NULL DEFAULT 0 CHECK (stock_qty >= 0),
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id)
        REFERENCES categories(category_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Bonus: Insert 4 categories and 8 products
INSERT INTO categories (category_name, description) VALUES
('Smartphones', 'Mobile phones and accessories'),
('Laptops', 'Portable computers for work and study'),
('Audio', 'Headphones, earbuds, and speakers'),
('Accessories', 'Cables, chargers, hubs, and peripherals');

INSERT INTO products (category_id, product_name, description, price, stock_qty, is_active) VALUES
(1, 'iPhone 15',          '128GB flagship smartphone',             799.00, 25, 1),
(1, 'iPhone 15 Pro',      '256GB titanium smartphone',            1099.00, 15, 1),
(2, 'MacBook Pro 14',     'Apple M3 laptop with 16GB RAM',        1599.00, 10, 1),
(2, 'ThinkPad X1 Carbon', 'Lightweight business ultrabook',       1399.00,  8, 1),
(3, 'AirPods Pro 2',      'Active noise cancelling earbuds',       249.00, 40, 1),
(3, 'Sony WH-1000XM5',    'Wireless over-ear headphones',          349.00, 18, 1),
(4, 'USB-C 7-in-1 Hub',   'HDMI, Ethernet, and USB 3.0 adapter',    49.00, 60, 1),
(4, 'Legacy Micro-USB',   'Discontinued older cable model',          9.99,  0, 0);

DESCRIBE categories;
DESCRIBE products;
