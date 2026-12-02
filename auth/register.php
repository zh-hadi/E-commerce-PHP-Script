<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (is_logged_in()) {
    redirect_to(is_admin() ? 'admin/dashboard.php' : 'customer/dashboard.php');
}

$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];

if (is_post()) {
    verify_csrf();

    $old['name']    = trim((string)($_POST['name'] ?? ''));
    $old['email']   = strtolower(trim((string)($_POST['email'] ?? '')));
    $old['phone']   = trim((string)($_POST['phone'] ?? ''));
    $old['address'] = trim((string)($_POST['address'] ?? ''));
    $password       = (string)($_POST['password'] ?? '');
    $confirm        = (string)($_POST['password_confirm'] ?? '');

    if ($old['name'] === '' || mb_strlen($old['name']) < 2) {
        $errors[] = 'Full name must be at least 2 characters.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters long.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Password confirmation does not match.';
    }

    if (empty($errors)) {
        $pdo = get_db();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$old['email']]);

        if ($stmt->fetch()) {
            $errors[] = 'An account with this email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash, phone, address, role) VALUES (?, ?, ?, ?, ?, ?)'
            );
            $insert->execute([
                $old['name'],
                $old['email'],
                $hash,
                $old['phone'] !== '' ? $old['phone'] : null,
                $old['address'] !== '' ? $old['address'] : null,
                'customer',
            ]);

            $userId = (int)$pdo->lastInsertId();
            login_user([
                'id'    => $userId,
                'name'  => $old['name'],
                'email' => $old['email'],
                'role'  => 'customer',
            ]);

            set_flash('success', 'Welcome to ' . APP_NAME . '! Your account has been created.');
            redirect_to('customer/dashboard.php');
        }
    }
}

$pageTitle = 'Create Customer Account — ' . APP_NAME;
require BASE_PATH . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h1 class="h4 fw-bold mb-1">Create Account</h1>
                <p class="text-muted small mb-4">Register as a customer to shop, track orders, and manage your profile.</p>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" data-ajax-form novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label" for="name">Full Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= e($old['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="email">Email Address *</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?= e($old['email']) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="password">Password *</label>
                            <input type="password" class="form-control" id="password" name="password" minlength="8" required>
                            <div class="form-text">Minimum 8 characters.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="password_confirm">Confirm Password *</label>
                            <input type="password" class="form-control" id="password_confirm" name="password_confirm" minlength="8" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?= e($old['phone']) ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="address">Default Shipping Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2"><?= e($old['address']) ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">Register</button>
                </form>

                <hr class="my-4">
                <p class="text-center small mb-0">
                    Already have an account? <a href="<?= e(app_url('auth/login.php')) ?>">Sign in</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/includes/footer.php'; ?>
