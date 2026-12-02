<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$pdo = get_db();

$totalProducts  = (int)$pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$lowStockCount  = (int)$pdo->query('SELECT COUNT(*) FROM products WHERE stock <= 5')->fetchColumn();
$totalCustomers = (int)$pdo->query('SELECT COUNT(*) FROM users WHERE role = "customer"')->fetchColumn();

$orderStats = $pdo->query(
    'SELECT
        COUNT(*) AS total_orders,
        SUM(CASE WHEN status = "Pending" THEN 1 ELSE 0 END) AS pending_orders,
        COALESCE(SUM(CASE WHEN status != "Cancelled" THEN total_amount ELSE 0 END), 0) AS revenue
     FROM orders'
)->fetch();

$recentOrders = $pdo->query(
    'SELECT id, order_number, customer_name, total_amount, status, created_at
     FROM orders
     ORDER BY created_at DESC
     LIMIT 8'
)->fetchAll();

$pageTitle = 'Admin Dashboard — ' . APP_NAME;
$headerHeading = 'Dashboard Overview';
require BASE_PATH . '/includes/admin_header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Gross Revenue (Excl. Cancelled)</div>
                <div class="fs-4 fw-bold text-success mt-1"><?= e(format_price($orderStats['revenue'] ?? 0)) ?></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Total Orders</div>
                <div class="fs-4 fw-bold mt-1"><?= (int)($orderStats['total_orders'] ?? 0) ?></div>
                <div class="small text-warning fw-semibold"><?= (int)($orderStats['pending_orders'] ?? 0) ?> Pending</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Catalog Products</div>
                <div class="fs-4 fw-bold mt-1"><?= $totalProducts ?></div>
                <div class="small text-danger"><?= $lowStockCount ?> Low Stock (&le;5)</div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small">Registered Customers</div>
                <div class="fs-4 fw-bold mt-1"><?= $totalCustomers ?></div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h2 class="h6 fw-bold mb-0">Recent Orders</h2>
        <a href="<?= e(app_url('admin/orders.php')) ?>" class="btn btn-sm btn-outline-dark">Manage All Orders</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentOrders)): ?>
            <div class="p-4 text-center text-muted">No orders placed yet.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentOrders as $ord): ?>
                            <tr>
                                <td class="fw-semibold"><?= e($ord['order_number']) ?></td>
                                <td><?= e($ord['customer_name']) ?></td>
                                <td class="small text-muted"><?= e(date('M d, Y h:i A', strtotime($ord['created_at']))) ?></td>
                                <td class="fw-semibold"><?= e(format_price($ord['total_amount'])) ?></td>
                                <td>
                                    <span class="badge bg-<?= e(order_status_badge($ord['status'])) ?>">
                                        <?= e($ord['status']) ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= e(app_url('admin/order_view.php?id=' . (int)$ord['id'])) ?>" class="btn btn-sm btn-dark">
                                        Manage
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
