<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_auth();

$title = 'Reports';
$activePage = 'reports';
include __DIR__ . '/../includes/header.php';
?>
<h2>Reports</h2>
<p class="muted">Operational metrics and supply analytics.</p>
<div class="card">
    <p>Monthly rice volume is trending upward.</p>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
