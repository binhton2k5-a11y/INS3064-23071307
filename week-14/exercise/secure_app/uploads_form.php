<?php
/**
 * INS3064 - Week 14 - Exercise B: Secure File Upload Form
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';
requireAuth();

$pdo = getSecureDb();
$stmt = $pdo->prepare('SELECT id, original_name, mime_type, file_size, uploaded_at FROM uploaded_files WHERE user_id = :uid ORDER BY id DESC');
$stmt->execute([':uid' => (int) $_SESSION['sec_user_id']]);
$files = $stmt->fetchAll();

$flashSuccess = $_SESSION['upload_success'] ?? '';
$flashError = $_SESSION['upload_error'] ?? '';
unset($_SESSION['upload_success'], $_SESSION['upload_error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure File Upload | Week 14 Exercise B</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <strong>Secure App (Week 14)</strong>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="uploads_form.php">Secure Upload</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    <main>
        <h1>Secure Product Image Upload</h1>
        <?php if ($flashSuccess !== ''): ?><div class="alert success"><?= e($flashSuccess) ?></div><?php endif; ?>
        <?php if ($flashError !== ''): ?><div class="alert error"><?= e($flashError) ?></div><?php endif; ?>

        <form method="post" action="uploads_handler.php" enctype="multipart/form-data">
            <?= csrfField() ?>
            <div class="field">
                <label for="product_image">Select Image (JPEG, PNG, GIF, WebP; max 2 MB)</label>
                <input id="product_image" name="product_image" type="file" accept="image/jpeg,image/png,image/gif,image/webp" required>
            </div>
            <button class="btn" type="submit">Upload Securely</button>
        </form>

        <h2 style="margin-top:26px;">Your Uploaded Files (served via <code>view_file.php</code>)</h2>
        <?php if ($files === []): ?>
            <p>No files uploaded yet.</p>
        <?php else: ?>
            <table>
                <thead><tr><th>Preview</th><th>Original Name</th><th>MIME Type</th><th>Size</th><th>Uploaded</th></tr></thead>
                <tbody>
                    <?php foreach ($files as $f): ?>
                        <tr>
                            <td><img class="preview" src="view_file.php?id=<?= (int) $f['id'] ?>" alt="<?= e($f['original_name']) ?>"></td>
                            <td><a href="view_file.php?id=<?= (int) $f['id'] ?>" target="_blank" rel="noopener"><?= e($f['original_name']) ?></a></td>
                            <td><?= e($f['mime_type']) ?></td>
                            <td><?= number_format((int) $f['file_size'] / 1024, 1) ?> KB</td>
                            <td><?= e($f['uploaded_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
    <footer>INS3064 &middot; Week 14 Exercise B &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
