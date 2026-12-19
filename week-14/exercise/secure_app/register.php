<?php
/**
 * INS3064 - Week 14 - Exercise A: Secure Registration with CSRF & Prepared Statements
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';

$username = '';
$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCSRF();

    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $errors[] = 'Username must be 3–30 alphanumeric/underscore characters.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if ($errors === []) {
        $pdo = getSecureDb();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :u OR email = :e LIMIT 1');
        $stmt->execute([':u' => $username, ':e' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Username or email is already registered.';
        } else {
            $ins = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (:u, :e, :h)');
            $ins->execute([
                ':u' => $username,
                ':e' => $email,
                ':h' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            $_SESSION['sec_flash'] = 'Account created successfully! Please sign in.';
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Register | Week 14 Exercise A</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <strong>Secure App (Week 14)</strong>
        <div><a href="login.php">Login</a><a href="register.php">Register</a></div>
    </nav>
    <main>
        <h1>Secure Registration</h1>
        <?php if ($errors !== []): ?>
            <div class="alert error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
        <?php endif; ?>
        <form method="post" action="register.php" novalidate>
            <?= csrfField() ?>
            <div class="field"><label for="username">Username</label><input id="username" name="username" type="text" value="<?= e($username) ?>" required></div>
            <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="<?= e($email) ?>" required></div>
            <div class="field"><label for="password">Password (min 8 chars)</label><input id="password" name="password" type="password" required></div>
            <div class="field"><label for="confirm_password">Confirm Password</label><input id="confirm_password" name="confirm_password" type="password" required></div>
            <button class="btn" type="submit">Register</button>
            <a class="btn secondary" href="login.php">Back to Login</a>
        </form>
    </main>
    <footer>INS3064 &middot; Week 14 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
