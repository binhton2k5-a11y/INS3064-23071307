<?php
/**
 * INS3064 - Week 12 - Exercises A & B: Product Listing with Category JOIN & Thumbnails
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';

$pdo = getDb();
$stmt = $pdo->query(
    'SELECT p.id, p.name, p.price, p.stock, p.image, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON p.category_id = c.id
     ORDER BY p.id DESC'
);
$products = $stmt->fetchAll();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Manager | Week 12 Exercise</title>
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
        <div class="topbar">
            <h1>Products (<?= count($products) ?> total)</h1>
            <a class="btn" href="create.php">+ Add New Product</a>
        </div>

        <?php if ($flash): ?>
            <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <?php if ($products === []): ?>
            <p>No products yet. Click "Add New Product" to create one.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $p): ?>
                        <tr>
                            <td><?= (int) $p['id'] ?></td>
                            <td>
                                <?php if (!empty($p['image']) && file_exists(__DIR__ . '/uploads/' . $p['image'])): ?>
                                    <img class="thumb" src="uploads/<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>">
                                <?php else: ?>
                                    <span class="placeholder">No Img</span>
                                <?php endif; ?>
                                <strong><?= e($p['name']) ?></strong>
                            </td>
                            <td><?= e((string) ($p['category_name'] ?? 'Uncategorized')) ?></td>
                            <td>$<?= number_format((float) $p['price'], 2) ?></td>
                            <td><?= (int) $p['stock'] ?></td>
                            <td>
                                <a class="btn secondary" href="edit.php?id=<?= (int) $p['id'] ?>">Edit</a>
                                <a class="btn danger" href="delete.php?id=<?= (int) $p['id'] ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
    <footer>INS3064 &middot; Week 12 Exercises A–C &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
