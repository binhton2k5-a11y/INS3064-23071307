<?php
/**
 * INS3064 - Week 13 - Exercises A & C: Protected User Dashboard
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';
requireLogin();

$pdo = getAuthDb();
$stmt = $pdo->prepare('SELECT id, username, email, role, created_at FROM users WHERE id = :id LIMIT 1');
$stmt->execute([':id' => (int) $_SESSION['user_id']]);
$user = $stmt->fetch();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<h1>Welcome, <?= e((string) $_SESSION['username']) ?>!</h1>
<p>You are signed in with role: <span class="badge"><?= e((string) $_SESSION['role']) ?></span></p>

<?php if ($user): ?>
    <table>
        <tr><th>User ID</th><td><?= (int) $user['id'] ?></td></tr>
        <tr><th>Username</th><td><?= e($user['username']) ?></td></tr>
        <tr><th>Email</th><td><?= e($user['email']) ?></td></tr>
        <tr><th>Role</th><td><?= e($user['role']) ?></td></tr>
        <tr><th>Member Since</th><td><?= e($user['created_at']) ?></td></tr>
    </table>
<?php endif; ?>

<p style="margin-top:20px;">
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <a class="btn" href="admin_dashboard.php">Open Admin Panel</a>
    <?php endif; ?>
    <a class="btn secondary" href="logout.php">Logout</a>
</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
