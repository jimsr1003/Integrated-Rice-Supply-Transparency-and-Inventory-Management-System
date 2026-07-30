<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$title = 'Pending Verification';
$activePage = 'pending-verification';
include __DIR__ . '/../includes/header.php';

$pendingEmail = $_SESSION['pending_email'] ?? null;
$pendingUsers = [];
if (is_logged_in() && user_role() === 'admin') {
    $pendingUsers = get_pending_users();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_id']) && user_role() === 'admin') {
        approve_pending_user($_POST['approve_id']);
        header('Location: ' . url('pending-verification/'));
    exit;
}
?>
<h2>Pending Verification</h2>
<p class="muted">Review account verification status.</p>
<?php if ($pendingEmail && !is_logged_in()): ?>
    <div class="card">
        <p>Your account registration for <strong><?php echo htmlspecialchars($pendingEmail); ?></strong> is pending approval.</p>
        <p>Please check back later when your account is verified.</p>
    </div>
<?php elseif (!empty($pendingUsers)): ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr><th>Email</th><th>Name</th><th>Role</th><th>Action</th></tr>
            </thead>
            <tbody>
                <?php foreach ($pendingUsers as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['email']); ?></td>
                    <td><?php echo htmlspecialchars($user['name']); ?></td>
                    <td><?php echo htmlspecialchars($user['role']); ?></td>
                    <td>
                        <form method="post" style="margin:0;">
                            <input type="hidden" name="approve_id" value="<?php echo htmlspecialchars($user['id']); ?>">
                            <button class="btn btn-primary" type="submit">Approve</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="card">
        <p>There are no pending verification items at this time.</p>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
