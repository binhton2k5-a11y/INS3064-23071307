# Week 13 — Exercise 13: Cookies and Sessions

## Task

Practice PHP cookies, session authentication, password hashing, and route protection.

## Files

| File | Purpose |
|---|---|
| `auth_app/config.php`, `includes/`, `style.css` | Session bootstrap, PDO auto-setup (`ins3064_w13_auth`), Remember Me SHA-256 token rotation, and `requireRole()` RBAC helper |
| `auth_app/register.php`, `login.php`, `logout.php`, `dashboard.php` | Registration (`password_hash`), login (`password_verify` + Remember Me), logout cleanup, and protected dashboard (Exercises A & B) |
| `auth_app/admin_dashboard.php`, `unauthorized.php` | Role-based admin user management panel and 403 Forbidden page (Exercise C — bonus) |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-23071307/week-13/exercise/auth_app/login.php`.

## What I built

- Complete session authentication system with Remember Me cookie token rotation and Admin/User RBAC

## What I learned

- Secure password hashing and verification in PHP
- Session lifecycle management and Remember Me token architecture
- Protecting routes and managing user profiles in MVC

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W13 | Exercise | Cookies and Sessions | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
