# Week 04 — Homework 04: University Database

## Task

Design and implement an idempotent relational MySQL database (`university_db.sql`) for a University Course Registration System with 6 tables and sample data.

## Files

| File | Purpose |
|---|---|
| `university_db.sql` | Creates `university_db`, 6 normalized InnoDB tables with constraints, and realistic seed records |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Open phpMyAdmin at `http://localhost/phpmyadmin/`.
3. Import `week-04/homework/university_db.sql` (or paste into the SQL tab) and click **Go**.

## What I built

- Six relational tables (`departments`, `instructors`, `students`, `courses`, `semesters`, `enrollments`) created in dependency order
- Primary keys, unique constraints, foreign keys (`ON DELETE RESTRICT/CASCADE`, `ON UPDATE CASCADE`), `ENUM`, and `CHECK` constraints
- Seed dataset with 5 departments, 5 instructors, 5 students, 5 courses, 5 semesters, and 10 enrollments

## What I learned

- Structuring idempotent SQL scripts starting with `DROP DATABASE IF EXISTS` and `CREATE DATABASE`
- Choosing appropriate MySQL data types (`DECIMAL`, `ENUM`, `DATE`, `DATETIME`) and `utf8mb4` encoding
- Enforcing referential integrity using foreign keys and composite `UNIQUE` keys

## Problems and how I solved them

- Department seed names were originally in Vietnamese -> Translated to English while preserving table structure and IDs.

## Demo video

- **Expected YouTube Title:** `INS3064 | W04 | Homework 04 | University Database | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/HOpeb_rPcLw)
