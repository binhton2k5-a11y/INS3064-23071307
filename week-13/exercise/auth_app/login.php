<?php
/**
 * INS3064 - Week 13 - Exercises A & B: Login with Remember Me
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$flash = $_SESSION['auth_flash'] ?? '';
unset($_SESSION['auth_flash']);

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $remember = !empty($_POST['remember_me']);

    $pdo = getAuthDb();
    $stmt = $pdo->prepare('SELECT id, username, password_hash, role FROM users WHERE username = :u LIMIT 1');
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($remember) {
            issueRememberToken($pdo, (int) $user['id']);
        }

        header('Location: dashboard.php');
        exit;
    }

    $error = 'Invalid username or password.';
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<h1>Sign In</h1>
<p style="font-size:0.88rem;color:#5d6d68;">Demo accounts: <code>admin</code> / <code>admin123</code> (Admin) or <code>student</code> / <code>student123</code> (User).</p>

<?php if ($flash !== ''): ?>
    <div class="alert success"><?= e($flash) ?></div>
<?php endif; ?>
<?php if ($error !== ''): ?>
    <div class="alert error"><?= e($error) ?></div>
<?php endif; ?>

<form method="post" action="login.php" novalidate>
    <div class="field">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" value="<?= e($username) ?>" required>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" required>
    </div>
    <label class="checkbox-row">
        <input type="checkbox" name="remember_me" value="1">
        <span>Remember me for 30 days</span>
    </label>
    <button class="btn" type="submit">Login</button>
    <a class="btn secondary" href="register.php">Create Account</a>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
