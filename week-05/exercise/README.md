# Week 05 — Exercise 05: Introduction to SQL

## Task

Practice core SQL `SELECT`, `WHERE`, `ORDER BY`, `LIMIT`, `LIKE`, aggregates, and `JOIN` queries.

## Files

| File | Purpose |
|---|---|
| `crud_queries.sql` | Populates `shop_db` with 10 products and demonstrates `INSERT`, `SELECT`/`WHERE`/`BETWEEN`/`LIKE`/`IN`, `UPDATE`, and `DELETE` (Exercise A) |
| `advanced_queries.sql` | Demonstrates `ORDER BY DESC`, `LIMIT`/`OFFSET` pagination, `LIKE`, `COUNT`, `AVG`/`MIN`/`MAX`, `SUM(price * stock_qty)`, `GROUP BY`, and `HAVING` (Exercise B) |
| `reporting_queries.sql` | Six business analytics reports using `CASE`, session-variable category ranking, price tiers, executive dashboard summary, and top-3 inventory value (Exercise C — bonus) |

## How to run

1. Start MySQL in XAMPP and open phpMyAdmin.
2. Run `crud_queries.sql` first, then `advanced_queries.sql` and `reporting_queries.sql`.

## What I built

- End-to-end SQL CRUD, pagination, aggregation, and reporting query scripts against `shop_db`

## What I learned

- Writing clean, uppercase-keyword SQL queries with meaningful aliases
- Filtering grouped rows with `HAVING` versus row-level `WHERE`
- Keeping query scripts synchronized with their target schema

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W05 | Exercise | Introduction to SQL | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
