<?php
/**
 * INS3064 - Week 11 - Exercise C: Abstract BaseView implementing Renderable (Bonus)
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once dirname(__DIR__) . '/interfaces/Renderable.php';

abstract class BaseView implements Renderable
{
    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    protected function renderLayout(string $title, string $content): string
    {
        $safeTitle = $this->escape($title);
        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$safeTitle} | MVC Store</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; }
        nav { background: #145a50; color: #fff; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: #fff; text-decoration: none; font-weight: 700; margin-left: 14px; }
        main { max-width: 900px; margin: 28px auto; padding: 0 16px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(230px, 1fr)); gap: 16px; }
        .card { background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 18px; }
        .price { color: #145a50; font-size: 1.15rem; font-weight: 700; }
        .btn { display: inline-block; margin-top: 10px; padding: 8px 14px; background: #145a50; color: #fff; border-radius: 6px; text-decoration: none; font-size: 0.9rem; }
        footer { text-align: center; color: #5d6d68; padding: 24px 16px; font-size: 0.85rem; }
    </style>
</head>
<body>
    <nav>
        <strong>MVC Store (Week 11)</strong>
        <div>
            <a href="index.php?action=list">Products</a>
            <a href="../session11_exercise.php">Exercise A</a>
        </div>
    </nav>
    <main>{$content}</main>
    <footer>INS3064 &middot; Week 11 Exercises B &amp; C &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
HTML;
    }
}
