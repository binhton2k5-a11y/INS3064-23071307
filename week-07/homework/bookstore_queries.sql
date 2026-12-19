-- ========================================================
-- Student Name : Hoang Hoa Binh
-- Student ID   : 23071307
-- Assignment   : Week 07 - Homework 07: Advanced SQL Queries
-- Database     : MySQL 8.0+ / MariaDB 10.4+ (XAMPP)
-- ========================================================

-- NOTE:
-- This script recreates the bookstore_db database from scratch
-- so it runs cleanly from top to bottom in phpMyAdmin.
DROP DATABASE IF EXISTS bookstore_db;
CREATE DATABASE bookstore_db
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookstore_db;

-- 1. Authors
CREATE TABLE authors (
    author_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(120) NOT NULL,
    country VARCHAR(80)
) ENGINE=InnoDB;

-- 2. Publishers
CREATE TABLE publishers (
    publisher_id INT PRIMARY KEY AUTO_INCREMENT,
    publisher_name VARCHAR(150) NOT NULL,
    city VARCHAR(100)
) ENGINE=InnoDB;

-- 3. Categories
CREATE TABLE categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- 4. Customers
CREATE TABLE customers (
    customer_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) UNIQUE,
    city VARCHAR(100)
) ENGINE=InnoDB;

-- 5. Books
CREATE TABLE books (
    book_id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    publisher_id INT,
    price DECIMAL(10,2) NOT NULL,
    published_year YEAR,
    FOREIGN KEY (publisher_id) REFERENCES publishers(publisher_id)
) ENGINE=InnoDB;

-- 6. Many-to-many relationship between books and authors
CREATE TABLE book_authors (
    book_id INT NOT NULL,
    author_id INT NOT NULL,
    PRIMARY KEY (book_id, author_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id),
    FOREIGN KEY (author_id) REFERENCES authors(author_id)
) ENGINE=InnoDB;

-- 7. Many-to-many relationship between books and categories
CREATE TABLE book_categories (
    book_id INT NOT NULL,
    category_id INT NOT NULL,
    PRIMARY KEY (book_id, category_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id),
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
) ENGINE=InnoDB;

-- 8. Orders
CREATE TABLE orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    order_date DATETIME NOT NULL,
    status VARCHAR(30) DEFAULT 'Completed',
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id)
) ENGINE=InnoDB;

-- 9. Items belonging to each order
CREATE TABLE order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    book_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id)
) ENGINE=InnoDB;

-- 10. Book reviews written by customers
CREATE TABLE reviews (
    review_id INT PRIMARY KEY AUTO_INCREMENT,
    customer_id INT NOT NULL,
    book_id INT NOT NULL,
    rating TINYINT NOT NULL,
    review_text VARCHAR(500),
    review_date DATE NOT NULL,
    FOREIGN KEY (customer_id) REFERENCES customers(customer_id),
    FOREIGN KEY (book_id) REFERENCES books(book_id),
    CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

-- ========================================================
-- SAMPLE DATA: All names, books, customers, and transactions
-- below are example data created for this assignment.
-- ========================================================

INSERT INTO authors (full_name, country) VALUES
('Nguyen Nhat Anh', 'Vietnam'),
('Tran Dang Khoa', 'Vietnam'),
('Nguyen Minh Tuan', 'Vietnam'),
('Le Thu Ha', 'Vietnam'),
('James Clear', 'United States'),
('Robert C. Martin', 'United States');

INSERT INTO publishers (publisher_name, city) VALUES
('Tre Publishing House', 'Ho Chi Minh City'),
('Vietnam Education Publishing House', 'Hanoi'),
('The Gioi Publishers', 'Hanoi'),
('TechBooks Publishing', 'Singapore');

INSERT INTO categories (category_name) VALUES
('Literature'),
('Information Technology'),
('Life Skills'),
('Education'),
('Business');

INSERT INTO customers (full_name, email, city) VALUES
('Nguyen Tien Dat', 'dat.nguyen@example.com', 'Hanoi'),
('Nguyen Long Vu', 'vu.nguyen@example.com', 'Bac Ninh'),
('Pham Tung Duong', 'duong.pham@example.com', 'Hanoi'),
('Cao Hoang Anh', 'anh.cao@example.com', 'Da Nang'),
('Tran Minh Duc', 'duc.tran@example.com', 'Hai Phong'),
('Le Thu Trang', 'trang.le@example.com', 'Hanoi');

INSERT INTO books (title, isbn, publisher_id, price, published_year) VALUES
('Dreamy Eyes', '9786041000011', 1, 95000.00, 2019),
('Give Me a Ticket to Childhood', '9786041000028', 1, 88000.00, 2018),
('Introduction to Databases', '9786042000035', 2, 145000.00, 2023),
('Practical Python Programming', '9786042000042', 2, 165000.00, 2024),
('Clean Code', '9780132350884', 4, 320000.00, 2008),
('Atomic Habits', '9780735211292', 3, 275000.00, 2018),
('Data Analysis with Python', '9786042000073', 2, 210000.00, 2025),
('Foundations of Business Thinking', '9786043000080', 3, 185000.00, 2022),
('Reading Handbook', '9786043000097', 3, 65000.00, 2025);

INSERT INTO book_authors (book_id, author_id) VALUES
(1, 1),
(2, 1),
(2, 2),
(3, 3),
(4, 3),
(4, 4),
(5, 6),
(6, 5),
(7, 3),
(7, 4),
(8, 5),
(9, 2);

INSERT INTO book_categories (book_id, category_id) VALUES
(1, 1),
(2, 1),
(3, 2),
(3, 4),
(4, 2),
(5, 2),
(6, 3),
(6, 5),
(7, 2),
(7, 5),
(8, 5),
(9, 4);

INSERT INTO orders (customer_id, order_date, status) VALUES
(1, '2026-01-12 10:15:00', 'Completed'),
(2, '2026-01-20 14:30:00', 'Completed'),
(3, '2026-03-05 09:20:00', 'Completed'),
(1, '2026-04-18 16:45:00', 'Completed'),
(4, '2026-06-22 11:00:00', 'Completed'),
(5, '2026-07-09 13:10:00', 'Completed'),
(2, '2026-08-14 15:25:00', 'Completed'),
(3, '2026-10-02 08:40:00', 'Completed'),
(4, '2026-10-20 14:30:00', 'Completed'),
(1, '2026-10-25 18:05:00', 'Completed');

INSERT INTO order_items (order_id, book_id, quantity, unit_price) VALUES
(1, 1, 2, 95000.00),
(1, 3, 1, 145000.00),
(2, 4, 1, 165000.00),
(2, 6, 1, 275000.00),
(3, 5, 1, 320000.00),
(3, 7, 2, 210000.00),
(4, 2, 3, 88000.00),
(4, 4, 1, 165000.00),
(5, 6, 2, 275000.00),
(5, 8, 1, 185000.00),
(6, 3, 2, 145000.00),
(6, 9, 1, 65000.00),
(7, 5, 2, 320000.00),
(7, 7, 1, 210000.00),
(8, 1, 1, 95000.00),
(8, 6, 1, 275000.00),
(9, 4, 2, 165000.00),
(9, 7, 1, 210000.00),
(10, 5, 1, 320000.00),
(10, 8, 2, 185000.00);

INSERT INTO reviews (customer_id, book_id, rating, review_text, review_date) VALUES
(1, 1, 5, 'Easy to read and deeply moving story.', '2026-01-15'),
(1, 3, 4, 'Clear explanations, well suited for beginners.', '2026-02-01'),
(1, 4, 5, 'Very helpful hands-on programming examples.', '2026-04-20'),
(1, 6, 4, 'Includes many practical tips that are easy to apply.', '2026-08-01'),
(2, 4, 4, 'Well-structured and easy to follow.', '2026-01-25'),
(2, 5, 5, 'Essential reading for software developers.', '2026-08-18'),
(2, 7, 4, 'Great real-world data analysis examples.', '2026-09-01'),
(3, 2, 5, 'A memorable book worth reading.', '2026-03-10'),
(3, 5, 4, 'Covers many practical software engineering principles.', '2026-10-04'),
(3, 7, 3, 'Solid material, requires careful reading.', '2026-10-05'),
(4, 6, 5, 'Simple habits that make an immediate difference.', '2026-06-25'),
(4, 8, 4, 'Helpful introduction to business fundamentals.', '2026-10-21'),
(5, 3, 3, 'Provides a good foundation in relational databases.', '2026-07-12'),
(6, 9, 2, 'Very basic overview of reading techniques.', '2026-09-15');

-- ========================================================
-- ADVANCED SQL QUERIES (10 QUERIES)
-- ========================================================

-- Query 1: Books with Authors
-- Description: List all books with their authors (title, ISBN, author name).
-- Books with multiple authors appear on multiple rows.
SELECT
    b.title AS book_title,
    b.isbn AS isbn,
    a.full_name AS author_name
FROM books b
LEFT JOIN book_authors ba ON b.book_id = ba.book_id
LEFT JOIN authors a ON ba.author_id = a.author_id
ORDER BY b.title, a.full_name;

/* Example Output (based on sample data):
+----------------------------------+---------------+------------------+
| book_title                       | isbn          | author_name      |
+----------------------------------+---------------+------------------+
| Atomic Habits                    | 9780735211292 | James Clear      |
| Clean Code                       | 9780132350884 | Robert C. Martin |
| Data Analysis with Python        | 9786042000073 | Le Thu Ha        |
| Data Analysis with Python        | 9786042000073 | Nguyen Minh Tuan |
| ...                              | ...           | ...              |
+----------------------------------+---------------+------------------+
*/

-- Query 2: Order Details
-- Description: List all order line items with customer name, order date, book title,
-- quantity, and line total (quantity * unit_price), ordered by date descending.
SELECT
    c.full_name AS customer_name,
    o.order_date AS order_date,
    b.title AS book_title,
    oi.quantity AS quantity,
    (oi.quantity * oi.unit_price) AS line_total
FROM orders o
INNER JOIN customers c ON o.customer_id = c.customer_id
INNER JOIN order_items oi ON o.order_id = oi.order_id
INNER JOIN books b ON oi.book_id = b.book_id
ORDER BY o.order_date DESC, o.order_id DESC, b.title;

/* Example Output (based on sample data):
+-----------------+---------------------+----------------------------------+----------+------------+
| customer_name   | order_date          | book_title                       | quantity | line_total |
+-----------------+---------------------+----------------------------------+----------+------------+
| Nguyen Tien Dat | 2026-10-25 18:05:00 | Clean Code                       | 1        | 320000.00  |
| Nguyen Tien Dat | 2026-10-25 18:05:00 | Foundations of Business Thinking | 2        | 370000.00  |
| Cao Hoang Anh   | 2026-10-20 14:30:00 | Data Analysis with Python        | 1        | 210000.00  |
| ...             | ...                 | ...                              | ...      | ...        |
+-----------------+---------------------+----------------------------------+----------+------------+
*/

-- Query 3: Books with Publisher and Categories
-- Description: List each book's title, publisher name, and category name(s) across 4 tables.
SELECT
    b.title AS book_title,
    p.publisher_name AS publisher_name,
    c.category_name AS category_name
FROM books b
LEFT JOIN publishers p ON b.publisher_id = p.publisher_id
LEFT JOIN book_categories bc ON b.book_id = bc.book_id
LEFT JOIN categories c ON bc.category_id = c.category_id
ORDER BY b.title, c.category_name;

/* Example Output (based on sample data):
+---------------------------+------------------------------------+------------------------+
| book_title                | publisher_name                     | category_name          |
+---------------------------+------------------------------------+------------------------+
| Atomic Habits             | The Gioi Publishers                | Business               |
| Atomic Habits             | The Gioi Publishers                | Life Skills            |
| Clean Code                | TechBooks Publishing               | Information Technology |
| Data Analysis with Python | Vietnam Education Publishing House | Business               |
| ...                       | ...                                | ...                    |
+---------------------------+------------------------------------+------------------------+
*/

-- Query 4: Sales by Book
-- Description: Total quantity sold and total revenue for each book, ordered by revenue descending.
SELECT
    b.title AS book_title,
    SUM(oi.quantity) AS total_quantity_sold,
    SUM(oi.quantity * oi.unit_price) AS total_revenue
FROM books b
INNER JOIN order_items oi ON b.book_id = oi.book_id
GROUP BY b.book_id, b.title
ORDER BY total_revenue DESC, b.title ASC;

/* Example Output (based on sample data):
+------------------------------+---------------------+---------------+
| book_title                   | total_quantity_sold | total_revenue |
+------------------------------+---------------------+---------------+
| Clean Code                   | 4                   | 1280000.00    |
| Atomic Habits                | 4                   | 1100000.00    |
| Data Analysis with Python    | 4                   | 840000.00     |
| Practical Python Programming | 4                   | 660000.00     |
| ...                          | ...                 | ...           |
+------------------------------+---------------------+---------------+
*/

-- Query 5: Customer Order Summary
-- Description: Number of orders placed and total amount spent per customer.
-- Includes customers with zero orders via LEFT JOIN.
SELECT
    c.full_name AS customer_name,
    COUNT(DISTINCT o.order_id) AS total_orders,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_spent
FROM customers c
LEFT JOIN orders o ON c.customer_id = o.customer_id
LEFT JOIN order_items oi ON o.order_id = oi.order_id
GROUP BY c.customer_id, c.full_name
ORDER BY total_spent DESC, c.full_name ASC;

/* Example Output (based on sample data):
+-----------------+--------------+-------------+
| customer_name   | total_orders | total_spent |
+-----------------+--------------+-------------+
| Nguyen Tien Dat | 3            | 1454000.00  |
| Nguyen Long Vu  | 2            | 1290000.00  |
| Cao Hoang Anh   | 2            | 1275000.00  |
| Pham Tung Duong | 2            | 1110000.00  |
| Tran Minh Duc   | 1            | 355000.00   |
| Le Thu Trang    | 0            | 0.00        |
+-----------------+--------------+-------------+
*/

-- Query 6: Books Above Average Price
-- Description: List all books whose price is higher than the overall catalog average price.
SELECT
    b.title AS book_title,
    b.price AS price
FROM books b
WHERE b.price > (
    SELECT AVG(price)
    FROM books
)
ORDER BY b.price DESC, b.title ASC;

/* Example Output (based on sample data):
+----------------------------------+-----------+
| book_title                       | price     |
+----------------------------------+-----------+
| Clean Code                       | 320000.00 |
| Atomic Habits                    | 275000.00 |
| Data Analysis with Python        | 210000.00 |
| Foundations of Business Thinking | 185000.00 |
+----------------------------------+-----------+
*/

-- Query 7: Best-Selling Author
-- Description: Find author(s) with the highest total sold quantity.
-- Handles ties using a subquery (no LIMIT clause).
SELECT
    a.full_name AS author_name,
    SUM(oi.quantity) AS total_quantity_sold
FROM authors a
INNER JOIN book_authors ba ON a.author_id = ba.author_id
INNER JOIN order_items oi ON ba.book_id = oi.book_id
GROUP BY a.author_id, a.full_name
HAVING SUM(oi.quantity) = (
    SELECT MAX(author_sales.total_qty)
    FROM (
        SELECT SUM(oi2.quantity) AS total_qty
        FROM authors a2
        INNER JOIN book_authors ba2 ON a2.author_id = ba2.author_id
        INNER JOIN order_items oi2 ON ba2.book_id = oi2.book_id
        GROUP BY a2.author_id
    ) AS author_sales
)
ORDER BY a.full_name ASC;

/* Example Output (based on sample data):
+------------------+---------------------+
| author_name      | total_quantity_sold |
+------------------+---------------------+
| Nguyen Minh Tuan | 11                  |
+------------------+---------------------+
*/

-- Query 8: Prolific Reviewers
-- Description: Customers who wrote more than 2 reviews rated 3 stars or higher.
SELECT
    c.full_name AS customer_name,
    COUNT(r.review_id) AS qualified_review_count
FROM customers c
INNER JOIN reviews r ON c.customer_id = r.customer_id
WHERE r.rating >= 3
GROUP BY c.customer_id, c.full_name
HAVING COUNT(r.review_id) > 2
ORDER BY qualified_review_count DESC, c.full_name ASC;

/* Example Output (based on sample data):
+-----------------+------------------------+
| customer_name   | qualified_review_count |
+-----------------+------------------------+
| Nguyen Tien Dat | 4                      |
| Nguyen Long Vu  | 3                      |
| Pham Tung Duong | 3                      |
+-----------------+------------------------+
*/

-- Query 9: Create a Book Sales Summary View
-- Description: Create view v_book_sales_summary showing title, ISBN, publisher name,
-- sales statistics, and review metrics.
DROP VIEW IF EXISTS v_book_sales_summary;

CREATE VIEW v_book_sales_summary AS
SELECT
    b.title AS book_title,
    b.isbn AS isbn,
    p.publisher_name AS publisher_name,
    COALESCE(sales.total_quantity_sold, 0) AS total_quantity_sold,
    COALESCE(sales.total_revenue, 0.00) AS total_revenue,
    rev.avg_rating AS average_rating,
    COALESCE(rev.review_count, 0) AS number_of_reviews
FROM books b
LEFT JOIN publishers p ON b.publisher_id = p.publisher_id
LEFT JOIN (
    SELECT
        book_id,
        SUM(quantity) AS total_quantity_sold,
        SUM(quantity * unit_price) AS total_revenue
    FROM order_items
    GROUP BY book_id
) sales ON b.book_id = sales.book_id
LEFT JOIN (
    SELECT
        book_id,
        ROUND(AVG(rating), 2) AS avg_rating,
        COUNT(review_id) AS review_count
    FROM reviews
    GROUP BY book_id
) rev ON b.book_id = rev.book_id;

-- Demonstration of Query 9:
SELECT
    book_title,
    isbn,
    publisher_name,
    total_quantity_sold,
    total_revenue,
    average_rating,
    number_of_reviews
FROM v_book_sales_summary
ORDER BY total_revenue DESC, book_title ASC;

/* Example Output (based on sample data):
+---------------------------+---------------+------------------------------------+---------------------+---------------+----------------+-------------------+
| book_title                | isbn          | publisher_name                     | total_quantity_sold | total_revenue | average_rating | number_of_reviews |
+---------------------------+---------------+------------------------------------+---------------------+---------------+----------------+-------------------+
| Clean Code                | 9780132350884 | TechBooks Publishing               | 4                   | 1280000.00    | 4.50           | 2                 |
| Atomic Habits             | 9780735211292 | The Gioi Publishers                | 4                   | 1100000.00    | 4.50           | 2                 |
| Data Analysis with Python | 9786042000073 | Vietnam Education Publishing House | 4                   | 840000.00     | 3.50           | 2                 |
| ...                       | ...           | ...                                | ...                 | ...           | ...            | ...               |
+---------------------------+---------------+------------------------------------+---------------------+---------------+----------------+-------------------+
*/

-- Query 10: Monthly Revenue Report
-- Description: Monthly revenue report for the current year (months 1-12).
-- The year is selected automatically using CURRENT_DATE.
-- Includes months with zero orders/revenue using a derived calendar table.
SELECT
    cal.month_num AS month_number,
    cal.month_name AS month_name,
    COUNT(DISTINCT o.order_id) AS total_orders,
    COALESCE(SUM(oi.quantity), 0) AS total_items_sold,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM (
    SELECT 1 AS month_num, 'January' AS month_name UNION ALL
    SELECT 2, 'February' UNION ALL
    SELECT 3, 'March' UNION ALL
    SELECT 4, 'April' UNION ALL
    SELECT 5, 'May' UNION ALL
    SELECT 6, 'June' UNION ALL
    SELECT 7, 'July' UNION ALL
    SELECT 8, 'August' UNION ALL
    SELECT 9, 'September' UNION ALL
    SELECT 10, 'October' UNION ALL
    SELECT 11, 'November' UNION ALL
    SELECT 12, 'December'
) cal
LEFT JOIN orders o
    ON cal.month_num = MONTH(o.order_date)
    AND YEAR(o.order_date) = YEAR(CURRENT_DATE)
LEFT JOIN order_items oi
    ON o.order_id = oi.order_id
GROUP BY cal.month_num, cal.month_name
ORDER BY cal.month_num ASC;

/* Example Output (when CURRENT_DATE is in 2026):
+--------------+------------+--------------+------------------+---------------+
| month_number | month_name | total_orders | total_items_sold | total_revenue |
+--------------+------------+--------------+------------------+---------------+
| 1            | January    | 2            | 5                | 775000.00     |
| 2            | February   | 0            | 0                | 0.00          |
| 3            | March      | 1            | 3                | 740000.00     |
| ...          | ...        | ...          | ...              | ...           |
| 10           | October    | 3            | 8                | 1600000.00    |
| 11           | November   | 0            | 0                | 0.00          |
| 12           | December   | 0            | 0                | 0.00          |
+--------------+------------+--------------+------------------+---------------+
*/
