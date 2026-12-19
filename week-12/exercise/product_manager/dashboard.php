<?php
/**
 * INS3064 - Week 12 - Exercise C: Inventory Dashboard Stats (Bonus)
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';

$pdo = getDb();

$summary = $pdo->query(
    'SELECT
        COUNT(*) AS total_products,
        COALESCE(SUM(price * stock), 0) AS total_value,
        COALESCE(AVG(price), 0) AS avg_price,
        SUM(CASE WHEN stock < 10 THEN 1 ELSE 0 END) AS low_stock_count
     FROM products'
)->fetch();

$perCategory = $pdo->query(
    'SELECT c.name AS category_name, COUNT(p.id) AS product_count, COALESCE(SUM(p.stock), 0) AS total_stock
     FROM categories c
     LEFT JOIN products p ON c.id = p.category_id
     GROUP BY c.id, c.name
     ORDER BY product_count DESC'
)->fetchAll();

$lowStock = $pdo->query(
    'SELECT p.id, p.name, p.stock, p.price, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON p.category_id = c.id
     WHERE p.stock < 10
     ORDER BY p.stock ASC'
)->fetchAll();

$mostExpensive = $pdo->query(
    'SELECT name, price, stock FROM products ORDER BY price DESC LIMIT 1'
)->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Dashboard | Week 12 Exercise C</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <strong>Product Manager (Week 12)</strong>
        <div>
            <a href="index.php">Products</a>
            <a href="dashboard.php">Dashboard Stats</a>
        </div>
    </nav>
    <main>
        <h1>Inventory Dashboard</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="label">Total Products</div>
                <div class="value"><?= (int) $summary['total_products'] ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Total Inventory Value</div>
                <div class="value">$<?= number_format((float) $summary['total_value'], 2) ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Average Product Price</div>
                <div class="value">$<?= number_format((float) $summary['avg_price'], 2) ?></div>
            </div>
            <div class="stat-card">
                <div class="label">Low Stock (&lt; 10)</div>
                <div class="value"><?= (int) $summary['low_stock_count'] ?></div>
            </div>
        </div>

        <?php if ($mostExpensive): ?>
            <div class="stat-card" style="margin-bottom:24px;">
                <div class="label">Most Expensive Product</div>
                <div class="value" style="font-size:1.2rem;">
                    <?= e($mostExpensive['name']) ?> &mdash; $<?= number_format((float) $mostExpensive['price'], 2) ?> (Stock: <?= (int) $mostExpensive['stock'] ?>)
                </div>
            </div>
        <?php endif; ?>

        <h2>Products per Category</h2>
        <table>
            <thead>
                <tr><th>Category</th><th>Product Count</th><th>Total Units</th></tr>
            </thead>
            <tbody>
                <?php foreach ($perCategory as $row): ?>
                    <tr>
                        <td><?= e($row['category_name']) ?></td>
                        <td><?= (int) $row['product_count'] ?></td>
                        <td><?= (int) $row['total_stock'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h2 style="margin-top:26px;">Low Stock Alert (&lt; 10 units)</h2>
        <?php if ($lowStock === []): ?>
            <p>All products have healthy stock levels.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr><th>Product</th><th>Category</th><th>Price</th><th>Stock</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($lowStock as $item): ?>
                        <tr>
                            <td><?= e($item['name']) ?></td>
                            <td><?= e((string) ($item['category_name'] ?? 'Uncategorized')) ?></td>
                            <td>$<?= number_format((float) $item['price'], 2) ?></td>
                            <td><strong style="color:#b42318;"><?= (int) $item['stock'] ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
    <footer>INS3064 &middot; Week 12 Exercise C &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
