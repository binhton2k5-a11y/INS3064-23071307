-- =============================================================================
-- INS3064 - Week 07 - Setup Script: shop_db with Sample Data
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- =============================================================================

DROP DATABASE IF EXISTS shop_db;
CREATE DATABASE shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    city VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_date DATE NOT NULL,
    status ENUM('pending','shipped','delivered','cancelled') DEFAULT 'pending',
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO customers (full_name, email, city) VALUES
('An Nguyen',   'an@gmail.com',    'Hanoi'),
('Binh Tran',   'binh@gmail.com',  'Hanoi'),
('Chi Le',      'chi@gmail.com',   'HCMC'),
('Dung Pham',   'dung@gmail.com',  'Da Nang'),
('Emi Hoang',   'emi@gmail.com',   'HCMC'),
('Giang Vo',    'giang@gmail.com', 'Hue');

INSERT INTO categories (name, slug) VALUES
('Electronics', 'electronics'),
('Clothing',    'clothing'),
('Books',       'books'),
('Sports',      'sports'),
('Toys',        'toys');

INSERT INTO products (category_id, name, price, stock) VALUES
(1, 'Laptop',         1200.00, 15),
(1, 'Smartphone',      800.00, 30),
(1, 'Headphones',       50.00, 100),
(2, 'T-Shirt',          15.00, 200),
(2, 'Jeans',            40.00, 80),
(2, 'Jacket',           85.00, 40),
(3, 'PHP Programming',  35.00, 50),
(3, 'MySQL Cookbook',   45.00, 30),
(4, 'Football',         25.00, 60),
(4, 'Tennis Racket',    95.00, 20);

INSERT INTO orders (customer_id, order_date, status) VALUES
(1, '2024-09-15', 'delivered'),
(1, '2024-10-01', 'delivered'),
(2, '2024-09-20', 'shipped'),
(2, '2024-11-05', 'delivered'),
(3, '2024-10-10', 'delivered'),
(3, '2024-10-25', 'pending'),
(4, '2024-11-01', 'cancelled'),
(5, '2024-11-10', 'delivered'),
(5, '2024-11-15', 'shipped'),
(5, '2024-12-01', 'pending');

INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES
(1,  1, 1, 1200.00),
(1,  3, 2,   50.00),
(2,  2, 1,  800.00),
(2,  7, 1,   35.00),
(3,  4, 3,   15.00),
(3,  8, 1,   45.00),
(4,  9, 2,   25.00),
(5,  1, 1, 1200.00),
(5,  5, 2,   40.00),
(6,  6, 1,   85.00),
(7,  9, 1,   25.00),
(8,  2, 1,  800.00),
(8, 10, 1,   95.00),
(9,  7, 2,   35.00),
(10, 3, 1,   50.00),
(10, 4, 5,   15.00);
