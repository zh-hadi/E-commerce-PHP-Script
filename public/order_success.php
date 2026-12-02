<?php

declare(strict_types=1);
require_once dirname(__DIR__) . '/includes/bootstrap.php';
$order = $_SESSION['guest_last_order'] ?? null;
if (!$order) {
    redirect_to('public/index.php');
}
unset($_SESSION['guest_last_order']);
$pageTitle = 'Order Placed — ' . APP_NAME;
require BASE_PATH . '/includes/header.php'; ?><div class="card border-0 shadow-sm mx-auto" style="max-width:650px">
    <div class="card-body text-center p-5"><i class="bi bi-check-circle-fill text-success display-3"></i>
        <h1 class="h3 fw-bold mt-3">Your order has been placed!</h1>
        <p class="text-muted">Thank you for shopping with us. Your order number is:</p>
        <div class="fs-4 fw-bold mb-3"><?= e($order['number']) ?></div>
        <p class="small text-muted">Please keep this order number for future reference. Our team will contact you using the phone number you provided.</p><a class="btn btn-dark" href="<?= e(app_url('public/index.php')) ?>">Continue Shopping</a>
    </div>
</div><?php require BASE_PATH . '/includes/footer.php'; ?>