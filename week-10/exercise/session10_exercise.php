<?php
/**
 * INS3064 - Week 10 - Exercises B & C: Full PDO CRUD + Search & Pagination
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 */

session_start();

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['w10_flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['w10_flash'])) {
        return null;
    }
    $flash = $_SESSION['w10_flash'];
    unset($_SESSION['w10_flash']);
    return $flash;
}

$host = 'localhost';
$dbname = 'store_db';
$username = 'root';
$password = '';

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
} catch (PDOException $ex) {
    error_log('Week 10 CRUD DB error: ' . $ex->getMessage());
    http_response_code(500);
    exit('Database connection failed. Please import week-10/exercise/setup.sql first.');
}

$action = $_GET['action'] ?? 'list';
$errors = [];
$formData = ['name' => '', 'description' => '', 'price' => '', 'stock' => '0', 'category' => ''];

// Handle POST Delete
if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if ($id) {
        $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
        $stmt->execute([':id' => $id]);
        setFlash('success', 'Product deleted successfully.');
    }
    header('Location: session10_exercise.php');
    exit;
}

// Handle Add (Create)
if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'name' => trim((string) ($_POST['name'] ?? '')),
        'description' => trim((string) ($_POST['description'] ?? '')),
        'price' => trim((string) ($_POST['price'] ?? '')),
        'stock' => trim((string) ($_POST['stock'] ?? '0')),
        'category' => trim((string) ($_POST['category'] ?? '')),
    ];

    if ($formData['name'] === '') {
        $errors[] = 'Product name is required.';
    }
    if (!is_numeric($formData['price']) || (float) $formData['price'] <= 0) {
        $errors[] = 'Price must be a number greater than 0.';
    }
    if (filter_var($formData['stock'], FILTER_VALIDATE_INT) === false || (int) $formData['stock'] < 0) {
        $errors[] = 'Stock must be a non-negative whole number.';
    }

    if ($errors === []) {
        $stmt = $pdo->prepare(
            'INSERT INTO products (name, description, price, stock, category)
             VALUES (:name, :description, :price, :stock, :category)'
        );
        $stmt->execute([
            ':name' => $formData['name'],
            ':description' => $formData['description'],
            ':price' => (float) $formData['price'],
            ':stock' => (int) $formData['stock'],
            ':category' => $formData['category'],
        ]);
        setFlash('success', 'Product added successfully.');
        header('Location: session10_exercise.php');
        exit;
    }
}

// Handle Edit (Update)
$editId = null;
if ($action === 'edit') {
    $editId = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
    if (!$editId) {
        header('Location: session10_exercise.php');
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formData = [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'description' => trim((string) ($_POST['description'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'stock' => trim((string) ($_POST['stock'] ?? '0')),
            'category' => trim((string) ($_POST['category'] ?? '')),
        ];

        if ($formData['name'] === '') {
            $errors[] = 'Product name is required.';
        }
        if (!is_numeric($formData['price']) || (float) $formData['price'] <= 0) {
            $errors[] = 'Price must be a number greater than 0.';
        }
        if (filter_var($formData['stock'], FILTER_VALIDATE_INT) === false || (int) $formData['stock'] < 0) {
            $errors[] = 'Stock must be a non-negative whole number.';
        }

        if ($errors === []) {
            $stmt = $pdo->prepare(
                'UPDATE products
                 SET name = :name, description = :description, price = :price, stock = :stock, category = :category
                 WHERE id = :id'
            );
            $stmt->execute([
                ':name' => $formData['name'],
                ':description' => $formData['description'],
                ':price' => (float) $formData['price'],
                ':stock' => (int) $formData['stock'],
                ':category' => $formData['category'],
                ':id' => $editId,
            ]);
            setFlash('success', 'Product updated successfully.');
            header('Location: session10_exercise.php');
            exit;
        }
    } else {
        $stmt = $pdo->prepare('SELECT id, name, description, price, stock, category FROM products WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $existing = $stmt->fetch();
        if (!$existing) {
            setFlash('error', 'Product not found.');
            header('Location: session10_exercise.php');
            exit;
        }
        $formData = [
            'name' => (string) $existing['name'],
            'description' => (string) ($existing['description'] ?? ''),
            'price' => (string) $existing['price'],
            'stock' => (string) $existing['stock'],
            'category' => (string) ($existing['category'] ?? ''),
        ];
    }
}

// List action with Search + Pagination (10 per page)
$products = [];
$search = trim((string) ($_GET['search'] ?? ''));
$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));
$total = 0;
$totalPages = 1;
$startRow = 0;
$endRow = 0;

if ($action === 'list') {
    $whereSql = '';
    $params = [];
    if ($search !== '') {
        $whereSql = 'WHERE name LIKE :search';
        $params[':search'] = '%' . $search . '%';
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM products {$whereSql}");
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();

    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $listStmt = $pdo->prepare("SELECT id, name, description, price, stock, category FROM products {$whereSql} ORDER BY id ASC LIMIT :offset, :perPage");
    foreach ($params as $k => $v) {
        $listStmt->bindValue($k, $v, PDO::PARAM_STR);
    }
    $listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $listStmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
    $listStmt->execute();
    $products = $listStmt->fetchAll();

    if ($total > 0) {
        $startRow = $offset + 1;
        $endRow = min($offset + count($products), $total);
    }
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store Products CRUD | Week 10 Exercises B &amp; C</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 980px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin-top: 0; }
        .toolbar { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; }
        .search-form { display: flex; gap: 8px; flex-wrap: wrap; }
        input[type=text], input[type=number], textarea { padding: 9px 11px; border: 1px solid #bdcbc6; border-radius: 6px; font: inherit; }
        .field { margin-bottom: 14px; }
        .field label { display: block; font-weight: 700; margin-bottom: 5px; }
        .field input, .field textarea { width: 100%; box-sizing: border-box; }
        .btn { display: inline-block; padding: 9px 15px; border: 0; border-radius: 6px; background: #145a50; color: #fff; font-weight: 700; text-decoration: none; cursor: pointer; font-size: 0.9rem; }
        .btn.secondary { background: #e8f1ee; color: #145a50; }
        .btn.danger { background: #b42318; color: #fff; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d8e2df; padding: 10px 12px; text-align: left; }
        th { background: #145a50; color: #fff; }
        tbody tr:nth-child(even) { background: #f7faf9; }
        .flash { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; }
        .flash.success { background: #e8f7ee; border: 1px solid #86c7a0; color: #125335; }
        .flash.error { background: #fdecec; border: 1px solid #e6a8a8; color: #9c1c1c; }
        .pagination { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 18px; }
        .pagination a, .pagination span { padding: 7px 12px; border: 1px solid #cdd8d5; border-radius: 5px; text-decoration: none; color: #145a50; }
        .pagination .active { background: #145a50; color: #fff; border-color: #145a50; font-weight: 700; }
        footer { margin-top: 22px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Store Products Manager (PDO CRUD + Pagination + Search)</h1>

        <?php if ($flash): ?>
            <div class="flash <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
        <?php endif; ?>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <h2><?= $action === 'add' ? 'Add New Product' : 'Edit Product #' . (int) $editId ?></h2>
            <?php if ($errors !== []): ?>
                <div class="flash error">
                    <ul>
                        <?php foreach ($errors as $err): ?>
                            <li><?= e($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form method="post" action="session10_exercise.php?action=<?= e($action) ?><?= $editId ? '&id=' . (int) $editId : '' ?>">
                <?php if ($editId): ?>
                    <input type="hidden" name="id" value="<?= (int) $editId ?>">
                <?php endif; ?>
                <div class="field">
                    <label for="name">Product Name</label>
                    <input id="name" name="name" type="text" value="<?= e($formData['name']) ?>" required>
                </div>
                <div class="field">
                    <label for="category">Category</label>
                    <input id="category" name="category" type="text" value="<?= e($formData['category']) ?>">
                </div>
                <div class="field">
                    <label for="price">Price ($)</label>
                    <input id="price" name="price" type="number" step="0.01" min="0.01" value="<?= e($formData['price']) ?>" required>
                </div>
                <div class="field">
                    <label for="stock">Stock</label>
                    <input id="stock" name="stock" type="number" min="0" value="<?= e($formData['stock']) ?>" required>
                </div>
                <div class="field">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="3"><?= e($formData['description']) ?></textarea>
                </div>
                <button class="btn" type="submit"><?= $action === 'add' ? 'Create Product' : 'Save Changes' ?></button>
                <a class="btn secondary" href="session10_exercise.php">Cancel</a>
            </form>
        <?php else: ?>
            <div class="toolbar">
                <form class="search-form" method="get" action="session10_exercise.php">
                    <input type="hidden" name="action" value="list">
                    <input type="text" name="search" value="<?= e($search) ?>" placeholder="Search products by name...">
                    <button class="btn" type="submit">Search</button>
                    <?php if ($search !== ''): ?>
                        <a class="btn secondary" href="session10_exercise.php">Clear</a>
                    <?php endif; ?>
                </form>
                <a class="btn" href="session10_exercise.php?action=add">+ Add New Product</a>
            </div>

            <p style="color:#5d6d68;">
                <?php if ($total > 0): ?>
                    Showing <?= $startRow ?>–<?= $endRow ?> of <?= $total ?> products
                <?php else: ?>
                    No matching products found.
                <?php endif; ?>
            </p>

            <?php if ($products !== []): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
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
                                <td><?= e($p['name']) ?></td>
                                <td><?= e((string) ($p['category'] ?? '')) ?></td>
                                <td>$<?= number_format((float) $p['price'], 2) ?></td>
                                <td><?= (int) $p['stock'] ?></td>
                                <td>
                                    <a class="btn secondary" href="session10_exercise.php?action=edit&id=<?= (int) $p['id'] ?>">Edit</a>
                                    <form method="post" action="session10_exercise.php?action=delete" style="display:inline;" onsubmit="return confirm('Delete this product?');">
                                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                                        <button class="btn danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if ($totalPages > 1): ?>
                    <div class="pagination">
                        <?php
                        $q = $search !== '' ? '&search=' . urlencode($search) : '';
                        if ($page > 1): ?>
                            <a href="session10_exercise.php?page=<?= $page - 1 ?><?= $q ?>">&laquo; Previous</a>
                        <?php endif;
                        for ($i = 1; $i <= $totalPages; $i++): ?>
                            <?php if ($i === $page): ?>
                                <span class="active"><?= $i ?></span>
                            <?php else: ?>
                                <a href="session10_exercise.php?page=<?= $i ?><?= $q ?>"><?= $i ?></a>
                            <?php endif;
                        endfor;
                        if ($page < $totalPages): ?>
                            <a href="session10_exercise.php?page=<?= $page + 1 ?><?= $q ?>">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>

        <footer>INS3064 &middot; Week 10 Exercises B &amp; C &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
