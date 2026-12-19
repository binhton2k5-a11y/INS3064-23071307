# Week 07 — Exercise 07: Advanced SQL

## Task

Practice complex JOINs, subqueries, aggregations, views, and reporting queries.

## Files

| File | Purpose |
|---|---|
| `setup_shop_db.sql` | Creates Session 07 `shop_db` (`customers`, `categories`, `products`, `orders`, `order_items`) with full sample dataset |
| `join_queries.sql` | 6 JOIN queries (`INNER JOIN`, `LEFT JOIN`, `LEFT JOIN + IS NULL`, multi-table joins, and customer order counts) (Exercise A) |
| `reporting_queries.sql` | 5 aggregate business reports (category revenue, top 5 customers, derived-table avg order value, monthly revenue, `HAVING AVG(price) > 50`) (Exercise B) |
| `complex_queries.sql` | Month-over-Month revenue growth with CTE + `LAG()` and relational division query for customers buying from all categories (Exercise C — bonus) |

## How to run

1. Import `setup_shop_db.sql` in phpMyAdmin.
2. Run `join_queries.sql`, `reporting_queries.sql`, and `complex_queries.sql`.

## What I built

- Complete Session 07 SQL lab covering setup, 6 JOIN queries, 5 aggregate reports, and 2 complex analytical queries

## What I learned

- Writing correlated and derived-table subqueries
- Building reusable reporting views with `COALESCE`
- Handling ties and zero-activity periods accurately in SQL reports

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W07 | Exercise | Advanced SQL | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
