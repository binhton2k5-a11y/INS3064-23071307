# Week 11 — Homework 11: Contact Manager (OOP MVC)

## Task

Refactor the Contact Manager into a clean OOP + MVC architecture (`contact_manager/`) with a Front Controller, Router, Singleton Database class, and `spl_autoload_register()`.

## Files

| File | Purpose |
|---|---|
| `contact_manager/public/index.php` | Front controller with `spl_autoload_register()` and route dispatch |
| `contact_manager/app/core/Database.php` | Singleton PDO connection manager |
| `contact_manager/app/core/Router.php` | URL-to-controller-action router |
| `contact_manager/app/models/Model.php`, `ContactModel.php` | Abstract base model and contact data-access layer |
| `contact_manager/app/controllers/ContactController.php` | Controller handling all CRUD actions and validation |
| `contact_manager/app/views/` | Shared `layout.php` and contact view templates |
| `contact_manager/config/database.php`, `setup.sql` | DB configuration and SQL schema |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Import `week-11/homework/contact_manager/setup.sql` in phpMyAdmin.
3. Open `http://localhost/INS3064-23071307/week-11/homework/contact_manager/public/`

## What I built

- MVC folder architecture separating `app/core`, `app/models`, `app/controllers`, `app/views`, `config`, and `public`
- Singleton `Database` class, custom `Router`, and `spl_autoload_register()` autoloader
- Full Contact Manager features refactored cleanly into object-oriented layers

## What I learned

- Structuring PHP applications around the Front Controller and MVC pattern
- Implementing the Singleton pattern for shared PDO database connections
- Decoupling SQL queries (Models) from request handling (Controllers) and HTML rendering (Views)

## Problems and how I solved them

- Originally uploaded as `Homework 11.rar` -> Unpacked directly into `week-11/homework/contact_manager/` and removed the `.rar` archive.

## Demo video

- **Expected YouTube Title:** `INS3064 | W11 | Homework 11 | Contact Manager (OOP MVC) | 23071307`
- **Video Link:** [Watch Demo on YouTube](https://youtu.be/m9NuF1UAWnw)
