<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_customer();

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$orderId || $orderId <= 0) {
    set_flash('warning', 'Invalid order selected.');
    redirect_to('customer/orders.php');
}

$pdo = get_db();
$userId = (int)$_SESSION['user']['id'];

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$orderId, $userId]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('danger', 'Order not found.');
    redirect_to('customer/orders.php');
}

$itemsStmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC');
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll();

$steps = ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered'];
$currentStepIndex = array_search($order['status'], $steps, true);

$pageTitle = 'Order ' . $order['order_number'] . ' — ' . APP_NAME;
require BASE_PATH . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Order <?= e($order['order_number']) ?></h1>
        <div class="small text-muted">Placed on <?= e(date('F d, Y 	 h:i A', strtotime($order['created_at']))) ?></div>
    </div>
    <a href="<?= e(app_url('customer/orders.php')) ?>" class="btn btn-outline-secondary btn-sm">&larr; All Orders</a>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-semibold">Current Status:</span>
            <span class="badge fs-6 bg-<?= e(order_status_badge($order['status'])) ?>"><?= e($order['status']) ?></span>
        </div>

        <?php if ($order['status'] === 'Cancelled'): ?>
            <div class="alert alert-danger mb-0">This order has been cancelled.</div>
        <?php else: ?>
            <div class="row text-center g-2">
                <?php foreach ($steps as $idx => $step):
                    $completed = ($currentStepIndex !== false && $idx <= $currentStepIndex);
                ?>
                    <div class="col">
                        <div class="p-2 rounded small fw-semibold <?= $completed ? 'bg-success text-white' : 'bg-light text-muted border' ?>">
                            <?= e($step) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Purchased Items</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product (Snapshot)</th>
                                <th>Unit Price</th>
                                <th>Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td class="fw-semibold"><?= e($item['product_name']) ?></td>
                                    <td><?= e(format_price($item['unit_price'])) ?></td>
                                    <td><?= (int)$item['quantity'] ?></td>
                                    <td class="text-end fw-semibold"><?= e(format_price($item['subtotal'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total Amount:</th>
                                <th class="text-end fs-5"><?= e(format_price($order['total_amount'])) ?></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Delivery &amp; Payment</h2>
            </div>
            <div class="card-body small">
                <p class="mb-2"><strong>Recipient:</strong> <?= e($order['customer_name']) ?></p>
                <p class="mb-2"><strong>Phone:</strong> <?= e($order['customer_phone']) ?></p>
                <p class="mb-2"><strong>Email:</strong> <?= e($order['customer_email']) ?></p>
                <p class="mb-2"><strong>Address:</strong><br><?= nl2br(e($order['shipping_address'])) ?></p>
                <p class="mb-2"><strong>Payment Method:</strong> Cash on Delivery (<?= e($order['payment_method']) ?>)</p>
                <?php if (!empty($order['notes'])): ?>
                    <p class="mb-0"><strong>Notes:</strong><br><?= nl2br(e($order['notes'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/includes/footer.php'; ?>