<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (is_admin()) {
    redirect_to('admin/dashboard.php');
}

$error = '';
$email = '';

if (is_post()) {
    verify_csrf();

    $email    = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter administrator email and password.';
    } else {
        $pdo = get_db();
        $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? AND role = ? LIMIT 1');
        $stmt->execute([$email, 'admin']);
        $admin = $stmt->fetch();

        if ($admin && password_verify($password, $admin['password_hash'])) {
            login_user($admin);
            set_flash('success', 'Administrator session started.');
            redirect_to('admin/dashboard.php');
        } else {
            $error = 'Invalid administrator credentials.';
        }
    }
}

$pageTitle = 'Admin Login — ' . APP_NAME;
require BASE_PATH . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm border-top border-4 border-warning">
            <div class="card-body p-4 p-md-5">
                <span class="badge text-bg-dark mb-2">Restricted Portal</span>
                <h1 class="h4 fw-bold mb-1">Administrator Login</h1>
                <p class="text-muted small mb-4">Manage products, inventory, and customer orders.</p>

                <?php if ($error !== ''): ?>
                    <div class="alert alert-danger"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label" for="email">Admin Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-2 fw-semibold">Sign In as Admin</button>
                </form>

                <!-- <div class="alert alert-light border small mt-4 mb-0">
                    <strong>Demo Admin:</strong> <code>admin@example.com</code> / <code>password</code>
                </div> -->
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/includes/footer.php'; ?>
