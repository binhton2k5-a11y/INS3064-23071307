# Week 05 — Homework 05: University SQL Queries

## Task

Write 10 documented SQL queries against `university_db` covering filtering, sorting, pattern matching, aggregation, `GROUP BY`/`HAVING`, and multi-table joins.

## Files

| File | Purpose |
|---|---|
| `university_queries.sql` | 10 commented SQL queries with expected output tables matching `week-04/homework/university_db.sql` |

## How to run

1. Import `week-04/homework/university_db.sql` first in phpMyAdmin.
2. Open phpMyAdmin (`http://localhost/phpmyadmin/`), select `university_db`, and run `week-05/homework/university_queries.sql` in the SQL tab.

## What I built

- 10 core SQL queries covering `SELECT`, `WHERE`, `AND`, `ORDER BY`, `LIMIT`, `LIKE`, `COUNT`/`SUM`, `GROUP BY`/`HAVING`, 2-table `JOIN`, and 4-table `JOIN`
- Standardized comment blocks above every query and verified expected output tables below each query

## What I learned

- Handling `NULL` values accurately in `WHERE` comparisons and `ORDER BY` clauses
- Combining `GROUP BY` and `HAVING` to filter aggregated groups
- Joining four related tables (`enrollments`, `students`, `courses`, `semesters`) with readable column aliases

## Problems and how I solved them

- Earlier version referenced mismatched column names (`full_name`, `course_title`, `enrollment_id`) from an older schema -> Aligned all 10 queries and expected output tables with `week-04/homework/university_db.sql` so the entire script runs cleanly without errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W05 | Homework 05 | University SQL Queries | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/I3qVr7NeFv0)
