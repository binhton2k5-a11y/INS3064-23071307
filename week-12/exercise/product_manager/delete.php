<?php
/**
 * INS3064 - Week 12 - Exercise A: Safe Delete (GET confirmation + POST execution)
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$pdo = getDb();
$stmt = $pdo->prepare('SELECT id, name, image FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $del = $pdo->prepare('DELETE FROM products WHERE id = :id');
    $del->execute([':id' => $id]);
    if (!empty($product['image']) && file_exists(__DIR__ . '/uploads/' . $product['image'])) {
        @unlink(__DIR__ . '/uploads/' . $product['image']);
    }
    setFlash('success', 'Product "' . $product['name'] . '" deleted.');
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Delete | Week 12 Exercise</title>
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
        <h1>Confirm Deletion</h1>
        <p>Are you sure you want to permanently delete <strong><?= e($product['name']) ?></strong>?</p>
        <form method="post" action="delete.php?id=<?= (int) $id ?>">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
            <button class="btn danger" type="submit">Confirm Delete</button>
            <a class="btn secondary" href="index.php">Cancel</a>
        </form>
    </main>
    <footer>INS3064 &middot; Week 12 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
