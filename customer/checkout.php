<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';
// Checkout is available to guests and signed-in customers. Admin accounts cannot place orders.
if (is_admin()) {
    set_flash('warning', 'Please use a customer account or guest checkout.');
    redirect_to('public/index.php');
}

$cart = $_SESSION['cart'] ?? [];
if (empty($cart) || !is_array($cart)) {
    set_flash('warning', 'Your cart is empty. Add items before checking out.');
    redirect_to('public/index.php');
}

$pdo = get_db();
$userId = isset($_SESSION['user']['id']) ? (int)$_SESSION['user']['id'] : null;
$customer = ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];
if ($userId) {
    $userStmt = $pdo->prepare('SELECT id, name, email, phone, address FROM users WHERE id = ? LIMIT 1');
    $userStmt->execute([$userId]);
    $customer = $userStmt->fetch() ?: $customer;
}

$ids = array_map('intval', array_keys($cart));
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$prodStmt = $pdo->prepare("SELECT id, name, price, stock FROM products WHERE is_active = 1 AND id IN ($placeholders)");
$prodStmt->execute($ids);
$rows = $prodStmt->fetchAll();

$productsMap = [];
foreach ($rows as $r) {
    $productsMap[(int)$r['id']] = $r;
}

$summaryItems = [];
$estimatedTotal = 0.0;
foreach ($cart as $pid => $qty) {
    $pid = (int)$pid;
    if (!isset($productsMap[$pid])) {
        continue;
    }
    $p = $productsMap[$pid];
    $q = (int)$qty;
    $sub = (float)$p['price'] * $q;
    $estimatedTotal += $sub;
    $summaryItems[] = [
        'id'       => $pid,
        'name'     => $p['name'],
        'price'    => (float)$p['price'],
        'stock'    => (int)$p['stock'],
        'quantity' => $q,
        'subtotal' => $sub,
    ];
}

if (empty($summaryItems)) {
    $_SESSION['cart'] = [];
    set_flash('warning', 'Selected items are no longer available.');
    redirect_to('public/index.php');
}

$errors = [];
$form = [
    'customer_name'    => $customer['name'] ?? '',
    'customer_email'   => $customer['email'] ?? '',
    'customer_phone'   => $customer['phone'] ?? '',
    'shipping_address' => $customer['address'] ?? '',
    'notes'            => '',
];

if (is_post()) {
    verify_csrf();

    $form['customer_name']    = trim((string)($_POST['customer_name'] ?? ''));
    $form['customer_phone']   = trim((string)($_POST['customer_phone'] ?? ''));
    $form['customer_email']  = trim((string)($_POST['customer_email'] ?? ''));
    $form['shipping_address'] = trim((string)($_POST['shipping_address'] ?? ''));
    $form['notes']            = trim((string)($_POST['notes'] ?? ''));

    if ($form['customer_name'] === '') {
        $errors[] = 'Recipient name is required.';
    }
    if ($form['customer_email'] !== '' && !filter_var($form['customer_email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($form['customer_name']) > 120 || strlen($form['customer_phone']) > 30 || strlen($form['customer_email']) > 191) {
        $errors[] = 'One or more fields exceed the allowed length.';
    }
    if ($form['customer_phone'] === '') {
        $errors[] = 'Contact phone number is required.';
    }
    if ($form['shipping_address'] === '') {
        $errors[] = 'Shipping address is required.';
    }

    if (empty($errors)) {
        try {
            $pdo->beginTransaction();

            $lockStmt = $pdo->prepare(
                "SELECT id, name, price, stock, is_active FROM products WHERE id IN ($placeholders) FOR UPDATE"
            );
            $lockStmt->execute($ids);
            $lockedRows = $lockStmt->fetchAll();

            $lockedMap = [];
            foreach ($lockedRows as $lr) {
                $lockedMap[(int)$lr['id']] = $lr;
            }

            $orderLines = [];
            $grandTotal = 0.0;

            foreach ($cart as $pid => $qty) {
                $pid = (int)$pid;
                $qty = (int)$qty;

                if (!isset($lockedMap[$pid]) || (int)$lockedMap[$pid]['is_active'] !== 1) {
                    throw new RuntimeException('One of the products in your cart is no longer available.');
                }

                $prod = $lockedMap[$pid];
                if ($qty <= 0 || (int)$prod['stock'] < $qty) {
                    throw new RuntimeException(
                        'Insufficient stock for "' . $prod['name'] . '" (Available: ' . (int)$prod['stock'] . ').'
                    );
                }

                $unitPrice = (float)$prod['price'];
                $subtotal  = round($unitPrice * $qty, 2);
                $grandTotal = round($grandTotal + $subtotal, 2);

                $orderLines[] = [
                    'product_id'   => $pid,
                    'product_name' => $prod['name'],
                    'unit_price'   => $unitPrice,
                    'quantity'     => $qty,
                    'subtotal'     => $subtotal,
                ];
            }

            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

            $orderInsert = $pdo->prepare(
                'INSERT INTO orders (
                    order_number, user_id, customer_name, customer_email, customer_phone,
                    shipping_address, notes, payment_method, total_amount, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $orderInsert->execute([
                $orderNumber,
                $userId,
                $form['customer_name'],
                $form['customer_email'] !== '' ? $form['customer_email'] : null,
                $form['customer_phone'],
                $form['shipping_address'],
                $form['notes'] !== '' ? $form['notes'] : null,
                'COD',
                $grandTotal,
                'Pending',
            ]);

            $orderId = (int)$pdo->lastInsertId();

            $itemInsert = $pdo->prepare(
                'INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity, subtotal)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stockUpdate = $pdo->prepare(
                'UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?'
            );

            foreach ($orderLines as $line) {
                $itemInsert->execute([
                    $orderId,
                    $line['product_id'],
                    $line['product_name'],
                    $line['unit_price'],
                    $line['quantity'],
                    $line['subtotal'],
                ]);

                $stockUpdate->execute([
                    $line['quantity'],
                    $line['product_id'],
                    $line['quantity'],
                ]);

                if ($stockUpdate->rowCount() !== 1) {
                    throw new RuntimeException('Stock update failed for "' . $line['product_name'] . '".');
                }
            }

            $pdo->commit();
            $_SESSION['cart'] = [];

            set_flash('success', 'Order ' . $orderNumber . ' placed successfully via Cash on Delivery!');
            if ($userId) {
                redirect_to('customer/order_detail.php?id=' . $orderId);
            }
            $_SESSION['guest_last_order'] = ['number' => $orderNumber, 'id' => $orderId];
            redirect_to('public/order_success.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $errors[] = $e->getMessage();
        }
    }
}

$pageTitle = 'Checkout — ' . APP_NAME;
require BASE_PATH . '/includes/header.php';
?>

<h1 class="h3 fw-bold mb-2">Checkout (Cash on Delivery)</h1>
<p class="text-muted mb-4">You can place your order without creating an account. <?= $userId ? 'Your account details are prefilled.' : 'Enter your delivery information below.' ?></p>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">
            <?php foreach ($errors as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3">Delivery Details</h2>
                <form method="post" data-ajax-form novalidate>
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label class="form-label" for="customer_name">Recipient Full Name *</label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?= e($form['customer_name']) ?>" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label" for="customer_email">Email Address (Optional)</label>
                            <input type="email" class="form-control" id="customer_email" name="customer_email" value="<?= e($form['customer_email']) ?>" maxlength="191">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="customer_phone">Phone Number *</label>
                            <input type="text" class="form-control" id="customer_phone" name="customer_phone" value="<?= e($form['customer_phone']) ?>" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="shipping_address">Complete Shipping Address *</label>
                        <textarea class="form-control" id="shipping_address" name="shipping_address" rows="3" required><?= e($form['shipping_address']) ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="notes">Delivery Notes (Optional)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="2" placeholder="Landmark, preferred delivery hours, etc."><?= e($form['notes']) ?></textarea>
                    </div>

                    <div class="alert alert-warning d-flex align-items-center gap-2 mb-4">
                        <i class="bi bi-cash-coin fs-4"></i>
                        <div>
                            <strong>Payment Method: Cash on Delivery (COD)</strong>
                            <div class="small">Pay in cash upon receiving your order at your doorstep.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="<?= e(app_url('customer/cart.php')) ?>" class="btn btn-outline-secondary">&larr; Back to Cart</a>
                        <button type="submit" class="btn btn-dark px-4 fw-semibold">Place Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h5 fw-bold mb-3">Order Items</h2>
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($summaryItems as $item): ?>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold"><?= e($item['name']) ?></div>
                                <div class="small text-muted"><?= e(format_price($item['price'])) ?> &times; <?= $item['quantity'] ?></div>
                            </div>
                            <span class="fw-semibold"><?= e(format_price($item['subtotal'])) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="d-flex justify-content-between fs-5 fw-bold pt-2 border-top">
                    <span>Total Payable (COD)</span>
                    <span><?= e(format_price($estimatedTotal)) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require BASE_PATH . '/includes/footer.php'; ?>