# Week 03 — Exercise 03: Dynamic Websites and Forms

## Task

Handle GET/POST forms, server-side validation, and simple login flows in PHP.

## Files

| File | Purpose |
|---|---|
| `contact.php` | Self-submitting POST contact form with email (`FILTER_VALIDATE_EMAIL`), 10–11 digit phone (`preg_match`), sticky fields, and XSS escaping (Exercise A) |
| `calculator.php` | Web calculator with two numeric inputs, `+ − × ÷` dropdown, division-by-zero protection, and equation output (Exercise B) |
| `login.php` | Session-tracked login form (`admin` / `123456`) that locks inputs after 3 failed attempts with Reset Attempts link (Exercise C — bonus) |

## How to run

1. Start Apache (and MySQL if needed) in XAMPP.
2. Open `http://localhost/INS3064-23071307/week-03/exercise/`

## What I built

- Full server-side validation and sticky form retention across `contact.php` and `calculator.php`
- Session-based failed login counter and automatic account lockout in `login.php`

## What I learned

- Server-side form validation with `filter_var()` and allowlists
- Multi-page state management using `$_SESSION` and redirects
- Preventing XSS with `htmlspecialchars()` on every form output

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W03 | Exercise | Dynamic Websites and Forms | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
