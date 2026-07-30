<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_auth();

$title = 'Admin Accounts';
$activePage = 'accounts';
include __DIR__ . '/../../includes/header.php';

$pendingUsers = get_pending_users();
?>
<h2>Admin Accounts</h2>
<p class="muted">Manage user accounts from this PHP admin view.</p>
<div class="card">
    <table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($pendingUsers as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                    <td><?php echo $user['verified'] ? 'Active' : 'Pending'; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
