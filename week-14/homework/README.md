# Week 14 — Homework 14: Hardened Product Management System

## Task

Harden `product_app/` with dedicated `Csrf.php`, `Security.php` headers, `RateLimiter.php`, upload protections, and `SECURITY_CHECKLIST.md`.

## Files

| File | Purpose |
|---|---|
| `product_app/app/core/Csrf.php` | Dedicated CSRF token generation, validation (`hash_equals`), and rotation helper |
| `product_app/app/core/Security.php` | HTTP security headers helper (`X-Content-Type-Options`, `X-Frame-Options`, `X-XSS-Protection`, `Referrer-Policy`, `CSP`) |
| `product_app/app/core/RateLimiter.php` | File-based login rate limiter (5 attempts / 15 min per IP) stored in `storage/ratelimit/` |
| `product_app/app/core/Auth.php`, `Router.php`, `helpers.php`, `AuthController.php`, `public/index.php` | Integrated CSRF enforcement (`403`), login lockout (`429`), security headers, and `display_errors = 0` |
| `product_app/public/uploads/.htaccess`, `storage/ratelimit/.htaccess` | Apache protection blocking script execution in uploads and direct access to rate-limit state |
| `product_app/SECURITY_CHECKLIST.md`, `README.md` | Complete security checklist covering all 8 audit categories and updated setup guide |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Import `week-14/homework/product_app/sql/schema.sql` in phpMyAdmin.
3. Open `http://localhost/INS3064-23071307/week-14/homework/product_app/`

## What I built

- Dedicated `Csrf`, `Security`, and `RateLimiter` core security modules layered onto the Week 13 Product Catalog MVC app
- HTTP 403 rejection on invalid/missing CSRF tokens and HTTP 429 lockout after 5 failed logins per IP within 15 minutes
- Hardened upload & storage `.htaccess` rules plus full `SECURITY_CHECKLIST.md` audit documentation

## What I learned

- Combining CSRF tokens, output escaping, strict PDO prepared statements, and CSP headers as defense-in-depth
- Implementing sliding-window IP rate limiting safely on the filesystem with `LOCK_EX`
- Auditing an entire MVC codebase systematically against OWASP Top 10 risks

## Problems and how I solved them

- Verified syntax (`php -l`) and tested locally on XAMPP Apache + MySQL with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W14 | Homework 14 | Hardened Product Management System | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
