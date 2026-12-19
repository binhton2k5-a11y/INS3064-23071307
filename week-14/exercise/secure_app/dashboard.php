<?php
/**
 * INS3064 - Week 14 - Exercise A: Protected Dashboard
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';
requireAuth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Dashboard | Week 14 Exercise A</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <strong>Secure App (Week 14)</strong>
        <div>
            <a href="dashboard.php">Dashboard</a>
            <a href="uploads_form.php">Secure Upload</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>
    <main>
        <h1>Welcome, <?= e((string) $_SESSION['sec_username']) ?>!</h1>
        <p><strong>Email:</strong> <?= e((string) ($_SESSION['sec_email'] ?? '')) ?></p>
        <p>All pages in this application enforce CSRF tokens, PDO prepared statements (`ATTR_EMULATE_PREPARES = false`), output escaping with `htmlspecialchars()`, and HTTP security headers.</p>
        <p>
            <a class="btn" href="uploads_form.php">Go to Secure Image Upload (Exercise B)</a>
            <a class="btn secondary" href="logout.php">Logout</a>
        </p>
    </main>
    <footer>INS3064 &middot; Week 14 Exercise A &middot; Hoang Hoa Binh (23071307)</footer>
</body>
</html>
