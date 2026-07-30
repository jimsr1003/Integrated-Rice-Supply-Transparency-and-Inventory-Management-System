<?php
session_start();
require_once __DIR__ . '/db.php';
// data.php remains for compatibility when the DB is not used yet.
require_once __DIR__ . '/data.php';

$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
$appRoot = realpath(dirname(__DIR__));
$basePath = '';
if ($documentRoot && $appRoot && str_starts_with($appRoot, $documentRoot)) {
    $basePath = '/' . trim(str_replace('\\', '/', substr($appRoot, strlen($documentRoot))), '/');
}
$basePath = $basePath === '/' ? '' : $basePath;
define('BASE_PATH', $basePath);

function url(string $path): string {
    return BASE_PATH . '/' . ltrim($path, '/');
}

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function current_user_id(): ?string {
    return current_user()['id'] ?? null;
}

function is_logged_in(): bool {
    return !empty($_SESSION['user']);
}

function require_auth(): void {
    if (!is_logged_in()) {
        header('Location: ' . url('login/'));
        exit;
    }
}

function login_user(string $email, string $password): array {
    if ($password !== 'demo123') {
        throw new RuntimeException('Invalid credentials');
    }

    $user = get_user_by_email($email);
    if (!$user) {
        throw new RuntimeException('User not found');
    }

    if (!$user['verified']) {
        throw new RuntimeException('Account pending verification');
    }

    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'email' => $user['email'],
        'role' => $user['role'],
        'company' => $user['company'] ?? '',
        'verified' => $user['verified'],
    ];

    return $_SESSION['user'];
}

function logout_user(): void {
    $_SESSION = [];
    session_destroy();
    session_start();
}

function user_role(): string {
    $user = current_user();
    return $user['role'] ?? 'supplier';
}

function nav_items(string $role): array {
    $common = [
        ['label' => 'Dashboard', 'href' => 'dashboard/', 'icon' => '◈'],
        ['label' => 'Documents', 'href' => 'documents/', 'icon' => '▤'],
        ['label' => 'Notifications', 'href' => 'notifications/', 'icon' => '☰'],
    ];

    $supplier = [
        ['label' => 'Marketplace', 'href' => 'marketplace/', 'icon' => '🛒'],
        ['label' => 'Requests', 'href' => 'procurement/requests/', 'icon' => '✉'],
        ['label' => 'Incoming', 'href' => 'procurement/incoming/', 'icon' => '⬇'],
    ];

    $farmer = [
        ['label' => 'Inventory', 'href' => 'inventory/', 'icon' => '📦'],
        ['label' => 'Incoming', 'href' => 'procurement/incoming/', 'icon' => '⬇'],
    ];

    $admin = [
        ['label' => 'Admin Home', 'href' => 'admin/', 'icon' => '◈'],
        ['label' => 'Admin Accounts', 'href' => 'admin/accounts/', 'icon' => '👥'],
        ['label' => 'Admin Documents', 'href' => 'admin/documents/', 'icon' => '📄'],
        ['label' => 'Varieties', 'href' => 'admin/varieties/', 'icon' => '📦'],
        ['label' => 'Reports', 'href' => 'reports/', 'icon' => '📊'],
        ['label' => 'Pending Verification', 'href' => 'pending-verification/', 'icon' => '⚠'],
    ];

    if ($role === 'admin') {
        return array_merge($common, $admin);
    }

    if ($role === 'farmer') {
        return array_merge($common, $farmer);
    }

    return array_merge($common, $supplier);
}
