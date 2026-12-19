# Week 14 — Exercise 14: Security Methods

## Task

Audit vulnerabilities and apply defenses against XSS, SQL Injection, CSRF, and insecure uploads.

## Files

| File | Purpose |
|---|---|
| `secure_app/config.php`, `login.php`, `register.php`, `dashboard.php`, `logout.php`, `style.css` | CSRF-protected login/register app with PDO prepared statements, `session_regenerate_id(true)`, and security headers (Exercise A) |
| `secure_app/uploads_form.php`, `uploads_handler.php`, `view_file.php`, `secure_uploads/.htaccess` | Authenticated secure image uploader storing randomized files inside `Deny from all` directory (Exercise B) |
| `security_audit.md`, `secure_version.php` | Complete 17-vulnerability security audit report and fully hardened rewrite of `vulnerable.php` (Exercise C — bonus) |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-23071307/week-14/exercise/secure_app/login.php` and `http://localhost/INS3064-23071307/week-14/exercise/secure_version.php`.

## What I built

- Hardened `secure_app/` demonstrating CSRF, PDO prepared statements, output escaping, and protected file uploads
- Full 17-item `security_audit.md` and rewritten `secure_version.php`

## What I learned

- Implementing CSRF protection and HTTP security headers
- Preventing brute-force attacks with login rate limiting
- Auditing full-stack web apps against OWASP Top 10 risks

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W14 | Exercise | Security Methods | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
