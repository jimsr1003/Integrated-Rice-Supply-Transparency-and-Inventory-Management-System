<?php
require_once __DIR__ . '/../includes/bootstrap.php';
require_auth();

$title = 'Marketplace';
$activePage = 'marketplace';
include __DIR__ . '/../includes/header.php';

$stocks = get_stocks();
$varieties = get_varieties();
$sourceFilter = get_filter_value('source', 'all');
$varietyFilter = get_filter_value('variety', '');
$minPrice = (float) get_filter_value('priceMin', 0);
$maxPrice = (float) get_filter_value('priceMax', 1000);
$sortBy = get_filter_value('sort', 'newest');
$comparisonIds = array_filter(array_map('trim', explode(',', get_filter_value('ids', ''))));

$filtered = array_filter($stocks, function ($stock) use ($sourceFilter, $varietyFilter, $minPrice, $maxPrice) {
    if ($stock['status'] !== 'available') {
        return false;
    }
    if ($sourceFilter !== 'all' && $stock['source'] !== $sourceFilter) {
        return false;
    }
    if ($varietyFilter !== '' && $stock['variety'] !== $varietyFilter) {
        return false;
    }
    if ($stock['unitPrice'] < $minPrice || $stock['unitPrice'] > $maxPrice) {
        return false;
    }
    return true;
});

usort($filtered, function ($a, $b) use ($sortBy) {
    switch ($sortBy) {
        case 'price_asc':
            return $a['unitPrice'] <=> $b['unitPrice'];
        case 'price_desc':
            return $b['unitPrice'] <=> $a['unitPrice'];
        case 'quantity_asc':
            return $a['quantity'] <=> $b['quantity'];
        case 'quantity_desc':
            return $b['quantity'] <=> $a['quantity'];
        default:
            return strtotime($b['createdAt']) <=> strtotime($a['createdAt']);
    }
});
?>
<h2>Marketplace</h2>
<p class="muted">Browse available rice stocks.</p>
<form method="get" class="card">
    <div class="grid grid-3">
        <div>
            <label>Source</label>
            <select name="source">
                <option value="all" <?php echo $sourceFilter === 'all' ? 'selected' : ''; ?>>All</option>
                <option value="local" <?php echo $sourceFilter === 'local' ? 'selected' : ''; ?>>Local</option>
                <option value="imported" <?php echo $sourceFilter === 'imported' ? 'selected' : ''; ?>>Imported</option>
            </select>
        </div>
        <div>
            <label>Variety</label>
            <select name="variety">
                <option value="">All varieties</option>
                <?php foreach ($varieties as $variety): ?>
                    <option value="<?php echo htmlspecialchars($variety); ?>" <?php echo $varietyFilter === $variety ? 'selected' : ''; ?>><?php echo htmlspecialchars($variety); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label>Sort</label>
            <select name="sort">
                <option value="newest" <?php echo $sortBy === 'newest' ? 'selected' : ''; ?>>Newest</option>
                <option value="price_asc" <?php echo $sortBy === 'price_asc' ? 'selected' : ''; ?>>Price Low to High</option>
                <option value="price_desc" <?php echo $sortBy === 'price_desc' ? 'selected' : ''; ?>>Price High to Low</option>
                <option value="quantity_asc" <?php echo $sortBy === 'quantity_asc' ? 'selected' : ''; ?>>Quantity Low to High</option>
                <option value="quantity_desc" <?php echo $sortBy === 'quantity_desc' ? 'selected' : ''; ?>>Quantity High to Low</option>
            </select>
        </div>
    </div>
    <div class="grid grid-2" style="margin-top: 16px;">
        <div>
            <label>Price Min</label>
            <input name="priceMin" type="number" step="0.01" value="<?php echo htmlspecialchars($minPrice); ?>">
        </div>
        <div>
            <label>Price Max</label>
            <input name="priceMax" type="number" step="0.01" value="<?php echo htmlspecialchars($maxPrice); ?>">
        </div>
    </div>
    <button class="btn btn-primary" type="submit">Apply Filters</button>
</form>
    <?php if (count($comparisonIds) > 0): ?>
    <div class="card">
            <a href="<?php echo htmlspecialchars(url('marketplace/compare/?ids=' . implode(',', $comparisonIds))); ?>" class="btn btn-secondary">Compare (<?php echo count($comparisonIds); ?>)</a>
    </div>
<?php endif; ?>
<?php if (empty($filtered)): ?>
    <div class="card">
        <p>No stocks found.</p>
    </div>
<?php else: ?>
    <div class="grid grid-2">
        <?php foreach ($filtered as $stock): ?>
            <div class="card">
                <h3><?php echo htmlspecialchars($stock['variety']); ?></h3>
                <p><?php echo htmlspecialchars($stock['description']); ?></p>
                <p><strong>Supplier:</strong> <?php echo htmlspecialchars($stock['supplierName']); ?></p>
                <p><strong>Price:</strong> ₱<?php echo htmlspecialchars($stock['unitPrice']); ?>/kg</p>
                <p><strong>Quantity:</strong> <?php echo htmlspecialchars($stock['quantity']); ?> <?php echo htmlspecialchars($stock['unit']); ?></p>
                <a href="<?php echo htmlspecialchars(url('marketplace/compare/?ids=' . implode(',', array_unique(array_merge($comparisonIds, [$stock['id']]))))); ?>" class="btn btn-secondary">Add to Compare</a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
