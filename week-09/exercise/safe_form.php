<?php
/**
 * INS3064 - Week 09 - Exercise A: Safe Form Processing with Try-Catch-Finally
 * Student Name: Hoang Hoa Binh
 * Student ID: 23071307
 */

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$username = '';
$email = '';
$successMessage = '';
$errorMessage = '';
$logMessages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirm = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    try {
        $logMessages[] = 'Started registration processing...';

        if ($username === '' || $email === '' || $password === '' || $confirm === '') {
            throw new Exception('All fields are required.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Please enter a valid email address.');
        }
        if (strlen($password) < 8) {
            throw new Exception('Password must be at least 8 characters.');
        }
        if ($password !== $confirm) {
            throw new Exception('Passwords do not match.');
        }
        if (strtolower($username) === 'admin') {
            throw new Exception("Username 'admin' is already taken.");
        }
        if (str_starts_with($username, 'error_')) {
            throw new Exception('Failed to save user to database.');
        }

        $successMessage = "User '{$username}' ({$email}) was registered successfully!";
        $logMessages[] = 'Registration succeeded.';
    } catch (Exception $ex) {
        $errorMessage = $ex->getMessage();
        $logMessages[] = 'Caught exception: ' . $ex->getMessage();
    } finally {
        $logMessages[] = 'Processing attempt completed at ' . date('Y-m-d H:i:s');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Safe Form Processing | Week 09 Exercise A</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f6f4; color: #20312e; margin: 0; padding: 32px 16px; }
        main { max-width: 560px; margin: 0 auto; background: #fff; border: 1px solid #d7e3df; border-radius: 10px; padding: 26px; }
        h1 { color: #145a50; margin-top: 0; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: 700; margin-bottom: 6px; }
        input { width: 100%; box-sizing: border-box; padding: 10px; border: 1px solid #bdcbc6; border-radius: 6px; font: inherit; }
        button { padding: 10px 20px; border: 0; border-radius: 6px; background: #145a50; color: #fff; font-weight: 700; cursor: pointer; }
        .panel { padding: 14px; border-radius: 8px; margin-bottom: 16px; }
        .success { background: #e8f7ee; border: 1px solid #86c7a0; color: #125335; }
        .error { background: #fdecec; border: 1px solid #e6a8a8; color: #9c1c1c; }
        .log { background: #f4f7fa; border: 1px solid #cdd8e3; color: #2c3e50; font-family: monospace; font-size: 0.88rem; margin-top: 18px; }
        .hint { font-size: 0.85rem; color: #5d6d68; }
        footer { margin-top: 20px; text-align: center; color: #5d6d68; font-size: 0.85rem; }
    </style>
</head>
<body>
    <main>
        <h1>Safe Registration Form (Try–Catch–Finally)</h1>
        <p class="hint">Try username <code>admin</code> (duplicate check) or <code>error_test</code> (simulated DB error).</p>

        <?php if ($successMessage !== ''): ?>
            <div class="panel success"><?= e($successMessage) ?></div>
        <?php endif; ?>
        <?php if ($errorMessage !== ''): ?>
            <div class="panel error"><?= e($errorMessage) ?></div>
        <?php endif; ?>

        <form method="post" action="safe_form.php" novalidate>
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" value="<?= e($username) ?>">
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= e($email) ?>">
            </div>
            <div class="field">
                <label for="password">Password (min 8 chars)</label>
                <input id="password" name="password" type="password">
            </div>
            <div class="field">
                <label for="confirm_password">Confirm Password</label>
                <input id="confirm_password" name="confirm_password" type="password">
            </div>
            <button type="submit">Register</button>
        </form>

        <?php if ($logMessages !== []): ?>
            <div class="panel log">
                <strong>Finally Block Log:</strong>
                <ul>
                    <?php foreach ($logMessages as $line): ?>
                        <li><?= e($line) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <footer>INS3064 &middot; Week 09 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
    </main>
</body>
</html>
