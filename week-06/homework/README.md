# Week 06 — Homework 06: Online Bookstore ERD & Schema

## Task

Design a 3NF Online Bookstore relational database with a text-based ERD (`bookstore_erd.md`) and complete SQL schema with sample data (`bookstore_db.sql`).

## Files

| File | Purpose |
|---|---|
| `bookstore_erd.md` | Text-based Crow's Foot ERD documenting all 10 tables, 2 views, keys, cardinalities, and 3NF justification |
| `bookstore_db.sql` | Full 3NF SQL schema, `CHECK`/`UNIQUE`/FK constraints, reporting views (`v_order_items`, `v_orders`), and sample data |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin (`http://localhost/phpmyadmin/`), import `week-06/homework/bookstore_db.sql`, and verify the row counts and `v_orders` output.

## What I built

- 10 normalized base tables (`authors`, `publishers`, `categories`, `books`, `book_authors`, `book_categories`, `customers`, `orders`, `order_items`, `reviews`) plus 2 derived views
- Self-referencing category hierarchy (`parent_category_id`) and composite primary keys on junction tables
- Complete text-based ERD (`bookstore_erd.md`) explaining 1NF, 2NF, and 3NF compliance

## What I learned

- Resolving M:N relationships using junction tables with composite primary keys
- Avoiding redundant derived columns by computing `subtotal` and `total` via SQL views
- Selecting appropriate `ON DELETE` rules (`CASCADE` vs `RESTRICT`) to protect historical order records

## Problems and how I solved them

- `bookstore_erd.md` was referenced in SQL comments but missing from the repository, and the script lacked `DROP DATABASE IF EXISTS` -> Created `bookstore_erd.md` directly from the schema and made `bookstore_db.sql` fully idempotent.

## Demo video

- **Expected YouTube Title:** `INS3064 | W06 | Homework 06 | Online Bookstore ERD & Schema | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/K0IHHPIK9gc)
