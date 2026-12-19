-- =============================================================================
-- INS3064 - Week 05 - Exercise C: Business Reporting Queries (Bonus)
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- Prerequisite: Run crud_queries.sql first to populate shop_db.
-- =============================================================================

USE shop_db;

-- Report 1: Inventory value per category
SELECT
    c.category_name,
    COUNT(p.product_id) AS product_count,
    SUM(p.stock_qty) AS total_units,
    ROUND(SUM(p.price * p.stock_qty), 2) AS inventory_value
FROM categories c
LEFT JOIN products p ON c.category_id = p.category_id
GROUP BY c.category_id, c.category_name
ORDER BY inventory_value DESC;

-- Report 2: Stock status classification using CASE
SELECT
    product_name,
    stock_qty,
    CASE
        WHEN stock_qty = 0 THEN 'Out of Stock'
        WHEN stock_qty < 15 THEN 'Low Stock'
        WHEN stock_qty < 40 THEN 'Moderate Stock'
        ELSE 'In Stock'
    END AS stock_status
FROM products
ORDER BY stock_qty ASC;

-- Report 3: Rank products by price within each category using session variables
SELECT
    category_id,
    product_name,
    price,
    @cat_rank := IF(@prev_cat = category_id, @cat_rank + 1, 1) AS price_rank_in_category,
    @prev_cat := category_id AS _cat_tracker
FROM products, (SELECT @cat_rank := 0, @prev_cat := NULL) vars
ORDER BY category_id ASC, price DESC;

-- Report 4: Group products into price tiers using CASE
SELECT
    CASE
        WHEN price < 100 THEN 'Budget (< $100)'
        WHEN price BETWEEN 100 AND 500 THEN 'Mid-Range ($100 - $500)'
        WHEN price BETWEEN 500.01 AND 1000 THEN 'Premium ($500 - $1000)'
        ELSE 'Flagship (> $1000)'
    END AS price_tier,
    COUNT(*) AS product_count,
    ROUND(AVG(price), 2) AS avg_tier_price
FROM products
GROUP BY price_tier
ORDER BY avg_tier_price ASC;

-- Report 5: Executive dashboard summary
SELECT
    COUNT(*) AS total_products,
    SUM(stock_qty) AS total_stock_units,
    ROUND(SUM(price * stock_qty), 2) AS total_inventory_value,
    ROUND(AVG(price), 2) AS average_price,
    SUM(CASE WHEN stock_qty < 15 THEN 1 ELSE 0 END) AS low_stock_products
FROM products;

-- Report 6: Top 3 products by total inventory value
SELECT
    product_name,
    price,
    stock_qty,
    ROUND(price * stock_qty, 2) AS item_inventory_value
FROM products
ORDER BY item_inventory_value DESC
LIMIT 3;
