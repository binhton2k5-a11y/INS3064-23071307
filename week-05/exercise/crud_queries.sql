-- =============================================================================
-- INS3064 - Week 05 - Exercise A: Basic SQL CRUD Operations on shop_db
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- =============================================================================

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE categories (
    category_id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT
) ENGINE=InnoDB;

CREATE TABLE products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock_qty INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_w5_products_cat FOREIGN KEY (category_id)
        REFERENCES categories(category_id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO categories (category_id, category_name, description) VALUES
(1, 'Smartphones', 'Mobile phones'),
(2, 'Laptops', 'Notebook computers'),
(3, 'Audio', 'Headphones and speakers'),
(4, 'Accessories', 'Chargers, hubs, and peripherals');

-- 1. INSERT: Add 10 products across categories
INSERT INTO products (category_id, product_name, price, stock_qty, is_active) VALUES
(1, 'iPhone 15',          799.00, 25, 1),
(1, 'iPhone 15 Pro',     1099.00, 15, 1),
(1, 'Samsung Galaxy S24', 849.00, 20, 1),
(2, 'MacBook Pro 14',    1599.00, 10, 1),
(2, 'Dell XPS 13',       1199.00, 12, 1),
(3, 'AirPods Pro 2',      249.00, 40, 1),
(3, 'Sony WH-1000XM5',    349.00, 18, 1),
(4, 'USB-C 7-in-1 Hub',    49.00, 60, 1),
(4, 'GaN 65W Charger',     39.00, 75, 1),
(4, 'Old VGA Adapter',     12.00,  0, 0);

-- 2. SELECT with WHERE > (expensive products over $500)
SELECT product_id, product_name, price, stock_qty
FROM products
WHERE price > 500.00
ORDER BY price DESC;

-- 3. SELECT with BETWEEN (mid-range products $100 to $900)
SELECT product_id, product_name, price
FROM products
WHERE price BETWEEN 100.00 AND 900.00
ORDER BY price ASC;

-- 4. SELECT with LIKE '%Pro%'
SELECT product_id, product_name, price
FROM products
WHERE product_name LIKE '%Pro%';

-- 5. SELECT with IN (1, 4)
SELECT product_id, product_name, category_id, price
FROM products
WHERE category_id IN (1, 4)
ORDER BY category_id, product_name;

-- 6. UPDATE: Modify iPhone 15 price and stock
UPDATE products
SET price = 749.00, stock_qty = 30
WHERE product_name = 'iPhone 15';

-- 7. DELETE: Remove inactive products
DELETE FROM products
WHERE is_active = 0;

-- 8. Final SELECT showing remaining active products
SELECT product_id, category_id, product_name, price, stock_qty, is_active
FROM products
ORDER BY product_id;
