# Week 02 — Homework 02: Grade Calculator

## Task

Build a PHP grade calculator that computes student averages, highest/lowest scores, letter grades (A–F), ranks students, and displays a course roster.

## Files

| File | Purpose |
|---|---|
| `grade_calculator.php` | Computes student statistics, sorts rankings with `usort()`, and renders responsive HTML tables |

## How to run

1. Start Apache in XAMPP.
2. Open `http://localhost/INS3064-23071307/week-02/homework/grade_calculator.php`

## What I built

- Reusable PHP functions `calculateAverage()`, `assignGrade()`, `gradeClass()`, and `escapeHtml()`
- Multi-dimensional arrays for 5 students and 5 courses with instructors
- Descending ranking with tie-breaking via `usort()` and color-coded grade badges

## What I learned

- Writing strongly typed PHP helper functions for array processing
- Sorting associative arrays using `usort()` and the spaceship operator (`<=>`)
- Escaping all dynamic HTML output with `htmlspecialchars()`

## Problems and how I solved them

- Original file was saved without a `.php` extension and had Vietnamese labels -> Renamed to `grade_calculator.php` and translated all UI text and comments to English.

## Demo video

- **Expected YouTube Title:** `INS3064 | W02 | Homework 02 | Grade Calculator | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/OyInf8tetuA)
