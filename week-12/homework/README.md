# Week 12 — Homework 12: Product Management System

## Task

Build an MVC Product & Category Management System (`product_app/`) with foreign-key relationships, image uploads, search + category filtering, and pagination.

## Files

| File | Purpose |
|---|---|
| `product_app/public/index.php` | Front controller and route definitions for categories and products |
| `product_app/app/controllers/CategoryController.php`, `ProductController.php` | CRUD controllers with image upload validation |
| `product_app/app/models/CategoryModel.php`, `ProductModel.php` | PDO models with pagination, search, and category filter |
| `product_app/app/views/` | Layout, category views, and product views |
| `product_app/config/database.php`, `sql/schema.sql` | Database config and schema with sample data |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Import `week-12/homework/product_app/sql/schema.sql` in phpMyAdmin.
3. Open `http://localhost/INS3064-23071307/week-12/homework/product_app/public/`

## What I built

- Categories and Products full CRUD with `ON DELETE SET NULL` foreign key integrity
- Multi-layer image upload validation (extension, `finfo` MIME check, `getimagesize()`, 2 MB size cap, randomized filenames)
- 10-items-per-page pagination preserving active search and category filter query parameters

## What I learned

- Managing related entities (`categories` 1:N `products`) cleanly in MVC
- Validating uploaded images safely and cleaning up replaced files
- Building reusable SQL `LIMIT`/`OFFSET` pagination paired with dynamic `WHERE` filters

## Problems and how I solved them

- Originally uploaded as `Homework 12.rar` -> Unpacked directly into `week-12/homework/product_app/` and updated local run URLs.

## Demo video

- **Expected YouTube Title:** `INS3064 | W12 | Homework 12 | Product Management System | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/qP6YVkmqDQM)
