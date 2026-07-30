<?php
require_once __DIR__ . '/../../includes/bootstrap.php';
require_auth();

$title = 'Add Stock';
$activePage = 'inventory';
include __DIR__ . '/../../includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $variety = trim($_POST['variety'] ?? '');
    $quantity = trim($_POST['quantity'] ?? '');
    $unit = trim($_POST['unit'] ?? 'kg');
    $unitPrice = trim($_POST['unitPrice'] ?? '');
    $source = trim($_POST['source'] ?? 'local');
    $countryOfOrigin = trim($_POST['countryOfOrigin'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($variety === '' || $quantity === '' || $unitPrice === '') {
        $error = 'Variety, quantity, and price are required.';
    } else {
        create_stock([
            'userId' => current_user_id() ?? '',
            'variety' => $variety,
            'quantity' => (float) $quantity,
            'unit' => $unit,
            'unitPrice' => (float) $unitPrice,
            'source' => $source,
            'countryOfOrigin' => $countryOfOrigin,
            'description' => $description,
            'status' => 'available',
        ]);
        header('Location: ' . url('inventory/'));
        exit;
    }
}
?>
<h2>Add Stock</h2>
<p class="muted">Create a new rice inventory listing.</p>
<?php if ($error !== ''): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>
<form method="post">
    <div class="form-group">
        <label for="variety">Rice Variety</label>
        <input id="variety" name="variety" type="text" value="<?php echo htmlspecialchars($_POST['variety'] ?? ''); ?>" required>
    </div>
    <div class="form-group">
        <label for="quantity">Quantity</label>
        <input id="quantity" name="quantity" type="number" step="0.01" value="<?php echo htmlspecialchars($_POST['quantity'] ?? ''); ?>" required>
    </div>
    <div class="form-group">
        <label for="unit">Unit</label>
        <select id="unit" name="unit">
            <option value="kg">Kilogram (kg)</option>
            <option value="sack">Sack</option>
            <option value="ton">Metric Ton</option>
        </select>
    </div>
    <div class="form-group">
        <label for="unitPrice">Unit Price (₱)</label>
        <input id="unitPrice" name="unitPrice" type="number" step="0.01" value="<?php echo htmlspecialchars($_POST['unitPrice'] ?? ''); ?>" required>
    </div>
    <div class="form-group">
        <label for="source">Source</label>
        <select id="source" name="source">
            <option value="local">Local</option>
            <option value="imported">Imported</option>
        </select>
    </div>
    <div class="form-group">
        <label for="countryOfOrigin">Country of Origin</label>
        <input id="countryOfOrigin" name="countryOfOrigin" type="text" value="<?php echo htmlspecialchars($_POST['countryOfOrigin'] ?? ''); ?>">
    </div>
    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
    </div>
    <button class="btn btn-primary" type="submit">Save Stock</button>
</form>
<?php include __DIR__ . '/../../includes/footer.php'; ?>
