<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_auth();

$title = 'Admin Documents';
$activePage = 'documents';
include __DIR__ . '/../../includes/header.php';

$pendingDocs = get_pending_documents();
?>
<h2>Admin Documents</h2>
<p class="muted">Review or reject submitted documents.</p>
<div class="card">
    <?php if (empty($pendingDocs)): ?>
        <p>No pending documents.</p>
    <?php else: ?>
        <table class="table">
            <thead><tr><th>File</th><th>Owner</th><th>Status</th></tr></thead>
            <tbody>
                <?php foreach ($pendingDocs as $doc): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($doc['fileName']); ?></td>
                        <td><?php echo htmlspecialchars($doc['userId']); ?></td>
                        <td><?php echo htmlspecialchars($doc['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
