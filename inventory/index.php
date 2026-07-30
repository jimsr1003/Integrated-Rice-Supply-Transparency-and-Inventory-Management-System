<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_auth();

$title = 'Inventory';
$activePage = 'inventory';
include __DIR__ . '/../includes/header.php';

$stocks = get_user_stocks(current_user_id() ?? '');
?>
<h2>Inventory</h2>
<p class="muted">Manage your rice stock listings.</p>
<div class="card">
    <p class="muted">Manage your stock listings and add new rice inventory.</p>
    <a href="<?php echo htmlspecialchars(url('inventory/add/')); ?>" class="btn btn-primary">Add Stock</a>
</div>
<?php if (empty($stocks)): ?>
    <div class="card">
        <p>No inventory available.</p>
    </div>
<?php else: ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr><th>Variety</th><th>Quantity</th><th>Price</th></tr>
            </thead>
            <tbody>
                <?php foreach ($stocks as $stock): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($stock['variety']); ?></td>
                        <td><?php echo htmlspecialchars($stock['quantity']); ?> <?php echo htmlspecialchars($stock['unit']); ?></td>
                        <td>₱<?php echo htmlspecialchars($stock['unitPrice']); ?>/kg</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
