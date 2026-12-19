-- =============================================================================
-- INS3064 - Week 08 - Exercise B: SQL Midterm Review Queries on shop_db
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- Prerequisite: Run week-07/exercise/setup_shop_db.sql first.
-- =============================================================================

USE shop_db;

-- Query 1: Customers with at least one order (excludes 0-order customers)
SELECT
    c.full_name,
    c.email,
    COUNT(o.id) AS order_count
FROM customers c
INNER JOIN orders o ON c.id = o.customer_id
GROUP BY c.id, c.full_name, c.email
ORDER BY order_count DESC, c.full_name ASC;

-- Query 2: Monthly revenue (delivered and shipped orders only)
SELECT
    DATE_FORMAT(o.order_date, '%Y-%m') AS month,
    SUM(oi.quantity * oi.unit_price) AS revenue
FROM orders o
INNER JOIN order_items oi ON o.id = oi.order_id
WHERE o.status IN ('delivered', 'shipped')
GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
ORDER BY month ASC;

-- Query 3: Top 5 products by total units sold
SELECT
    p.name AS product_name,
    SUM(oi.quantity) AS total_units_sold
FROM order_items oi
INNER JOIN products p ON oi.product_id = p.id
GROUP BY p.id, p.name
ORDER BY total_units_sold DESC, p.name ASC
LIMIT 5;
