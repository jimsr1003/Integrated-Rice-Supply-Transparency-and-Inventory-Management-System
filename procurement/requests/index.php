<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_auth();

$title = 'Procurement Requests';
$activePage = 'requests';
include __DIR__ . '/../../includes/header.php';

$userId = current_user_id() ?? '';
$role = user_role();
if ($role === 'admin') {
    $requests = get_requests();
} elseif ($role === 'supplier') {
    $requests = get_user_requests($userId, 'sent');
} else {
    $requests = get_user_requests($userId, 'received');
}
?>
<h2>Procurement Requests</h2>
<p class="muted">Track your procurement requests.</p>
<div class="card">
    <?php if (empty($requests)): ?>
        <p>No procurement requests found.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Variety</th><th>Quantity</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($request['id']); ?></td>
                        <td><?php echo htmlspecialchars($request['variety']); ?></td>
                        <td><?php echo htmlspecialchars($request['quantityRequested']); ?> <?php echo htmlspecialchars($request['unit']); ?></td>
                        <td><?php echo htmlspecialchars($request['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
