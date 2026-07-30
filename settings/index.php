<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_auth();

$title = 'Settings';
$activePage = 'settings';
include __DIR__ . '/../includes/header.php';
?>
<h2>Settings</h2>
<p class="muted">Manage your profile and preferences.</p>
<div class="card">
    <p>This PHP version currently supports authentication and navigation.</p>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
