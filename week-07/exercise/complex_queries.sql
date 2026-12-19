-- =============================================================================
-- INS3064 - Week 07 - Exercise C: Complex Analytical Queries (Bonus)
-- Student Name: Hoang Hoa Binh
-- Student ID: 23071307
-- Prerequisite: Run setup_shop_db.sql first.
-- =============================================================================

USE shop_db;

-- Query 1: Month-over-Month Revenue Growth using a CTE and LAG() window function
WITH monthly_revenue_cte AS (
    SELECT
        DATE_FORMAT(o.order_date, '%Y-%m') AS month,
        SUM(oi.quantity * oi.unit_price) AS monthly_revenue
    FROM orders o
    INNER JOIN order_items oi ON o.id = oi.order_id
    GROUP BY DATE_FORMAT(o.order_date, '%Y-%m')
)
SELECT
    month,
    monthly_revenue,
    LAG(monthly_revenue) OVER (ORDER BY month) AS prev_month_revenue,
    ROUND(
        (monthly_revenue - LAG(monthly_revenue) OVER (ORDER BY month))
        / NULLIF(LAG(monthly_revenue) OVER (ORDER BY month), 0) * 100,
        1
    ) AS growth_pct
FROM monthly_revenue_cte
ORDER BY month ASC;

-- Query 2: Customers who bought at least one product from EVERY category
-- Note: Excludes cancelled orders so only real purchases count.
SELECT
    c.id AS customer_id,
    c.full_name
FROM customers c
WHERE NOT EXISTS (
    SELECT cat.id
    FROM categories cat
    WHERE NOT EXISTS (
        SELECT 1
        FROM orders o
        INNER JOIN order_items oi ON o.id = oi.order_id
        INNER JOIN products p ON oi.product_id = p.id
        WHERE o.customer_id = c.id
          AND o.status <> 'cancelled'
          AND p.category_id = cat.id
    )
)
ORDER BY c.id;
