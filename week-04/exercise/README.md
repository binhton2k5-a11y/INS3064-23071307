# Week 04 — Exercise 04: Introduction to MySQL

## Task

Create databases, tables, primary/foreign keys, and sample records in MySQL/phpMyAdmin.

## Files

| File | Purpose |
|---|---|
| `student_management.sql` | Creates `student_management` with `classes`, `students`, `UNIQUE` email, `ENUM` gender, `ON DELETE SET NULL` FK, and sample data (Exercise A) |
| `shop_db.sql` | Creates `shop_db` with `categories`, `products`, `DECIMAL(10,2)`, `DEFAULT 0`, `TINYINT(1)`, `ON UPDATE CURRENT_TIMESTAMP`, and sample data (Exercise B) |
| `library_db.sql` | Creates `library_db` with `books`, `members`, `borrowings`, `ON DELETE RESTRICT` FKs, `ENUM` status, and sample data (Exercise C — bonus) |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin (`http://localhost/phpmyadmin/`) and import `student_management.sql`, `shop_db.sql`, and `library_db.sql`.

## What I built

- Three complete idempotent MySQL database scripts (`student_management`, `shop_db`, `library_db`)
- Verified table structures with `DESCRIBE` and seeded realistic test records

## What I learned

- Designing multi-table MySQL schemas with `InnoDB` and `utf8mb4`
- Applying `PRIMARY KEY`, `FOREIGN KEY`, `UNIQUE`, `CHECK`, and `DEFAULT` constraints
- Seeding relational tables in parent-before-child dependency order

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W04 | Exercise | Introduction to MySQL | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
