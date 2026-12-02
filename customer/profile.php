<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_customer();

$pdo = get_db();
$userId = (int)$_SESSION['user']['id'];

$stmt = $pdo->prepare('SELECT id, name, email, phone, address, password_hash, created_at FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    redirect_to('auth/logout.php');
}

$profileErrors = [];
$passwordErrors = [];

if (is_post()) {
    verify_csrf();
    $formType = (string)($_POST['form_type'] ?? '');

    if ($formType === 'profile') {
        $name    = trim((string)($_POST['name'] ?? ''));
        $phone   = trim((string)($_POST['phone'] ?? ''));
        $address = trim((string)($_POST['address'] ?? ''));

        if ($name === '' || mb_strlen($name) < 2) {
            $profileErrors[] = 'Name must be at least 2 characters.';
        }

        if (empty($profileErrors)) {
            $upd = $pdo->prepare('UPDATE users SET name = ?, phone = ?, address = ? WHERE id = ?');
            $upd->execute([
                $name,
                $phone !== '' ? $phone : null,
                $address !== '' ? $address : null,
                $userId,
            ]);

            $_SESSION['user']['name'] = $name;
            set_flash('success', 'Profile updated successfully.');
            redirect_to('customer/profile.php');
        }

        $user['name']    = $name;
        $user['phone']   = $phone;
        $user['address'] = $address;
    }

    if ($formType === 'password') {
        $currentPassword = (string)($_POST['current_password'] ?? '');
        $newPassword     = (string)($_POST['new_password'] ?? '');
        $confirmPassword = (string)($_POST['confirm_password'] ?? '');

        if (!password_verify($currentPassword, $user['password_hash'])) {
            $passwordErrors[] = 'Current password is incorrect.';
        }
        if (strlen($newPassword) < 8) {
            $passwordErrors[] = 'New password must be at least 8 characters long.';
        }
        if ($newPassword !== $confirmPassword) {
            $passwordErrors[] = 'New password confirmation does not match.';
        }

        if (empty($passwordErrors)) {
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $updPass = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $updPass->execute([$newHash, $userId]);

            session_regenerate_id(true);
            set_flash('success', 'Password changed successfully.');
            redirect_to('customer/profile.php');
        }
    }
}

$pageTitle = 'My Profile — ' . APP_NAME;
require BASE_PATH . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">My Profile</h1>
    <a href="<?= e(app_url('customer/dashboard.php')) ?>" class="btn btn-outline-secondary btn-sm">&larr; Dashboard</a>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3">Personal &amp; Shipping Information</h2>

                <?php if (!empty($profileErrors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($profileErrors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" data-ajax-form novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="form_type" value="profile">

                    <div class="mb-3">
                        <label class="form-label" for="name">Full Name *</label>
                        <input type="text" class="form-control" id="name" name="name" value="<?= e($user['name']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" value="<?= e($user['email']) ?>" disabled>
                        <div class="form-text">Member since <?= e(date('M d, Y', strtotime($user['created_at']))) ?>.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="phone">Phone Number</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?= e($user['phone'] ?? '') ?>">
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="address">Default Shipping Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3"><?= e($user['address'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-dark fw-semibold">Save Changes</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3">Change Password</h2>

                <?php if (!empty($passwordErrors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            <?php foreach ($passwordErrors as $err): ?>
                                <li><?= e($err) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" data-ajax-form novalidate>
                    <?= csrf_field() ?>
                    <input type="hidden" name="form_type" value="password">

                    <div class="mb-3">
                        <label class="form-label" for="current_password">Current Password *</label>
                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="new_password">New Password *</label>
                        <input type="password" class="form-control" id="new_password" name="new_password" minlength="8" required>
                        <div class="form-text">Minimum 8 characters.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="confirm_password">Confirm New Password *</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="8" required>
                    </div>

                    <button type="submit" class="btn btn-warning fw-semibold">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/includes/footer.php'; ?>