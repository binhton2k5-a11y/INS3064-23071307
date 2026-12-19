<?php
/**
 * INS3064 - Week 12 - Exercises A & B: Create Product with Validated Image Upload
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';

$pdo = getDb();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
$categoryIds = array_map(fn($c) => (int) $c['id'], $categories);

$values = ['name' => '', 'category_id' => '', 'price' => '', 'stock' => '0', 'description' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (array_keys($values) as $k) {
        $values[$k] = trim((string) ($_POST[$k] ?? ''));
    }

    if ($values['name'] === '') {
        $errors[] = 'Product name is required.';
    }
    if (!in_array((int) $values['category_id'], $categoryIds, true)) {
        $errors[] = 'Please choose a valid category.';
    }
    if (!is_numeric($values['price']) || (float) $values['price'] <= 0) {
        $errors[] = 'Price must be greater than 0.';
    }
    if (filter_var($values['stock'], FILTER_VALIDATE_INT) === false || (int) $values['stock'] < 0) {
        $errors[] = 'Stock must be a non-negative integer.';
    }

    $uploadedImage = null;
    if ($errors === [] && isset($_FILES['image'])) {
        $uploadedImage = handleImageUpload($_FILES['image'], $errors);
    }

    if ($errors === []) {
        $stmt = $pdo->prepare(
            'INSERT INTO products (category_id, name, description, price, stock, image)
             VALUES (:cat, :name, :desc, :price, :stock, :image)'
        );
        $stmt->execute([
            ':cat' => (int) $values['category_id'],
            ':name' => $values['name'],
            ':desc' => $values['description'],
            ':price' => (float) $values['price'],
            ':stock' => (int) $values['stock'],
            ':image' => $uploadedImage,
        ]);
        setFlash('success', 'Product "' . $values['name'] . '" created successfully.');
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Week 12 Exercise</title>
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
        <h1>Add New Product</h1>
        <?php if ($errors !== []): ?>
            <div class="flash error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="create.php" enctype="multipart/form-data">
            <div class="field">
                <label for="name">Product Name</label>
                <input id="name" name="name" type="text" value="<?= e($values['name']) ?>" required>
            </div>
            <div class="field">
                <label for="category_id">Category</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= (string) $cat['id'] === $values['category_id'] ? 'selected' : '' ?>>
                            <?= e($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="price">Price ($)</label>
                <input id="price" name="price" type="number" step="0.01" min="0.01" value="<?= e($values['price']) ?>" required>
            </div>
            <div class="field">
                <label for="stock">Stock</label>
                <input id="stock" name="stock" type="number" min="0" value="<?= e($values['stock']) ?>" required>
            </div>
            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="3"><?= e($values['description']) ?></textarea>
            </div>
            <div class="field">
                <label for="image">Product Image (JPEG, PNG, GIF, WebP; max 2 MB)</label>
                <input id="image" name="image" type="file" accept="image/*">
            </div>
            <button class="btn" type="submit">Create Product</button>
            <a class="btn secondary" href="index.php">Cancel</a>
        </form>
    </main>
    <footer>INS3064 &middot; Week 12 Exercises A–B &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
