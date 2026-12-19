<?php
/**
 * INS3064 - Week 13 - Exercise C: Role-Based Admin Dashboard (Bonus)
 * Student Name: Hoang Hoa Binh (23071307)
 */

require_once __DIR__ . '/config.php';
requireRole('admin');

$pdo = getAuthDb();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $targetId = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
    $newRole = (string) ($_POST['role'] ?? '');
    if ($targetId && in_array($newRole, ['user', 'admin'], true)) {
        $upd = $pdo->prepare('UPDATE users SET role = :role WHERE id = :id');
        $upd->execute([':role' => $newRole, ':id' => $targetId]);
        if ($targetId === (int) $_SESSION['user_id']) {
            $_SESSION['role'] = $newRole;
        }
        $message = "Updated user #{$targetId} role to '{$newRole}'.";
    }
}

$users = $pdo->query('SELECT id, username, email, role, created_at FROM users ORDER BY id ASC')->fetchAll();
$totalUsers = count($users);
$totalAdmins = count(array_filter($users, fn($u) => $u['role'] === 'admin'));

$pageTitle = 'Admin Panel';
require __DIR__ . '/includes/header.php';
?>
<h1>Admin Dashboard — User Management</h1>
<p>Total users: <strong><?= $totalUsers ?></strong> &middot; Total admins: <strong><?= $totalAdmins ?></strong></p>

<?php if ($message !== ''): ?>
    <div class="alert success"><?= e($message) ?></div>
<?php endif; ?>

<table>
    <thead>
        <tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Created At</th><th>Update Role</th></tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><span class="badge"><?= e($u['role']) ?></span></td>
                <td><?= e($u['created_at']) ?></td>
                <td>
                    <form method="post" action="admin_dashboard.php" style="display:flex;gap:6px;align-items:center;">
                        <input type="hidden" name="user_id" value="<?= (int) $u['id'] ?>">
                        <select name="role" style="padding:5px;border-radius:4px;">
                            <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>user</option>
                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                        </select>
                        <button class="btn" type="submit" style="padding:6px 10px;font-size:0.82rem;">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/includes/footer.php'; ?>
