<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_auth();

$title = 'Incoming Requests';
$activePage = 'incoming';
include __DIR__ . '/../../includes/header.php';

$userId = current_user_id() ?? '';
$role = user_role();
if ($role === 'admin') {
    $requests = get_requests();
} else {
    $requests = get_user_requests($userId, 'received');
}
?>
<h2>Incoming Requests</h2>
<p class="muted">Review incoming procurement requests.</p>
<div class="card">
    <?php if (empty($requests)): ?>
        <p>No incoming requests at the moment.</p>
    <?php else: ?>
        <table class="table">
            <thead>
                <tr><th>ID</th><th>Requester</th><th>Variety</th><th>Quantity</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($requests as $request): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($request['id']); ?></td>
                        <td><?php echo htmlspecialchars($request['requesterName'] ?? 'N/A'); ?></td>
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
