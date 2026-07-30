<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_auth();

$title = 'Compare Stocks';
$activePage = 'marketplace';
include __DIR__ . '/../../includes/header.php';

$ids = [];
if (!empty($_GET['ids'])) {
    $ids = array_filter(array_map('trim', explode(',', $_GET['ids'])));
}

$stocks = get_stocks();
$compare = array_values(array_filter($stocks, function ($stock) use ($ids) {
    return in_array($stock['id'], $ids, true);
}));
?>
<h2>Compare Stocks</h2>
<p class="muted">Side-by-side comparison of selected stocks.</p>
<?php if (empty($compare)): ?>
    <div class="card">
        <p>No stocks selected for comparison.</p>
        <a href="<?php echo htmlspecialchars(url('marketplace/')); ?>" class="btn btn-secondary">Back to Marketplace</a>
    </div>
<?php else: ?>
    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Property</th>
                    <?php foreach ($compare as $stock): ?>
                        <th><?php echo htmlspecialchars($stock['variety']); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ([
                    ['label' => 'Supplier', 'key' => 'supplierName'],
                    ['label' => 'Source', 'key' => 'source'],
                    ['label' => 'Country', 'key' => 'countryOfOrigin'],
                    ['label' => 'Quantity', 'key' => 'quantity'],
                    ['label' => 'Unit', 'key' => 'unit'],
                    ['label' => 'Price/kg', 'key' => 'unitPrice'],
                    ['label' => 'Description', 'key' => 'description'],
                ] as $row): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['label']); ?></td>
                        <?php foreach ($compare as $stock): ?>
                            <td><?php echo htmlspecialchars($stock[$row['key']]); ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
