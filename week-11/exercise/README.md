# Week 11 — Exercise 11: Programming Techniques

## Task

Practice PHP classes, inheritance, autoloading, and MVC architecture.

## Files

| File | Purpose |
|---|---|
| `model.php`, `product_model.php`, `session11_exercise.php` | Reusable `Model` base class, `ProductModel` validation throwing `InvalidArgumentException`, and test runner (Exercise A) |
| `mvc_app/` | OOP MVC mini-project (`index.php`, `config.php`, `models/Product.php`, `controllers/ProductController.php`, `interfaces/Renderable.php`, `views/BaseView.php`, `ProductListView.php`, `ProductDetailView.php`, `ErrorView.php`) (Exercises B & C) |

## How to run

1. Start Apache and MySQL in XAMPP.
2. Open `http://localhost/INS3064-23071307/week-11/exercise/session11_exercise.php` and `http://localhost/INS3064-23071307/week-11/exercise/mvc_app/index.php`.

## What I built

- Generic PDO `Model` + `ProductModel` inheritance hierarchy with automated CRUD & validation test page
- MVC application upgraded with `Renderable` interface and abstract `BaseView` view classes

## What I learned

- Object-Oriented PHP (`abstract` classes, encapsulation, static singletons)
- Custom URL routing and `spl_autoload_register()` class loading
- Refactoring procedural CRUD apps into maintainable MVC structure

## Problems and how I solved them

- Verified every PHP script with `php -l` and tested SQL scripts on MySQL/XAMPP with zero errors.

## Demo video

- **Expected YouTube Title:** `INS3064 | W11 | Exercise | Programming Techniques | 23071307`
- **Video Link:** *(Add Unlisted/Public YouTube video URL here)*
