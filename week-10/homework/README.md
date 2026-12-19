# Week 10 — Homework 10: Contact Manager (PDO CRUD)

## Task

Build a responsive Contact Manager web application (`contact_manager/`) using PHP and MySQL PDO with full CRUD, search, sorting, and flash messages.

## Files

| File | Purpose |
|---|---|
| `contact_manager/setup.sql` | Creates `contact_manager` database, `contacts` table, and sample records |
| `contact_manager/config.php` | PDO database connection and shared helper functions |
| `contact_manager/index.php` | Contact listing with search, sorting, and summary stats |
| `contact_manager/add.php` | Add contact form with server-side validation |
| `contact_manager/edit.php` | Edit contact form with unique-email checks |
| `contact_manager/delete.php` | Safe GET confirmation + POST deletion flow |
| `contact_manager/header.php`, `footer.php`, `style.css` | Shared layout partials and responsive styling |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Import `week-10/homework/contact_manager/setup.sql` in phpMyAdmin.
3. Open `http://localhost/INS3064-23071307/week-10/homework/contact_manager/`

## What I built

- Complete PDO CRUD application (`index.php`, `add.php`, `edit.php`, `delete.php`) with named prepared statements
- Search by name/email, multi-column sorting, and session flash notifications
- Confirmation step on GET and destructive delete strictly via POST

## What I learned

- Configuring PDO with `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, and `EMULATE_PREPARES = false`
- Preventing SQL injection across search (`LIKE`), insert, update, and delete queries
- Implementing the POST-Redirect-GET pattern with session flash messages

## Problems and how I solved them

- Originally submitted as `homework10.zip` in the repository root -> Extracted directly into `week-10/homework/contact_manager/` and removed the archive per repository rules.

## Demo video

- **Expected YouTube Title:** `INS3064 | W10 | Homework 10 | Contact Manager (PDO CRUD) | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/IU0zKeg5KGA)
