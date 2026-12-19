<?php
/**
 * INS3064 - Week 10 - Exercise A: Connect & Read Products with PDO
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 */

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$host = 'localhost';
$dbname = 'store_db';
$username = 'root';
$password = '';

$products = [];
$dbError = '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );

    $stmt = $pdo->query('SELECT id, name, price, stock, category FROM products ORDER BY name ASC');
    $products = $stmt->fetchAll();
} catch (PDOException $ex) {
    error_log('Week 10 Exercise A DB error: ' . $ex->getMessage());
    $dbError = 'Unable to connect to the store database. Please import week-10/exercise/setup.sql and verify MySQL is running.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Products (PDO Read) | Week 10 Exercise A</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 880px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #d8e2df; padding: 10px 12px; text-align: left; }
        th { background: #145a50; color: #fff; }
        tbody tr:nth-child(even) { background: #f7faf9; }
        .error { background: #fdecec; border: 1px solid #e6a8a8; color: #9c1c1c; padding: 14px; border-radius: 8px; }
        footer { margin-top: 20px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Store Products (PDO Connect &amp; Read)</h1>

        <?php if ($dbError !== ''): ?>
            <div class="error"><?= e($dbError) ?></div>
        <?php elseif ($products === []): ?>
            <p>No products found.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Price ($)</th>
                        <th>Stock</th>
                        <th>Category</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $item): ?>
                        <tr>
                            <td><?= (int) $item['id'] ?></td>
                            <td><?= e($item['name']) ?></td>
                            <td>$<?= number_format((float) $item['price'], 2) ?></td>
                            <td><?= (int) $item['stock'] ?></td>
                            <td><?= e((string) ($item['category'] ?? '')) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <footer>INS3064 &middot; Week 10 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
