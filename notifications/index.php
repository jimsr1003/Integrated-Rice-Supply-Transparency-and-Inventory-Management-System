<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_auth();

$title = 'Notifications';
$activePage = 'notifications';
include __DIR__ . '/../includes/header.php';

$notifications = get_notifications(current_user_id() ?? '');
?>
<h2>Notifications</h2>
<p class="muted">Review your latest system updates.</p>
<?php if (empty($notifications)): ?>
    <div class="card">
        <p>No notifications at this time.</p>
    </div>
<?php else: ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr><th>Title</th><th>Description</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php foreach ($notifications as $note): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($note['title']); ?></td>
                        <td><?php echo htmlspecialchars($note['message']); ?></td>
                        <td><?php echo $note['read'] ? 'Read' : 'Unread'; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
