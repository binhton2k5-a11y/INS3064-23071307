# INS3064 Homework 14 — Hardened Product Management System

- **Student Name:** Hoang Hoa Binh
- **Student ID:** 23071307

This is the security-hardened evolution of the Homework 13 Product Catalog application. All catalog, category, and authentication features are preserved while adding layered defenses against OWASP Top 10 risks.

## Security Hardening Added in Week 14

- **`app/core/Csrf.php`**: Dedicated CSRF helper generating 256-bit tokens (`random_bytes(32)`), validating all POST requests via `hash_equals()` in `Router::dispatch()` (returning `403 Forbidden` on failure), and rotating tokens on login.
- **`app/core/Security.php`**: Sends `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `X-XSS-Protection: 1; mode=block`, `Referrer-Policy: strict-origin-when-cross-origin`, and `Content-Security-Policy` on every response.
- **`app/core/RateLimiter.php`**: Limits failed logins to **5 attempts per 15 minutes per IP**, persisting sliding-window timestamps in `storage/ratelimit/` (protected by `Deny from all`), showing a lockout countdown (`HTTP 429`), and resetting on success.
- **Upload & Output Protection**: Multi-method image validation (allowlist + `finfo` + `getimagesize()` + 2 MB cap + randomized filenames), `public/uploads/.htaccess` disabling PHP execution, `PDO::ATTR_EMULATE_PREPARES => false`, and full output escaping via `e()`.
- **`SECURITY_CHECKLIST.md`**: Complete audit checklist mapping every requirement to code.

## Run Locally with XAMPP

1. Start **Apache** and **MySQL** in XAMPP.
2. Import `week-14/homework/product_app/sql/schema.sql` in phpMyAdmin (`http://localhost/phpmyadmin/`).
3. Open `http://localhost/INS3064-23071307/week-14/homework/product_app/`.
