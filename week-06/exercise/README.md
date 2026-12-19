# Week 06 — Exercise 06: Database Design

## Task

Practice entity identification, ER modeling, and normalization to 3NF.

## Files

| File | Purpose |
|---|---|
| `blog_db.sql` | 6-table normalized blogging schema (`blog_users`, `categories`, `posts`, `comments`, `tags`, `post_tags` composite PK) with sample data (Exercise A) |
| `ecommerce_db.sql` | 5-table e-commerce schema (`customers`, self-referencing `categories`, `products`, `orders`, `order_items` with historical `unit_price`) and indexes (Exercise B) |
| `normalized_students.sql` | 3NF decomposition of `raw_student_courses` into `students`, `instructors`, `courses`, `enrollments` plus verification `JOIN` reconstructing all 5 rows (Exercise C — bonus) |

## How to run

1. Start MySQL in XAMPP and open phpMyAdmin.
2. Import `blog_db.sql`, `ecommerce_db.sql`, and `normalized_students.sql`.

## What I built

- Three InnoDB normalized database designs covering 1:N, M:N junction tables, self-referencing categories, and 3NF decomposition

## What I learned

- Normalizing relational schemas through 1NF, 2NF, and 3NF
- Modeling 1:N, M:N, and hierarchical self-referencing relationships
- Documenting schemas clearly with text-based ERDs

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W06 | Exercise | Database Design | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
