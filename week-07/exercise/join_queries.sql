-- =============================================================================
-- INS3064 - Week 07 - Exercise A: JOIN Queries on shop_db
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- Prerequisite: Run setup_shop_db.sql first.
-- =============================================================================

USE shop_db;

-- Query 1: Orders with customer info (INNER JOIN)
SELECT
    o.id AS order_id,
    o.order_date,
    o.status,
    c.full_name,
    c.city
FROM orders o
INNER JOIN customers c ON o.customer_id = c.id
ORDER BY o.id;

-- Query 2: Products with category name (LEFT JOIN includes uncategorized products)
SELECT
    p.name AS product_name,
    p.price,
    cat.name AS category_name
FROM products p
LEFT JOIN categories cat ON p.category_id = cat.id
ORDER BY p.id;

-- Query 3: Categories with no products (LEFT JOIN + IS NULL)
SELECT
    cat.id AS category_id,
    cat.name AS category_name
FROM categories cat
LEFT JOIN products p ON cat.id = p.category_id
WHERE p.id IS NULL;

-- Query 4: Detailed order line items with product and category
SELECT
    oi.order_id,
    p.name AS product_name,
    cat.name AS category_name,
    oi.quantity,
    oi.unit_price,
    (oi.quantity * oi.unit_price) AS line_total
FROM order_items oi
INNER JOIN products p ON oi.product_id = p.id
LEFT JOIN categories cat ON p.category_id = cat.id
ORDER BY oi.order_id, oi.id;

-- Query 5: Customers and their order count (LEFT JOIN includes 0-order customers)
SELECT
    c.full_name,
    COUNT(o.id) AS order_count
FROM customers c
LEFT JOIN orders o ON c.id = o.customer_id
GROUP BY c.id, c.full_name
ORDER BY c.id;

-- Query 6: Products never ordered (LEFT JOIN + IS NULL)
SELECT
    p.id AS product_id,
    p.name AS product_name,
    p.price
FROM products p
LEFT JOIN order_items oi ON p.id = oi.product_id
WHERE oi.id IS NULL;
