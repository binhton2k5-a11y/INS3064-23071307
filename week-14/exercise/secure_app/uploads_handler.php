<?php
/**
 * INS3064 - Week 14 - Exercise B: Secure File Upload Handler
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: uploads_form.php');
    exit;
}

verifyCSRF();

if (!isset($_FILES['product_image']) || ($_FILES['product_image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
    $_SESSION['upload_error'] = 'Please choose a valid image file to upload.';
    header('Location: uploads_form.php');
    exit;
}

$file = $_FILES['product_image'];
if ((int) $file['size'] > 2 * 1024 * 1024) {
    $_SESSION['upload_error'] = 'File size must not exceed 2 MB.';
    header('Location: uploads_form.php');
    exit;
}

// Validate actual MIME type using finfo_file()
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
if ($finfo) {
    finfo_close($finfo);
}

$mimeToExt = [
    'image/jpeg' => ['jpg', 'jpeg'],
    'image/png'  => ['png'],
    'image/gif'  => ['gif'],
    'image/webp' => ['webp'],
];

$origExt = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
if (!is_string($mime) || !isset($mimeToExt[$mime]) || !in_array($origExt, $mimeToExt[$mime], true) || @getimagesize($file['tmp_name']) === false) {
    $_SESSION['upload_error'] = 'Invalid image file or mismatched file extension and MIME type.';
    header('Location: uploads_form.php');
    exit;
}

$safeExt = $mimeToExt[$mime][0];
$storedName = bin2hex(random_bytes(16)) . '.' . $safeExt;
$targetDir = __DIR__ . '/secure_uploads';
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

$dest = $targetDir . '/' . $storedName;
if (!move_uploaded_file($file['tmp_name'], $dest)) {
    $_SESSION['upload_error'] = 'Failed to store uploaded file safely.';
    header('Location: uploads_form.php');
    exit;
}

$pdo = getSecureDb();
$stmt = $pdo->prepare(
    'INSERT INTO uploaded_files (user_id, original_name, stored_name, mime_type, file_size)
     VALUES (:uid, :orig, :stored, :mime, :size)'
);
$stmt->execute([
    ':uid' => (int) $_SESSION['sec_user_id'],
    ':orig' => basename((string) $file['name']),
    ':stored' => $storedName,
    ':mime' => $mime,
    ':size' => (int) $file['size'],
]);

$_SESSION['upload_success'] = 'Image uploaded securely!';
header('Location: uploads_form.php');
exit;
