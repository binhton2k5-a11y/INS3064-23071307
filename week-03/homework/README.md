# Week 03 — Homework 03: Registration & Survey Workflow

## Task

Create a three-step PHP registration and programming survey workflow (`register.php`, `survey.php`, `summary.php`) with server-side validation and session persistence.

## Files

| File | Purpose |
|---|---|
| `register.php` | Step 1 registration form with server-side validation, sticky inputs, and session storage |
| `survey.php` | Step 2 programming preferences survey protected by step-order session check |
| `summary.php` | Step 3 summary page displaying collected details with a Start Over session reset |

## How to run

1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23071307/week-03/homework/register.php`

## What I built

- Three-step form wizard (`register.php` -> `survey.php` -> `summary.php`) using PHP sessions
- Server-side validation for name, email (`FILTER_VALIDATE_EMAIL`), password length/confirmation, age range (10–100), gender, language, experience, and multi-checkbox interests
- XSS-safe rendering via `escapeHtml()` and clean POST-Redirect-GET transitions

## What I learned

- Validating and sanitizing POST form inputs on the server side without relying solely on HTML attributes
- Preserving sticky form values while never echoing passwords back to the page
- Passing validated state across multiple PHP pages using `$_SESSION`

## Problems and how I solved them

- Originally all 3 steps were combined into a single extensionless file redirecting to `homework3.php` -> Split cleanly into `register.php`, `survey.php`, and `summary.php` to match exact course deliverables.

## Demo video

- **Expected YouTube Title:** `INS3064 | W03 | Homework 03 | Registration & Survey Workflow | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/POBag9Yj0rY)
