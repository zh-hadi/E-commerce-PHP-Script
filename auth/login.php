<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect_to(is_admin() ? 'admin/dashboard.php' : 'customer/dashboard.php');
}

$error = '';
$email = '';

if (is_post()) {
    verify_csrf();

    $email    = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $pdo = get_db();
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? AND role = ? LIMIT 1');
        $stmt->execute([$email, 'customer']);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            login_user($user);
            set_flash('success', 'Welcome back, ' . $user['name'] . '!');
            redirect_to('customer/dashboard.php');
        } else {
            $error = 'Invalid customer email or password.';
        }
    }
}

$pageTitle = 'Customer Login — ' . APP_NAME;
require BASE_PATH . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h1 class="h4 fw-bold mb-1">Customer Login</h1>
                <p class="text-muted small mb-4">Sign in to checkout and view your orders.</p>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" data-ajax-form novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email Address</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">Sign In</button>
                </form>

                <!-- <div class="alert alert-light border small mt-4 mb-0">
                    <strong>Demo Customer:</strong> <code>customer@example.com</code> / <code>password</code>
                </div> -->

                <hr class="my-4">
                <div class="d-flex justify-content-between small">
                    <a href="<?= e(app_url('auth/register.php')) ?>">Create an account</a>
                    <a href="<?= e(app_url('auth/admin_login.php')) ?>" class="text-muted">Admin Login &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/includes/footer.php'; ?>
