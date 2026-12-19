<?php
/**
 * INS3064 - Week 12 - Exercises A & B: Edit Product & Replace Image
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';

$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$pdo = getDb();
$stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Product not found.');
    header('Location: index.php');
    exit;
}

$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name ASC')->fetchAll();
$categoryIds = array_map(fn($c) => (int) $c['id'], $categories);

$values = [
    'name' => (string) $product['name'],
    'category_id' => (string) ($product['category_id'] ?? ''),
    'price' => (string) $product['price'],
    'stock' => (string) $product['stock'],
    'description' => (string) ($product['description'] ?? ''),
];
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

    $imageName = $product['image'];
    $newImage = null;
    if ($errors === [] && isset($_FILES['image'])) {
        $newImage = handleImageUpload($_FILES['image'], $errors);
    }

    if ($errors === []) {
        if ($newImage !== null) {
            if (!empty($imageName) && file_exists(__DIR__ . '/uploads/' . $imageName)) {
                @unlink(__DIR__ . '/uploads/' . $imageName);
            }
            $imageName = $newImage;
        }

        $upd = $pdo->prepare(
            'UPDATE products
             SET category_id = :cat, name = :name, description = :desc, price = :price, stock = :stock, image = :image
             WHERE id = :id'
        );
        $upd->execute([
            ':cat' => (int) $values['category_id'],
            ':name' => $values['name'],
            ':desc' => $values['description'],
            ':price' => (float) $values['price'],
            ':stock' => (int) $values['stock'],
            ':image' => $imageName,
            ':id' => $id,
        ]);
        setFlash('success', 'Product updated successfully.');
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
    <title>Edit Product | Week 12 Exercise</title>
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
        <h1>Edit Product #<?= (int) $id ?></h1>
        <?php if ($errors !== []): ?>
            <div class="flash error">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="edit.php?id=<?= (int) $id ?>" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= (int) $id ?>">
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
            <?php if (!empty($product['image']) && file_exists(__DIR__ . '/uploads/' . $product['image'])): ?>
                <div class="field">
                    <label>Current Image</label>
                    <img class="thumb" style="width:96px;height:96px;" src="uploads/<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
                </div>
            <?php endif; ?>
            <div class="field">
                <label for="image">Replace Image (optional; max 2 MB)</label>
                <input id="image" name="image" type="file" accept="image/*">
            </div>
            <button class="btn" type="submit">Save Changes</button>
            <a class="btn secondary" href="index.php">Cancel</a>
        </form>
    </main>
    <footer>INS3064 &middot; Week 12 Exercises A–B &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
