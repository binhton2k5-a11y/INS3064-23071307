-- =============================================================================
-- INS3064 - Week 05 - Exercise B: Advanced SELECT, Pagination & Aggregates
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- Prerequisite: Run crud_queries.sql first to populate shop_db.
-- =============================================================================

USE shop_db;

-- 1. Sort products from highest to lowest price (ORDER BY DESC)
SELECT product_id, product_name, price, stock_qty
FROM products
ORDER BY price DESC;

-- 2. Top 5 most expensive products (LIMIT 5)
SELECT product_name, price
FROM products
ORDER BY price DESC
LIMIT 5;

-- 3. Pagination: Page 2 with 3 items per page (LIMIT 3 OFFSET 3)
SELECT product_id, product_name, price
FROM products
ORDER BY product_id ASC
LIMIT 3 OFFSET 3;

-- 4. Partial name search with LIKE
SELECT product_name, price, stock_qty
FROM products
WHERE product_name LIKE '%iPhone%' OR product_name LIKE '%Pro%';

-- 5. Count products per category (COUNT + GROUP BY)
SELECT category_id, COUNT(*) AS product_count
FROM products
GROUP BY category_id
ORDER BY product_count DESC;

-- 6. Price statistics (AVG, MIN, MAX)
SELECT
    ROUND(AVG(price), 2) AS avg_price,
    MIN(price) AS min_price,
    MAX(price) AS max_price
FROM products;

-- 7. Total inventory value using SUM(price * stock_qty)
SELECT
    SUM(stock_qty) AS total_units,
    ROUND(SUM(price * stock_qty), 2) AS total_inventory_value
FROM products;

-- 8. Categories with average price above $300 (GROUP BY + HAVING)
SELECT
    category_id,
    COUNT(*) AS product_count,
    ROUND(AVG(price), 2) AS avg_price
FROM products
GROUP BY category_id
HAVING AVG(price) > 300.00
ORDER BY avg_price DESC;
