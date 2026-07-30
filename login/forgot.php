<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$title = 'Forgot Password';
$pageClass = 'auth-page';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
    } else {
        $message = 'If this email is registered, a reset link will be sent shortly.';
    }
}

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

        <h1>Forgot your password?</h1>
        <p class="lead">Enter your email and we’ll send instructions to reset your password.</p>

        <?php if ($message !== ''): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <form method="post" novalidate>
            <div class="form-group">
                <label for="email">Email address</label>
                <input class="form-control" id="email" name="email" type="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>

            <button class="btn-signin" type="submit">Send reset instructions</button>
        </form>

        <div class="auth-footer auth-footer--split">
            <a href="<?php echo htmlspecialchars(url('login/')); ?>">Back to sign in</a>
            <a href="<?php echo htmlspecialchars(url('register/')); ?>" class="auth-footer-link">Create account</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php';
