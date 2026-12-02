<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_customer();

$pdo = get_db();
$userId = (int)$_SESSION['user']['id'];

$stmt = $pdo->prepare(
    'SELECT id, order_number, payment_method, total_amount, status, created_at
     FROM orders
     WHERE user_id = ?
     ORDER BY created_at DESC'
);
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();

$pageTitle = 'My Orders — ' . APP_NAME;
require BASE_PATH . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Order History</h1>
    <a href="<?= e(app_url('public/index.php')) ?>" class="btn btn-warning btn-sm fw-semibold">Shop More</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($orders)): ?>
            <div class="p-5 text-center text-muted">
                No orders found. <a href="<?= e(app_url('public/index.php')) ?>">Browse products</a> to place your first order.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order Number</th>
                            <th>Placed On</th>
                            <th>Payment</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($order['order_number']) ?></td>
                                <td class="small text-muted"><?= e(date('M d, Y h:i A', strtotime($order['created_at']))) ?></td>
                                <td><span class="badge text-bg-light border"><?= e($order['payment_method']) ?></span></td>
                                <td class="fw-semibold"><?= e(format_price($order['total_amount'])) ?></td>
                                <td>
                                    <span class="badge bg-<?= e(order_status_badge($order['status'])) ?>">
                                        <?= e($order['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= e(app_url('customer/order_detail.php?id=' . (int)$order['id'])) ?>" class="btn btn-sm btn-outline-dark">
                                        Track / Details
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require BASE_PATH . '/includes/footer.php'; ?>