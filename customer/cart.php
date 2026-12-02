<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/bootstrap.php';

if (is_admin()) {
    set_flash('warning', 'Administrators cannot use the customer shopping cart.');
    redirect_to('admin/dashboard.php');
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$pdo = get_db();

if (is_post()) {
    verify_csrf();
    $action = (string)($_POST['action'] ?? '');

    if ($action === 'add') {
        $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $quantity  = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

        if ($productId && $productId > 0 && $quantity && $quantity > 0) {
            $stmt = $pdo->prepare('SELECT id, name, stock FROM products WHERE id = ? AND is_active = 1 LIMIT 1');
            $stmt->execute([$productId]);
            $product = $stmt->fetch();

            if (!$product || (int)$product['stock'] <= 0) {
                set_flash('danger', 'This product is out of stock.');
            } else {
                $currentQty = (int)($_SESSION['cart'][$productId] ?? 0);
                $desiredQty = $currentQty + $quantity;
                $finalQty   = min($desiredQty, (int)$product['stock']);
                $_SESSION['cart'][$productId] = $finalQty;

                if ($desiredQty > (int)$product['stock']) {
                    set_flash('warning', 'Quantity adjusted to available stock (' . (int)$product['stock'] . ').');
                } else {
                    set_flash('success', '"' . $product['name'] . '" added to cart.');
                }
            }
        }
        redirect_to('customer/cart.php');
    }

    if ($action === 'update') {
        $quantities = $_POST['quantities'] ?? [];
        if (is_array($quantities)) {
            foreach ($quantities as $pid => $qty) {
                $productId = (int)$pid;
                $newQty    = (int)$qty;

                if ($newQty <= 0) {
                    unset($_SESSION['cart'][$productId]);
                    continue;
                }

                $stmt = $pdo->prepare('SELECT stock FROM products WHERE id = ? AND is_active = 1 LIMIT 1');
                $stmt->execute([$productId]);
                $prod = $stmt->fetch();

                if (!$prod || (int)$prod['stock'] <= 0) {
                    unset($_SESSION['cart'][$productId]);
                } else {
                    $_SESSION['cart'][$productId] = min($newQty, (int)$prod['stock']);
                }
            }
            set_flash('success', 'Shopping cart updated.');
        }
        redirect_to('customer/cart.php');
    }

    if ($action === 'remove') {
        $productId = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        if ($productId && isset($_SESSION['cart'][$productId])) {
            unset($_SESSION['cart'][$productId]);
            set_flash('info', 'Item removed from cart.');
        }
        redirect_to('customer/cart.php');
    }

    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        set_flash('info', 'Cart cleared.');
        redirect_to('customer/cart.php');
    }
}

$cartItems = [];
$cartTotal = 0.0;

if (!empty($_SESSION['cart'])) {
    $ids = array_map('intval', array_keys($_SESSION['cart']));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT id, name, price, stock, image FROM products WHERE is_active = 1 AND id IN ($placeholders)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();

    $productsById = [];
    foreach ($rows as $row) {
        $productsById[(int)$row['id']] = $row;
    }

    foreach ($_SESSION['cart'] as $pid => $qty) {
        $pid = (int)$pid;
        if (!isset($productsById[$pid]) || (int)$productsById[$pid]['stock'] <= 0) {
            unset($_SESSION['cart'][$pid]);
            continue;
        }
        $prod = $productsById[$pid];
        $validQty = min((int)$qty, (int)$prod['stock']);
        $_SESSION['cart'][$pid] = $validQty;

        $subtotal = (float)$prod['price'] * $validQty;
        $cartTotal += $subtotal;

        $cartItems[] = [
            'id'       => $pid,
            'name'     => $prod['name'],
            'price'    => (float)$prod['price'],
            'stock'    => (int)$prod['stock'],
            'image'    => $prod['image'],
            'quantity' => $validQty,
            'subtotal' => $subtotal,
        ];
    }
}

$pageTitle = 'Shopping Cart — ' . APP_NAME;
require BASE_PATH . '/includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Shopping Cart</h1>
    <a href="<?= e(app_url('public/index.php')) ?>" class="btn btn-outline-secondary btn-sm">
        &larr; Continue Shopping
    </a>
</div>

<?php if (empty($cartItems)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-cart-x fs-1 text-muted d-block mb-2"></i>
            <h2 class="h5">Your shopping cart is empty</h2>
            <p class="text-muted mb-3">Explore our catalog and add items to your cart.</p>
            <a href="<?= e(app_url('public/index.php')) ?>" class="btn btn-dark">Browse Products</a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="post" id="cartUpdateForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="update">

                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Product</th>
                                        <th>Price</th>
                                        <th style="width: 120px;">Qty</th>
                                        <th>Subtotal</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="<?= e(product_image_url($item['image'])) ?>" alt="<?= e($item['name']) ?>" class="rounded border" style="width: 56px; height: 56px; object-fit: cover;">
                                                    <div>
                                                        <a href="<?= e(app_url('public/product.php?id=' . $item['id'])) ?>" class="fw-semibold text-dark text-decoration-none">
                                                            <?= e($item['name']) ?>
                                                        </a>
                                                        <div class="small text-muted">Available: <?= $item['stock'] ?></div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= e(format_price($item['price'])) ?></td>
                                            <td>
                                                <input
                                                    type="number"
                                                    name="quantities[<?= $item['id'] ?>]"
                                                    value="<?= $item['quantity'] ?>"
                                                    min="0"
                                                    max="<?= $item['stock'] ?>"
                                                    class="form-control form-control-sm"
                                                >
                                            </td>
                                            <td class="fw-semibold"><?= e(format_price($item['subtotal'])) ?></td>
                                            <td class="text-end">
                                                <button
                                                    type="submit"
                                                    form="removeForm<?= $item['id'] ?>"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Remove item"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3 border-top">
                            <button type="submit" form="clearCartForm" class="btn btn-outline-danger btn-sm">Clear Cart</button>
                            <button type="submit" class="btn btn-dark btn-sm">Update Quantities</button>
                        </div>
                    </form>

                    <?php foreach ($cartItems as $item): ?>
                        <form id="removeForm<?= $item['id'] ?>" method="post" class="d-none">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                        </form>
                    <?php endforeach; ?>

                    <form id="clearCartForm" method="post" class="d-none">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="clear">
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">Order Summary</h2>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Items (<?= cart_count() ?>)</span>
                        <span><?= e(format_price($cartTotal)) ?></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Shipping</span>
                        <span class="text-success fw-semibold">Free (COD)</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
                        <span>Total</span>
                        <span><?= e(format_price($cartTotal)) ?></span>
                    </div>

                    <a href="<?= e(app_url('customer/checkout.php')) ?>" class="btn btn-warning w-100 py-2 fw-semibold">
                        Continue to Secure Checkout &rarr;
                    </a>
                    <div class="small text-muted text-center mt-2">
                        Guest checkout is available. <a href="<?= e(app_url('auth/login.php')) ?>">Sign in</a> if you already have an account.
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<?php require BASE_PATH . '/includes/footer.php'; ?>
