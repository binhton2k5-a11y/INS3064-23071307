-- =============================================================================
-- INS3064 - Week 07 - Exercise B: Reporting with Aggregate Functions
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- Prerequisite: Run setup_shop_db.sql first.
-- =============================================================================

USE shop_db;

-- Query 1: Revenue by category (excluding cancelled orders)
SELECT
    cat.name AS category_name,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_revenue
FROM categories cat
LEFT JOIN products p ON cat.id = p.category_id
LEFT JOIN order_items oi ON p.id = oi.product_id
LEFT JOIN orders o ON oi.order_id = o.id AND o.status <> 'cancelled'
WHERE o.id IS NOT NULL OR oi.id IS NULL
GROUP BY cat.id, cat.name
ORDER BY total_revenue DESC;

-- Query 2: Top 5 customers by total spending
SELECT
    c.full_name,
    COALESCE(SUM(oi.quantity * oi.unit_price), 0.00) AS total_spent,
    COUNT(DISTINCT o.id) AS order_count
FROM customers c
INNER JOIN orders o ON c.id = o.customer_id
INNER JOIN order_items oi ON o.id = oi.order_id
GROUP BY c.id, c.full_name
ORDER BY total_spent DESC
LIMIT 5;

-- Query 3: Average order value per customer using a derived table
SELECT
    c.full_name,
    COUNT(ot.order_id) AS num_orders,
    ROUND(AVG(ot.order_total), 2) AS avg_order_value
FROM customers c
INNER JOIN (
    SELECT
        o.id AS order_id,
        o.customer_id,
        SUM(oi.quantity * oi.unit_price) AS order_total
    FROM orders o
    INNER JOIN order_items oi ON o.id = oi.order_id
    GROUP BY o.id, o.customer_id
) ot ON c.id = ot.customer_id
GROUP BY c.id, c.full_name
ORDER BY avg_order_value DESC;

-- Query 4: Monthly revenue report
SELECT
    DATE_FORMAT(o.order_date, '%Y-%m') AS month,
    SUM(oi.quantity * oi.unit_price) AS monthly_revenue
FROM orders o
INNER JOIN order_items oi ON o.id = oi.order_id
GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
ORDER BY month ASC;

-- Query 5: Categories with average product price > $50 (HAVING)
SELECT
    cat.name AS category_name,
    ROUND(AVG(p.price), 2) AS avg_price,
    COUNT(p.id) AS product_count
FROM categories cat
INNER JOIN products p ON cat.id = p.category_id
GROUP BY cat.id, cat.name
HAVING AVG(p.price) > 50.00
ORDER BY avg_price DESC;
