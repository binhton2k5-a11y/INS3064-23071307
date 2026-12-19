<?php
/**
 * INS3064 - Week 14 - Exercise C: Hardened Rewrite of vulnerable.php
 * Student Name: Hoang Hoa Binh (23071307)
 * Description: Fixes all 17 vulnerabilities documented in security_audit.md using
 *              PDO prepared statements, CSRF tokens, htmlspecialchars(), password_verify(),
 *              session regeneration, validated file uploads, and HTTP security headers.
 */

declare(strict_types=1);

// Fix #17: Send HTTP security headers on every response
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self' 'unsafe-inline'");

// Fix #1: Secure session configuration
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'samesite' => 'Lax',
    ]);
    session_start();
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['audit_csrf'])) {
        $_SESSION['audit_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['audit_csrf'];
}

function verifyCsrfToken(): void
{
    $token = isset($_POST['csrf_token']) && is_string($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!hash_equals(csrfToken(), $token)) {
        http_response_code(403);
        exit('403 Forbidden: Invalid CSRF token.');
    }
}

// Fix #2 & #16: Safe PDO connection with real prepared statements & no raw DB errors shown
try {
    $pdo = new PDO('mysql:host=localhost;charset=utf8mb4', 'root', '', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS ins3064_w14_audit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    $pdo->exec('USE ins3064_w14_audit');
    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(150) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            bio TEXT,
            avatar VARCHAR(255) DEFAULT NULL
        ) ENGINE=InnoDB'
    );
    if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
        $seed = $pdo->prepare('INSERT INTO users (username, email, password_hash, bio) VALUES (:u, :e, :h, :b)');
        $seed->execute([
            ':u' => 'hoangbinh',
            ':e' => 'binh@example.com',
            ':h' => password_hash('SecurePass123!', PASSWORD_DEFAULT),
            ':b' => 'INS3064 student',
        ]);
    }
} catch (PDOException $ex) {
    error_log('secure_version.php DB error: ' . $ex->getMessage());
    http_response_code(500);
    exit('Service temporarily unavailable.');
}

$messages = [];
$searchQuery = '';
$searchResults = [];

// Fix #3 & #4: Search using prepared statement + escaped output
if (isset($_GET['q']) && is_string($_GET['q'])) {
    $searchQuery = trim($_GET['q']);
    $stmt = $pdo->prepare('SELECT username, email FROM users WHERE username LIKE :q ORDER BY username ASC');
    $stmt->execute([':q' => '%' . $searchQuery . '%']);
    $searchResults = $stmt->fetchAll();
}

// Fix #5, #6, #7, #8: Secure Login with CSRF, PDO, password_verify, session_regenerate_id, generic error
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    verifyCsrfToken();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['audit_user_id'] = (int) $user['id'];
        $_SESSION['audit_username'] = $user['username'];
        $_SESSION['audit_csrf'] = bin2hex(random_bytes(32));
        $messages[] = 'Welcome, ' . $user['username'] . '!';
    } else {
        $messages[] = 'Invalid username or password.';
    }
}

// Fix #9, #10, #11: Authenticated Profile Update with CSRF, prepared statement, and escaped confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_bio'])) {
    verifyCsrfToken();
    if (!isset($_SESSION['audit_user_id'])) {
        $messages[] = 'Please sign in before updating your bio.';
    } else {
        $bio = trim((string) ($_POST['bio'] ?? ''));
        $stmt = $pdo->prepare('UPDATE users SET bio = :bio WHERE id = :id');
        $stmt->execute([':bio' => $bio, ':id' => (int) $_SESSION['audit_user_id']]);
        $messages[] = 'Bio updated! You wrote: ' . $bio;
    }
}

// Fix #12, #13, #14, #15: Secure Avatar Upload with finfo_file(), size cap, random name, protected folder
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['avatar'])) {
    verifyCsrfToken();
    if (!isset($_SESSION['audit_user_id'])) {
        $messages[] = 'Please sign in before uploading an avatar.';
    } else {
        $file = $_FILES['avatar'];
        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            $messages[] = 'Upload failed.';
        } elseif ((int) $file['size'] > 2 * 1024 * 1024) {
            $messages[] = 'Avatar must be 2 MB or smaller.';
        } else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = $finfo ? finfo_file($finfo, $file['tmp_name']) : false;
            if ($finfo) {
                finfo_close($finfo);
            }
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
            if (!is_string($mime) || !isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
                $messages[] = 'Invalid image file.';
            } else {
                $dir = __DIR__ . '/secure_app/secure_uploads';
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $safeFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                if (move_uploaded_file($file['tmp_name'], $dir . '/' . $safeFile)) {
                    $upd = $pdo->prepare('UPDATE users SET avatar = :av WHERE id = :id');
                    $upd->execute([':av' => $safeFile, ':id' => (int) $_SESSION['audit_user_id']]);
                    $messages[] = 'Avatar uploaded safely as: ' . $safeFile;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hardened Version | Week 14 Exercise C</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 28px 16px; }
        main { max-width: 720px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 24px; }
        h1, h2 { color: #145a50; }
        section { margin-bottom: 22px; padding-bottom: 16px; border-bottom: 1px solid #e4ece9; }
        input, textarea { width: 100%; box-sizing: border-box; padding: 8px; margin: 6px 0 10px; border: 1px solid #bdcbc6; border-radius: 5px; }
        button { padding: 8px 16px; border: 0; border-radius: 5px; background: #145a50; color: #fff; font-weight: 700; cursor: pointer; }
        .msg { background: #eaf6f0; border: 1px solid #96cbb0; padding: 10px 14px; border-radius: 6px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <main>
        <h1>Hardened Rewrite of <code>vulnerable.php</code></h1>
        <p style="font-size:0.88rem;color:#5d6d68;">Demo login: <code>hoangbinh</code> / <code>SecurePass123!</code></p>

        <?php foreach ($messages as $m): ?>
            <div class="msg"><?= e($m) ?></div>
        <?php endforeach; ?>

        <section>
            <h2>Search Users</h2>
            <form method="get" action="secure_version.php">
                <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="Search username...">
                <button type="submit">Search</button>
            </form>
            <?php if ($searchQuery !== ''): ?>
                <p>Results for: <strong><?= e($searchQuery) ?></strong></p>
                <ul>
                    <?php foreach ($searchResults as $row): ?>
                        <li><?= e($row['username']) ?> (<?= e($row['email']) ?>)</li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>

        <section>
            <h2>Login</h2>
            <form method="post" action="secure_version.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login" value="1">Login</button>
            </form>
        </section>

        <section>
            <h2>Update Bio</h2>
            <form method="post" action="secure_version.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <textarea name="bio" rows="3" placeholder="Enter your bio..."></textarea>
                <button type="submit" name="update_bio" value="1">Update Bio</button>
            </form>
        </section>

        <section>
            <h2>Upload Avatar</h2>
            <form method="post" action="secure_version.php" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp" required>
                <button type="submit">Upload</button>
            </form>
        </section>
    </main>
</body>
</html>
