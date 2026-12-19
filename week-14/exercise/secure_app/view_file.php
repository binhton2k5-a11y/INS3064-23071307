<?php
/**
 * INS3064 - Week 14 - Exercise B: Authenticated File Viewer
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';
requireAuth();

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    http_response_code(404);
    exit('File not found.');
}

$pdo = getSecureDb();
$stmt = $pdo->prepare('SELECT stored_name, mime_type, file_size FROM uploaded_files WHERE id = :id AND user_id = :uid LIMIT 1');
$stmt->execute([':id' => $id, ':uid' => (int) $_SESSION['sec_user_id']]);
$file = $stmt->fetch();

if (!$file) {
    http_response_code(404);
    exit('File not found.');
}

$path = __DIR__ . '/secure_uploads/' . basename((string) $file['stored_name']);
if (!is_file($path)) {
    http_response_code(404);
    exit('File missing on disk.');
}

header('Content-Type: ' . $file['mime_type']);
header('Content-Length: ' . filesize($path));
readfile($path);
exit;
