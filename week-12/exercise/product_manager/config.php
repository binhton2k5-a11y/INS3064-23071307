<?php
/**
 * INS3064 - Week 12 - Exercises A, B & C: Product Manager Config & Auto-Setup
 * Student Name: Hoang Hoa Binh (23071307)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function setFlash(string $type, string $message): void
{
    $_SESSION['pm_flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array
{
    if (!isset($_SESSION['pm_flash'])) {
        return null;
    }
    $flash = $_SESSION['pm_flash'];
    unset($_SESSION['pm_flash']);
    return $flash;
}

function getDb(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec('CREATE DATABASE IF NOT EXISTS ins3064_w12_pm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE ins3064_w12_pm');

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS categories (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL UNIQUE
        ) ENGINE=InnoDB'
    );

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            category_id INT NULL,
            name VARCHAR(150) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            stock INT NOT NULL DEFAULT 0,
            image VARCHAR(255) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            CONSTRAINT fk_w12_prod_cat FOREIGN KEY (category_id)
                REFERENCES categories(id) ON DELETE SET NULL
        ) ENGINE=InnoDB'
    );

    if ((int) $pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn() === 0) {
        $pdo->exec("INSERT INTO categories (name) VALUES ('Electronics'), ('Books'), ('Furniture'), ('Accessories')");
    }

    if ((int) $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn() === 0) {
        $stmt = $pdo->prepare('INSERT INTO products (category_id, name, description, price, stock) VALUES (:cat, :name, :desc, :price, :stock)');
        $seed = [
            [1, 'Laptop Pro 14',      '14-inch portable workstation', 1399.00,  8],
            [1, 'Wireless Mouse',     'Bluetooth ergonomic mouse',      29.99, 45],
            [2, 'PHP & MySQL Guide',  'Full-stack reference book',      39.50, 22],
            [3, 'Standing Desk',      'Adjustable height work desk',   389.00,  5],
            [4, 'USB-C 7-in-1 Hub',   'Multiport aluminum adapter',     49.00,  7],
        ];
        foreach ($seed as $item) {
            $stmt->execute([
                ':cat' => $item[0],
                ':name' => $item[1],
                ':desc' => $item[2],
                ':price' => $item[3],
                ':stock' => $item[4],
            ]);
        }
    }

    return $pdo;
}

/**
 * Validate and store an uploaded product image (max 2 MB, real MIME via finfo_file).
 */
function handleImageUpload(array $file, array &$errors): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload failed with error code ' . (int) $file['error'] . '.';
        return null;
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        $errors[] = 'Image must not exceed 2 MB.';
        return null;
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
    if ($finfo) {
        finfo_close($finfo);
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    if (!is_string($mime) || !isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
        $errors[] = 'Only valid JPEG, PNG, GIF, or WebP images are allowed.';
        return null;
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $safeName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $dest = $uploadDir . '/' . $safeName;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $errors[] = 'Could not move uploaded file to uploads directory.';
        return null;
    }

    return $safeName;
}
