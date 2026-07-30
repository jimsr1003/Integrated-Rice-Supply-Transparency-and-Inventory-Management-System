<?php
// Run this script from CLI: php scripts/import_sql.php
// It imports database_dump.sql into the configured MySQL database.

require_once __DIR__ . '/../includes/db.php';

$sqlFile = __DIR__ . '/../database_dump.sql';
if (!file_exists($sqlFile)) {
    fwrite(STDERR, "SQL file not found: $sqlFile\n");
    exit(1);
}

try {
    $pdo = db();
    $sql = file_get_contents($sqlFile);
    $stmts = array_filter(array_map('trim', explode(";\n", $sql)));
    foreach ($stmts as $stmt) {
        if ($stmt === '') continue;
        $pdo->exec($stmt);
    }
    echo "Import completed.\n";
} catch (Throwable $e) {
    fwrite(STDERR, "Import failed: " . $e->getMessage() . "\n");
    exit(1);
}
