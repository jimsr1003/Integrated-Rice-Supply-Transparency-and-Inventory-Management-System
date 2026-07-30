<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_auth();

$title = 'Dashboard';
$activePage = 'dashboard';
include __DIR__ . '/../includes/header.php';
$user = current_user();
$totalRequests = count(get_requests());
$totalStocks = count(get_stocks());
$averagePrice = $totalStocks > 0 ? array_sum(array_column(get_stocks(), 'unitPrice')) / $totalStocks : 0;
?>
<h2>Welcome, <?php echo htmlspecialchars($user['name'] ?? 'User'); ?>!</h2>
<p class="muted">Manage your rice supply operations through the PHP portal.</p>
<div class="grid grid-3">
    <div class="card">
        <h3>Active Requests</h3>
        <div class="stat"><?php echo htmlspecialchars((string) $totalRequests); ?></div>
    </div>
    <div class="card">
        <h3>Stock Listings</h3>
        <div class="stat"><?php echo htmlspecialchars((string) $totalStocks); ?></div>
    </div>
    <div class="card">
        <h3>Average Price</h3>
        <div class="stat">₱<?php echo htmlspecialchars(number_format($averagePrice, 2)); ?>/kg</div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
