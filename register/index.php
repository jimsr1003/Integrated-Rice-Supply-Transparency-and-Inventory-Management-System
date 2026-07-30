<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$title = 'Create an account';
$pageClass = 'auth-page';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
        $confirmPassword = trim($_POST['confirmPassword'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $company = trim($_POST['company'] ?? '');
        $role = trim($_POST['role'] ?? 'supplier');

        if ($password !== $confirmPassword) {
                $error = 'Passwords do not match';
        } elseif (strlen($password) < 6) {
                $error = 'Password must be at least 6 characters';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error = 'Invalid email format';
        } elseif ($name === '' || $company === '') {
                $error = 'Name and Company are required';
        } else {
                $pendingUser = [
                        'id' => 'pending_' . preg_replace('/[^a-z0-9]+/i', '', strtolower($email)),
                        'email' => $email,
                        'name' => $name,
                        'role' => $role,
                        'company' => $company,
                        'phone' => '',
                        'location' => '',
                        'verified' => false,
                ];
                add_pending_user($pendingUser);
                $_SESSION['pending_email'] = $email;
                header('Location: ' . url('pending-verification/'));
                exit;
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
        <h1>Create your account</h1>
        <p class="lead">Join the Rice Supply Network — accounts are verified by admin before going live.</p>

            <?php if ($error !== ''): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="form-group">
                    <label for="role">I am a</label>
                    <select id="role" name="role" class="form-control">
                        <option value="supplier" <?php echo (($_POST['role'] ?? '') === 'supplier') ? 'selected' : ''; ?>>Supplier / Trader</option>
                        <option value="farmer" <?php echo (($_POST['role'] ?? '') === 'farmer') ? 'selected' : ''; ?>>Farmer / Producer</option>
                        <option value="importer" <?php echo (($_POST['role'] ?? '') === 'importer') ? 'selected' : ''; ?>>Importer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="name">Full name</label>
                    <input id="name" name="name" class="form-control" type="text" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="company">Company / Group</label>
                    <input id="company" name="company" class="form-control" type="text" value="<?php echo htmlspecialchars($_POST['company'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email address</label>
                    <input id="email" name="email" class="form-control" type="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input id="password" name="password" class="form-control" type="password" required>
                </div>

                <div class="form-group">
                    <label for="confirmPassword">Confirm password</label>
                    <input id="confirmPassword" name="confirmPassword" class="form-control" type="password" required>
                </div>

                <button class="btn-signin" type="submit">Create account</button>
            </form>

            <div class="auth-footer auth-footer--split">
                <a href="<?php echo htmlspecialchars(url('login/')); ?>">Already have an account?</a>
                <a href="<?php echo htmlspecialchars(url('login/')); ?>" class="auth-footer-link">Sign in</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

