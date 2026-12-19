<?php
$pageTitle = $pageTitle ?? 'Auth App';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Week 13 Auth App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <strong>Auth App (Week 13)</strong>
        <div>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Hello, <strong><?= e((string) $_SESSION['username']) ?></strong> (<?= e((string) $_SESSION['role']) ?>)</span>
                <a href="dashboard.php">Dashboard</a>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="admin_dashboard.php">Admin Panel</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </nav>
    <main>
