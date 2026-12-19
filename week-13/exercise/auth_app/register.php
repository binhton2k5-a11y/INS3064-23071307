<?php
/**
 * INS3064 - Week 13 - Exercise A: User Registration
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';

$username = '';
$email = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');

    if ($username === '' || !preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $errors[] = 'Username must be 3–30 characters (letters, numbers, underscore only).';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if ($errors === []) {
        $pdo = getAuthDb();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :u OR email = :e LIMIT 1');
        $stmt->execute([':u' => $username, ':e' => $email]);
        if ($stmt->fetch()) {
            $errors[] = 'Username or email is already taken.';
        } else {
            $ins = $pdo->prepare('INSERT INTO users (username, email, password_hash, role) VALUES (:u, :e, :h, :r)');
            $ins->execute([
                ':u' => $username,
                ':e' => $email,
                ':h' => password_hash($password, PASSWORD_DEFAULT),
                ':r' => 'user',
            ]);
            $_SESSION['auth_flash'] = 'Registration successful! Please sign in.';
            header('Location: login.php');
            exit;
        }
    }
}

$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<h1>Create Account</h1>
<?php if ($errors !== []): ?>
    <div class="alert error">
        <ul>
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="register.php" novalidate>
    <div class="field">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" value="<?= e($username) ?>" required>
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="<?= e($email) ?>" required>
    </div>
    <div class="field">
        <label for="password">Password (min 6 chars)</label>
        <input id="password" name="password" type="password" required>
    </div>
    <div class="field">
        <label for="confirm_password">Confirm Password</label>
        <input id="confirm_password" name="confirm_password" type="password" required>
    </div>
    <button class="btn" type="submit">Register</button>
    <a class="btn secondary" href="login.php">Already have an account?</a>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
