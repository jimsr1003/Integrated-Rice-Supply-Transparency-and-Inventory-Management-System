<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$title = 'Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    try {
        login_user($email, $password);
        header('Location: ' . url('dashboard/'));
        exit;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (is_logged_in()) {
    header('Location: ' . url('dashboard/'));
    exit;
}

$pageClass = 'auth-page';
include __DIR__ . '/../includes/header.php';
?>
<div class="auth-hero auth-page">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="nav__mark"><svg viewBox="0 0 24 24" fill="none"><path d="M12 2C12 2 6 7 6 13a6 6 0 0012 0c0-6-6-11-6-11z" stroke="#065f46" stroke-width="1.6"/></svg></span>
            <div>
                <div class="auth-brand-name">KAMALIG</div>
                <div class="auth-brand-subtitle">Rice supply transparency platform</div>
            </div>
        </div>

        <h1>Welcome back</h1>
        <p class="lead">Sign in to manage inventory, requests, and documents in real time.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="form-group">
                <label for="email">Email address</label>
                <input class="form-control" id="email" name="email" type="email" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input class="form-control" id="password" name="password" type="password" placeholder="Enter your password" required>
            </div>
            <button class="btn-signin" type="submit">Sign In</button>
        </form>

        <div class="auth-footer auth-footer--split">
            <a href="<?php echo htmlspecialchars(url('login/forgot.php')); ?>">Forgot your password?</a>
            <a href="<?php echo htmlspecialchars(url('register/')); ?>" class="auth-footer-link">Register now</a>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
