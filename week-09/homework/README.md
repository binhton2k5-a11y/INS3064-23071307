# Week 09 — Homework 09: Robust Calculator

## Task

Build a single-file PHP calculator (`calculator.php`) with custom exceptions, safe error display, private error logging outside the web root, and session-based calculation history.

## Files

| File | Purpose |
|---|---|
| `calculator.php` | Robust 6-operator calculator with custom exceptions, error logging, and session history |

## How to run

1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23071307/week-09/homework/calculator.php`

## What I built

- Custom exception classes (`DivisionByZeroException`, `InvalidOperatorException`, `InvalidInputException`) plus SPL `OverflowException`
- Error-to-exception handler (`set_error_handler`) with `display_errors = 0` so no raw stack traces leak to users
- Private log writer storing structured entries outside `DOCUMENT_ROOT` and session-backed calculation history

## What I learned

- Separating user-friendly error messages from detailed server-side log entries
- Validating edge cases such as modulo with floats/zero, `0 ** -1`, and floating-point overflow (`INF`/`NAN`)
- Keeping log files outside the public web root to prevent unintended exposure

## Problems and how I solved them

- The original file had no `.php` extension and contained a Student ID typo in the footer -> Renamed to `calculator.php` and corrected the Student ID to `23071307`.

## Demo video

- **Expected YouTube Title:** `INS3064 | W09 | Homework 09 | Robust Calculator | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/EU0j98Q9JU0)
