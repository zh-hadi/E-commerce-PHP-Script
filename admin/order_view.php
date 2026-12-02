<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_admin();

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$orderId || $orderId <= 0) {
    set_flash('warning', 'Invalid order ID.');
    redirect_to('admin/orders.php');
}

$pdo = get_db();
$allowedStatuses = ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

if (is_post()) {
    verify_csrf();
    $newStatus = (string)($_POST['status'] ?? '');

    if (!in_array($newStatus, $allowedStatuses, true)) {
        set_flash('danger', 'Invalid order status selected.');
        redirect_to('admin/order_view.php?id=' . $orderId);
    }

    try {
        $pdo->beginTransaction();

        $lockOrder = $pdo->prepare('SELECT id, status FROM orders WHERE id = ? FOR UPDATE');
        $lockOrder->execute([$orderId]);
        $currentOrder = $lockOrder->fetch();

        if (!$currentOrder) {
            throw new RuntimeException('Order not found.');
        }

        $oldStatus = $currentOrder['status'];

        if ($oldStatus !== 'Cancelled' && $newStatus === 'Cancelled') {
            $itemsStmt = $pdo->prepare('SELECT product_id, quantity FROM order_items WHERE order_id = ?');
            $itemsStmt->execute([$orderId]);
            $restoreStmt = $pdo->prepare('UPDATE products SET stock = stock + ? WHERE id = ?');

            foreach ($itemsStmt->fetchAll() as $item) {
                if (!empty($item['product_id'])) {
                    $restoreStmt->execute([(int)$item['quantity'], (int)$item['product_id']]);
                }
            }
        } elseif ($oldStatus === 'Cancelled' && $newStatus !== 'Cancelled') {
            $itemsStmt = $pdo->prepare('SELECT product_id, product_name, quantity FROM order_items WHERE order_id = ?');
            $itemsStmt->execute([$orderId]);
            $deductStmt = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?');

            foreach ($itemsStmt->fetchAll() as $item) {
                if (!empty($item['product_id'])) {
                    $deductStmt->execute([(int)$item['quantity'], (int)$item['product_id'], (int)$item['quantity']]);
                    if ($deductStmt->rowCount() !== 1) {
                        throw new RuntimeException('Cannot re-open order: insufficient stock for "' . $item['product_name'] . '".');
                    }
                }
            }
        }

        $upd = $pdo->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $upd->execute([$newStatus, $orderId]);

        $pdo->commit();
        set_flash('success', 'Order status updated to "' . $newStatus . '".');
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        set_flash('danger', $e->getMessage());
    }

    redirect_to('admin/order_view.php?id=' . $orderId);
}

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? LIMIT 1');
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    set_flash('warning', 'Order not found.');
    redirect_to('admin/orders.php');
}

$itemsStmt = $pdo->prepare('SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC');
$itemsStmt->execute([$orderId]);
$items = $itemsStmt->fetchAll();

$pageTitle = 'Order ' . $order['order_number'] . ' — Admin';
$headerHeading = 'Order Details: ' . $order['order_number'];
require BASE_PATH . '/includes/admin_header.php';
?>

<div class="mb-3">
    <a href="<?= e(app_url('admin/orders.php')) ?>" class="btn btn-outline-secondary btn-sm">&larr; Back to Orders</a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bold mb-0">Order Line Items</h2>
                <span class="badge bg-<?= e(order_status_badge($order['status'])) ?>"><?= e($order['status']) ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product Name</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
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
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Update Order Status</h2>
            </div>
            <div class="card-body">
                <form method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label" for="status">Status</label>
                        <select class="form-select" id="status" name="status">
                            <?php foreach ($allowedStatuses as $st): ?>
                                <option value="<?= e($st) ?>" <?= $order['status'] === $st ? 'selected' : '' ?>>
                                    <?= e($st) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Setting status to Cancelled automatically restores product inventory.</div>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 fw-semibold">Update Status</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h6 fw-bold mb-0">Customer &amp; Delivery Info</h2>
            </div>
            <div class="card-body small">
                <p class="mb-2"><strong>Name:</strong> <?= e($order['customer_name']) ?></p>
                <p class="mb-2"><strong>Email:</strong> <?= e($order['customer_email']) ?></p>
                <p class="mb-2"><strong>Phone:</strong> <?= e($order['customer_phone']) ?></p>
                <p class="mb-2"><strong>Payment:</strong> <?= e($order['payment_method']) ?></p>
                <p class="mb-2"><strong>Placed:</strong> <?= e(date('M d, Y h:i A', strtotime($order['created_at']))) ?></p>
                <p class="mb-2"><strong>Shipping Address:</strong><br><?= nl2br(e($order['shipping_address'])) ?></p>
                <?php if (!empty($order['notes'])): ?>
                    <p class="mb-0"><strong>Notes:</strong><br><?= nl2br(e($order['notes'])) ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/includes/admin_footer.php'; ?>
