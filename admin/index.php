<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_auth();

$title = 'Admin Dashboard';
$activePage = 'admin';
include __DIR__ . '/../includes/header.php';
?>
<h2>Admin Dashboard</h2>
<p class="muted">System overview and management</p>
<div class="grid grid-3">
    <div class="card">
        <h3>Total Suppliers</h3>
        <p>24</p>
    </div>
    <div class="card">
        <h3>Total Farmers</h3>
        <p>156</p>
    </div>
    <div class="card">
        <h3>Total Importers</h3>
        <p>18</p>
    </div>
    <div class="card">
        <h3>Active Listings</h3>
        <p>287</p>
    </div>
    <div class="card">
        <h3>Pending Verifications</h3>
        <p>12</p>
    </div>
    <div class="card">
        <h3>Pending Documents</h3>
        <p>8</p>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
