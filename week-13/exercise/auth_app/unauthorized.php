<?php
/**
 * INS3064 - Week 13 - Exercise C: 403 Forbidden Page (Bonus)
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';
http_response_code(403);

$pageTitle = '403 Forbidden';
require __DIR__ . '/includes/header.php';
?>
<h1>403 Forbidden — Unauthorized Access</h1>
<div class="alert error">
    You do not have permission to view this page. Administrator privileges are required.
</div>
<p>
    <a class="btn" href="dashboard.php">&larr; Back to Dashboard</a>
    <a class="btn secondary" href="login.php">Sign In with Another Account</a>
</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
