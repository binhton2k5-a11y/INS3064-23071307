# Week 07 — Homework 07: Advanced Bookstore Queries

## Task

Write 10 advanced SQL queries (`bookstore_queries.sql`) including multi-table joins, `LEFT JOIN` with `COALESCE`, subqueries, tie-safe rankings, views, and a 12-month revenue report.

## Files

| File | Purpose |
|---|---|
| `bookstore_queries.sql` | Self-contained `bookstore_db` setup plus 10 advanced analytical SQL queries and expected outputs |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin (`http://localhost/phpmyadmin/`) and import/run `week-07/homework/bookstore_queries.sql` from top to bottom.

## What I built

- 10 advanced queries covering book-author listings, order line totals, 4-table publisher/category joins, sales revenue aggregation, zero-order customer summaries, above-average price subqueries, tie-safe best-selling author, prolific reviewers, `v_book_sales_summary` view, and a 12-month calendar revenue report

## What I learned

- Preventing fan-out duplication when joining aggregated subqueries in a SQL `VIEW`
- Finding maximum-value ties using `HAVING` + nested subqueries instead of `LIMIT 1`
- Generating zero-filled monthly reports with a derived calendar table and `LEFT JOIN`

## Problems and how I solved them

- Sample titles, categories, reviews, and example outputs contained Vietnamese text and lacked `DROP DATABASE IF EXISTS` -> Translated all text to English and added `DROP DATABASE IF EXISTS bookstore_db;` for clean re-runs.

## Demo video

- **Expected YouTube Title:** `INS3064 | W07 | Homework 07 | Advanced Bookstore Queries | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/yU0DRgiv0RE)
