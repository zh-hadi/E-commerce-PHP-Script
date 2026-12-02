<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$pdo = get_db();
$allowedStatuses = ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
$statusFilter = (string)($_GET['status'] ?? '');

if (in_array($statusFilter, $allowedStatuses, true)) {
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE status = ? ORDER BY created_at DESC');
    $stmt->execute([$statusFilter]);
    $orders = $stmt->fetchAll();
} else {
    $statusFilter = '';
    $orders = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC')->fetchAll();
}

$pageTitle = 'Manage Orders — ' . APP_NAME;
$headerHeading = 'Order Management';
require BASE_PATH . '/includes/admin_header.php';
?>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="<?= e(app_url('admin/orders.php')) ?>" class="btn btn-sm <?= $statusFilter === '' ? 'btn-dark' : 'btn-outline-dark' ?>">All</a>
    <?php foreach ($allowedStatuses as $st): ?>
        <a href="<?= e(app_url('admin/orders.php?status=' . urlencode($st))) ?>" class="btn btn-sm <?= $statusFilter === $st ? 'btn-dark' : 'btn-outline-dark' ?>">
            <?= e($st) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($orders)): ?>
            <div class="p-5 text-center text-muted">No orders found for this filter.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $ord): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($ord['order_number']) ?></td>
                                <td>
                                    <div><?= e($ord['customer_name']) ?></div>
                                    <div class="small text-muted"><?= e($ord['customer_email']) ?></div>
                                </td>
                                <td class="small"><?= e($ord['customer_phone']) ?></td>
                                <td class="fw-semibold"><?= e(format_price($ord['total_amount'])) ?></td>
                                <td>
                                    <span class="badge bg-<?= e(order_status_badge($ord['status'])) ?>">
                                        <?= e($ord['status']) ?>
                                    </span>
                                </td>
                                <td class="small text-muted"><?= e(date('M d, Y h:i A', strtotime($ord['created_at']))) ?></td>
                                <td class="text-end">
                                    <a href="<?= e(app_url('admin/order_view.php?id=' . (int)$ord['id'])) ?>" class="btn btn-sm btn-dark">
                                        View / Update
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

<?php require BASE_PATH . '/includes/admin_footer.php'; ?>
