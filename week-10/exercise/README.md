# Week 10 — Exercise 10: PHP with MySQL

## Task

Practice connecting PHP to MySQL with PDO, executing prepared statements, and performing basic CRUD.

## Files

| File | Purpose |
|---|---|
| `setup.sql` | Creates `store_db` database and `products` table with 15 sample items |
| `connect_read.php` | PDO connection in `try/catch` with `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, and sorted HTML product table (Exercise A) |
| `session10_exercise.php` | Single-file PDO CRUD (`?action=list|add|edit|delete`) with POST-only delete, prepared-statement search, and pagination (Exercises B & C) |

## How to run

1. Import `week-10/exercise/setup.sql` in phpMyAdmin.
2. Open `http://localhost/INS3064-23071307/week-10/exercise/connect_read.php` and `session10_exercise.php`.

## What I built

- PDO connection & listing script (`connect_read.php`) plus full CRUD + Search + Pagination app (`session10_exercise.php`)

## What I learned

- Connecting PHP to MySQL safely with PDO prepared statements
- Building full Create/Read/Update/Delete workflows with validation
- Separating reusable header/footer templates and CSS

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W10 | Exercise | PHP with MySQL | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
