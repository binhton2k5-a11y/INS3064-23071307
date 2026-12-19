# Week 12 — Exercise 12: Web Application Development

## Task

Practice multi-entity CRUD, pagination, filtering, and secure file uploads.

## Files

| File | Purpose |
|---|---|
| `product_manager/config.php`, `style.css` | PDO auto-setup (`ins3064_w12_pm`), flash message helpers, `finfo_file()` image upload validator, and stylesheet |
| `product_manager/index.php`, `create.php`, `edit.php`, `delete.php` | Complete CRUD with category JOIN, PRG pattern, thumbnails, and validated image upload/replacement (Exercises A & B) |
| `product_manager/dashboard.php` | Inventory analytics dashboard (`COUNT`, `SUM`, `AVG`, per-category breakdown, low-stock alert, most expensive product) (Exercise C — bonus) |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-23071307/week-12/exercise/product_manager/index.php`.

## What I built

- Full Product Manager CRUD application with category dropdowns, secure image uploads, and SQL aggregate dashboard

## What I learned

- Multi-entity MVC application design with foreign-key constraints
- Secure server-side image upload handling in PHP
- Combining search, filtering, and pagination in SQL and views

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W12 | Exercise | Web Application Development | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
