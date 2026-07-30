<?php
require_once __DIR__ . '/bootstrap.php';

$user = current_user();
$role = user_role();
$nav = nav_items($role);
$activePage = $activePage ?? 'dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title ?? 'KAMALIG — Rice Supply'); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_description ?? 'KAMALIG: integrated rice supply transparency and inventory management for local and imported stock.'); ?>">
    <link rel="stylesheet" href="<?php echo htmlspecialchars(url('assets/styles.css')); ?>">
    <?php if (($pageClass ?? '') === 'landing-page'): ?>
        <meta property="og:title" content="<?php echo htmlspecialchars($title ?? 'KAMALIG'); ?>">
        <meta property="og:description" content="KAMALIG gives suppliers, farmers, and importers one shared view of rice stock, pricing, and origin.">
        <meta property="og:type" content="website">
        <meta property="og:url" content="<?php echo htmlspecialchars(url('landing/')); ?>">
        <meta property="og:image" content="<?php echo htmlspecialchars(url('assets/og-image.svg')); ?>">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:image" content="<?php echo htmlspecialchars(url('assets/og-image.svg')); ?>">
    <?php endif; ?>
    <?php if (($pageClass ?? '') === 'landing-page'): ?>
        <link rel="stylesheet" href="<?php echo htmlspecialchars(url('assets/landing.css')); ?>">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400;9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
    <?php endif; ?>
</head>
<body class="<?php echo htmlspecialchars($pageClass ?? ''); ?>">
    <?php if (($pageClass ?? '') === 'landing-page'): ?>
        <!-- Landing page: no app shell or sidebar -->
    <?php else: ?>
        <div class="app-shell">
            <?php if (is_logged_in()): ?>
                <aside class="sidebar">
                    <div class="brand">
                        <h2>KAMALIG</h2>
                    </div>
                    <nav>
                        <?php foreach ($nav as $item): ?>
                            <a href="<?php echo htmlspecialchars(url($item['href'])); ?>" class="nav-link <?php echo $activePage === strtolower(str_replace(['/', ' ', '.php'], ['', '-', ''], $item['href'])) ? 'active' : ''; ?>">
                                <span class="nav-icon"><?php echo htmlspecialchars($item['icon']); ?></span>
                                <?php echo htmlspecialchars($item['label']); ?>
                            </a>
                        <?php endforeach; ?>
                    </nav>
                    <div class="sidebar-footer">
                        <p><?php echo htmlspecialchars($user['name'] ?? 'User'); ?></p>
                        <p class="muted">Role: <?php echo htmlspecialchars($role); ?></p>
                        <a href="<?php echo htmlspecialchars(url('logout/')); ?>" class="btn btn-secondary">Logout</a>
                    </div>
                </aside>
            <?php endif; ?>

            <main class="content">
                <?php if (is_logged_in()): ?>
                    <header class="topbar">
                        <h1><?php echo htmlspecialchars($title ?? 'Dashboard'); ?></h1>
                        <div class="topbar-actions">
                            <a href="<?php echo htmlspecialchars(url('settings/')); ?>" class="btn btn-secondary">Settings</a>
                        </div>
                    </header>
                <?php endif; ?>
                <section class="page-card">
    <?php endif; ?>
