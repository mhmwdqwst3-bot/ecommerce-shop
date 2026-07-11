<?php
require_once __DIR__ . '/includes/header.php';
require_login();
$items = get_cart_items();
$total = cart_total();
if (empty($items)) {
    flash('سلة التسوق فارغة ولا يمكن إتمام الطلب.', 'warning');
    header('Location: cart.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = 'قيد المراجعة';
    $stmt = db_prepare('INSERT INTO orders (user_id, total_price, status, created_at) VALUES (?, ?, ?, NOW())');
    $stmt->bind_param('ids', $_SESSION['user_id'], $total, $status);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    foreach ($items as $item) {
        $price = $item['discount_price'] ?: $item['price'];
        $stmt = db_prepare('INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('iiid', $order_id, $item['product_id'], $item['quantity'], $price);
        $stmt->execute();
        $stmt = db_prepare('UPDATE products SET quantity = GREATEST(quantity - ?, 0) WHERE id = ?');
        $stmt->bind_param('ii', $item['quantity'], $item['product_id']);
        $stmt->execute();
    }
    $stmt = db_prepare('DELETE FROM cart WHERE user_id = ?');
    $stmt->bind_param('i', $_SESSION['user_id']);
    $stmt->execute();
    flash('تم إنشاء الطلب بنجاح. شكراً لك!', 'success');
    header('Location: orders.php');
    exit;
}
?>
<div class="row">
    <div class="col-lg-8">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h4 class="card-title">تفاصيل الطلب</h4>
                <p class="text-muted">راجع المنتجات في سلة التسوق ثم اضغط إنهاء الطلب.</p>
                <ul class="list-group list-group-flush">
                    <?php foreach ($items as $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= sanitize($item['name']) ?></strong>
                                <br>
                                <small>الكمية: <?= $item['quantity'] ?> × $<?= number_format($item['discount_price'] ?: $item['price'], 2) ?></small>
                            </div>
                            <span>$<?= number_format($item['quantity'] * ($item['discount_price'] ?: $item['price']), 2) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <h4 class="card-title">السعر الإجمالي</h4>
                <p class="fs-3 fw-bold mb-3">$<?= number_format($total, 2) ?></p>
                <form method="post">
                    <button type="submit" class="btn btn-success w-100">إتمام الطلب</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php';
