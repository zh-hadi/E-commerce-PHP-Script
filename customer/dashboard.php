<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_customer();

$pdo = get_db();
$userId = (int)$_SESSION['user']['id'];

$statsStmt = $pdo->prepare(
    'SELECT
        COUNT(*) AS total_orders,
        SUM(CASE WHEN status IN ("Pending", "Confirmed", "Processing", "Shipped") THEN 1 ELSE 0 END) AS active_orders,
        COALESCE(SUM(CASE WHEN status != "Cancelled" THEN total_amount ELSE 0 END), 0) AS total_spent
     FROM orders
     WHERE user_id = ?'
);
$statsStmt->execute([$userId]);
$stats = $statsStmt->fetch();

$recentStmt = $pdo->prepare(
    'SELECT id, order_number, total_amount, status, created_at
     FROM orders
     WHERE user_id = ?
     ORDER BY created_at DESC
     LIMIT 5'
);
$recentStmt->execute([$userId]);
$recentOrders = $recentStmt->fetchAll();

$pageTitle = 'Customer Dashboard — ' . APP_NAME;
require BASE_PATH . '/includes/header.php';
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Welcome, <?= e($_SESSION['user']['name']) ?></h1>
        <p class="text-muted small mb-0">Manage your orders, cart, and account details.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= e(app_url('customer/profile.php')) ?>" class="btn btn-outline-dark btn-sm">Edit Profile</a>
        <a href="<?= e(app_url('public/index.php')) ?>" class="btn btn-warning btn-sm fw-semibold">Continue Shopping</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Orders</div>
                <div class="fs-3 fw-bold"><?= (int)($stats['total_orders'] ?? 0) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Active Orders</div>
                <div class="fs-3 fw-bold text-primary"><?= (int)($stats['active_orders'] ?? 0) ?></div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Spent</div>
                <div class="fs-3 fw-bold text-success"><?= e(format_price($stats['total_spent'] ?? 0)) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">Recent Orders</h2>
        <a href="<?= e(app_url('customer/orders.php')) ?>" class="small text-decoration-none">View All &rarr;</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentOrders)): ?>
            <div class="p-4 text-center text-muted">
                You haven't placed any orders yet. <a href="<?= e(app_url('public/index.php')) ?>">Start shopping</a>.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end">Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($order['order_number']) ?></td>
                                <td class="small text-muted"><?= e(date('M d, Y h:i A', strtotime($order['created_at']))) ?></td>
                                <td class="fw-semibold"><?= e(format_price($order['total_amount'])) ?></td>
                                <td>
                                    <span class="badge bg-<?= e(order_status_badge($order['status'])) ?>">
                                        <?= e($order['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= e(app_url('customer/order_detail.php?id=' . (int)$order['id'])) ?>" class="btn btn-sm btn-outline-dark">
                                        View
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
