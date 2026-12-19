# Week 13 — Homework 13: Product Catalog with Authentication

## Task

Extend `product_app/` with user registration, login/logout, password hashing (`password_hash`/`password_verify`), Remember Me cookies, protected routes, and user profile management.

## Files

| File | Purpose |
|---|---|
| `product_app/app/core/Auth.php` | Authentication helper with session regeneration and Remember Me token verification |
| `product_app/app/controllers/AuthController.php`, `UserController.php` | Login, registration, logout, profile update, and password change actions |
| `product_app/app/models/UserModel.php` | User CRUD and hashed Remember Me token storage |
| `product_app/app/views/auth/`, `user/` | Login, register, profile, and change-password views |
| `product_app/sql/schema.sql` | Updated schema including `users` table and catalog seed data |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Import `week-13/homework/product_app/sql/schema.sql` in phpMyAdmin.
3. Open `http://localhost/INS3064-23071307/week-13/homework/product_app/`

## What I built

- Complete authentication system with `password_hash()`, `session_regenerate_id(true)`, and protected catalog/profile routes
- 30-day Remember Me cookie storing only SHA-256 token hashes in MySQL with `hash_equals()` verification
- User profile page, email update, password change (revoking remembered tokens), and CSRF tokens on POST forms

## What I learned

- Protecting against session fixation via `session_regenerate_id(true)` and `HttpOnly`/`SameSite=Lax` cookies
- Implementing secure persistent Remember Me tokens without storing plaintext tokens in the database
- Enforcing authentication middleware consistently across MVC routes

## Problems and how I solved them

- Originally uploaded as `Homework 13.rar` -> Unpacked directly into `week-13/homework/product_app/` and updated local run URLs in `README.md`.

## Demo video

- **Expected YouTube Title:** `INS3064 | W13 | Homework 13 | Product Catalog with Authentication | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
