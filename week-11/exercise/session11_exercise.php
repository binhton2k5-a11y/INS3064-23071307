<?php
/**
 * INS3064 - Week 11 - Exercise A: Test Runner for Model & ProductModel
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 */

require_once __DIR__ . '/product_model.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$output = [];

try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS ins3064_w11_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE ins3064_w11_test');
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(120) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0
        ) ENGINE=InnoDB'
    );

    $model = new ProductModel($pdo);

    // 1. Test validation failure
    try {
        $model->create(['name' => '   ', 'price' => -10, 'stock' => -5]);
    } catch (InvalidArgumentException $ex) {
        $output[] = 'Validation test caught InvalidArgumentException: ' . $ex->getMessage();
    }

    // 2. Test create()
    $newId = (int) $model->create(['name' => 'Mechanical Keyboard', 'price' => 89.99, 'stock' => 25]);
    $output[] = "Created product with ID = {$newId}";

    // 3. Test findById()
    $found = $model->findById($newId);
    $output[] = 'findById() returned: ' . json_encode($found);

    // 4. Test update()
    $model->update($newId, ['name' => 'Mechanical Keyboard Pro', 'price' => 99.99, 'stock' => 30]);
    $updated = $model->findById($newId);
    $output[] = 'After update(): ' . json_encode($updated);

    // 5. Test findAll()
    $all = $model->findAll();
    $output[] = 'findAll() row count: ' . count($all);

    // 6. Test delete()
    $model->delete($newId);
    $afterDelete = $model->findById($newId);
    $output[] = 'After delete(), findById() returned: ' . ($afterDelete === false ? 'false (deleted)' : 'still exists');
} catch (Throwable $ex) {
    $output[] = 'Error: ' . $ex->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProductModel Test | Week 11 Exercise A</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 780px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin-top: 0; }
        li { background: #f7faf9; border: 1px solid #dce6e3; padding: 10px 12px; border-radius: 6px; margin-bottom: 8px; font-family: monospace; font-size: 0.9rem; }
        a { color: #145a50; font-weight: 700; }
        footer { margin-top: 20px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Week 11 Exercise A: ProductModel CRUD &amp; Validation Tests</h1>
        <ol>
            <?php foreach ($output as $line): ?>
                <li><?= e($line) ?></li>
            <?php endforeach; ?>
        </ol>
        <p>Also open Exercises B &amp; C MVC app: <a href="mvc_app/index.php">mvc_app/index.php</a></p>
        <footer>INS3064 &middot; Week 11 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
