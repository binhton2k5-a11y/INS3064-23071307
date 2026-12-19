# Week 09 — Exercise 09: Error Handling and Debugging

## Task

Practice PHP error reporting, custom exceptions, `try/catch/finally`, and error logging.

## Files

| File | Purpose |
|---|---|
| `safe_form.php` | Registration form wrapped in `try/catch/finally` with validation, duplicate `admin` check, and simulated `error_*` DB failure (Exercise A) |
| `custom_exceptions.php` | `ValidationException`, `DatabaseException`, and `UserRegistrationController` with separate typed `catch` blocks (Exercise B) |
| `error_logger.php` | Reusable `ErrorLogger` class logging `INFO`/`WARNING`/`ERROR` entries to `logs/app.log` and displaying the last 5 color-coded entries (Exercise C — bonus) |

## How to run

1. Start Apache (and MySQL if needed) in XAMPP.
2. Open `http://localhost/INS3064-23071307/week-09/exercise/`

## What I built

- Three error-handling labs progressing from `try/catch/finally` to custom exception classes and file-based structured logging

## What I learned

- Designing custom PHP exception hierarchies
- Converting PHP warnings into catchable `ErrorException` instances
- Logging application errors securely without exposing sensitive details

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W09 | Exercise | Error Handling and Debugging | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
