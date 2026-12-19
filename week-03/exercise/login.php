<?php
/**
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 * Assignment: Week 03 - Exercise C: Login Form with Attempt Lockout (Bonus)
 * Description: Hardcoded credential check (admin / 123456) using PHP sessions to track
 *              failed attempts and lock the account after 3 consecutive failures.
 */

session_start();

$validUser = 'admin';
$validPass = '123456';
$maxAttempts = 3;

if (!isset($_SESSION['attempts'])) {
    $_SESSION['attempts'] = 0;
}

// Reset failed attempts counter
if (isset($_GET['reset'])) {
    $_SESSION['attempts'] = 0;
    header('Location: login.php');
    exit;
}

$message = '';
$messageType = '';
$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_SESSION['attempts'] >= $maxAttempts) {
        $message = 'Account locked due to 3 failed login attempts. Click "Reset Attempts" to try again.';
        $messageType = 'error';
    } else {
        $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

        if ($username === $validUser && $password === $validPass) {
            $_SESSION['attempts'] = 0;
            $message = 'Login successful! Welcome back, ' . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . '.';
            $messageType = 'success';
        } else {
            $_SESSION['attempts']++;
            $remaining = max(0, $maxAttempts - $_SESSION['attempts']);
            if ($remaining === 0) {
                $message = 'Account locked after 3 failed attempts.';
            } else {
                $message = "Invalid credentials. You have {$remaining} attempt(s) remaining.";
            }
            $messageType = 'error';
        }
    }
}

$isLocked = $_SESSION['attempts'] >= $maxAttempts;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form | Week 03 Exercise C</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 440px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin-top: 0; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #bdcbc6; border-radius: 6px; font: inherit; }
        input:disabled { background: #e9eeec; cursor: not-allowed; }
        .actions { display: flex; gap: 10px; align-items: center; margin-top: 12px; }
        button { padding: 10px 18px; border: 0; border-radius: 6px; background: #145a50; color: #fff; font-weight: 700; cursor: pointer; }
        button:disabled { background: #9db2ad; cursor: not-allowed; }
        a.reset { color: #145a50; text-decoration: none; font-weight: 700; font-size: 0.9rem; }
        .msg { padding: 12px 14px; border-radius: 8px; margin-bottom: 16px; }
        .msg.success { background: #e8f7ee; border: 1px solid #86c7a0; color: #125335; }
        .msg.error { background: #fdecec; border: 1px solid #e6a8a8; color: #9c1c1c; }
        .hint { font-size: 0.85rem; color: #5d6d68; margin-bottom: 16px; }
        footer { margin-top: 22px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Login</h1>
        <p class="hint">Demo credentials: <code>admin</code> / <code>123456</code> &middot; Failed attempts: <strong><?php echo (int) $_SESSION['attempts']; ?>/<?php echo $maxAttempts; ?></strong></p>

        <?php if ($message !== ''): ?>
            <div class="msg <?php echo $messageType; ?>"><?php echo $message; ?></div>
        <?php elseif ($isLocked): ?>
            <div class="msg error">Account locked. Please reset attempts to continue.</div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $isLocked ? 'disabled' : ''; ?> required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" <?php echo $isLocked ? 'disabled' : ''; ?> required>
            </div>
            <div class="actions">
                <button type="submit" <?php echo $isLocked ? 'disabled' : ''; ?>>Sign In</button>
                <a class="reset" href="login.php?reset=1">Reset Attempts</a>
            </div>
        </form>

        <footer>INS3064 &middot; Week 03 Exercise C &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
