<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_auth();

$title = 'Documents';
$activePage = 'documents';
include __DIR__ . '/../includes/header.php';

$documents = get_documents(current_user_id() ?? '');
?>
<h2>Documents</h2>
<p class="muted">Upload and review documents for your account.</p>
<div class="card">
    <a class="btn btn-primary" href="<?php echo htmlspecialchars(url('documents/upload/')); ?>">Upload Document</a>
</div>
<?php if (empty($documents)): ?>
    <div class="card">
        <p>No documents uploaded yet.</p>
    </div>
<?php else: ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr><th>File</th><th>Status</th><th>Uploaded</th></tr>
            </thead>
            <tbody>
                <?php foreach ($documents as $doc): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($doc['fileName']); ?></td>
                        <td><?php echo htmlspecialchars($doc['status']); ?></td>
                        <td><?php echo htmlspecialchars(date('Y-m-d', strtotime($doc['uploadedAt']))); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
