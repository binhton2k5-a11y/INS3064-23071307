<?php
/**
 * INS3064 - Week 14 - Exercise A: Secure Login with CSRF, PDO & Session Regeneration
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';

if (isset($_SESSION['sec_user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$flash = $_SESSION['sec_flash'] ?? '';
unset($_SESSION['sec_flash']);
$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCSRF();

    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $pdo = getSecureDb();
    $stmt = $pdo->prepare('SELECT id, username, email, password_hash FROM users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['sec_user_id'] = (int) $user['id'];
        $_SESSION['sec_username'] = $user['username'];
        $_SESSION['sec_email'] = $user['email'];
        generateCSRFToken();
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login | Week 14 Exercise A</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <strong>Secure App (Week 14)</strong>
        <div><a href="login.php">Login</a><a href="register.php">Register</a></div>
    </nav>
    <main>
        <h1>Secure Sign In</h1>
        <?php if ($flash !== ''): ?><div class="alert success"><?= e($flash) ?></div><?php endif; ?>
        <?php if ($error !== ''): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" action="login.php" novalidate>
            <?= csrfField() ?>
            <div class="field"><label for="username">Username</label><input id="username" name="username" type="text" value="<?= e($username) ?>" required></div>
            <div class="field"><label for="password">Password</label><input id="password" name="password" type="password" required></div>
            <button class="btn" type="submit">Login</button>
            <a class="btn secondary" href="register.php">Register</a>
        </form>
    </main>
    <footer>INS3064 &middot; Week 14 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
