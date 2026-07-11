<?php
require_once __DIR__ . '/includes/header.php';

if (!isset($_GET['id']) || !($id = intval($_GET['id']))) {
    flash('المنتج غير موجود.', 'warning');
    header('Location: products.php');
    exit;
}
$product = get_product($id);
if (!$product) {
    flash('المنتج غير موجود.', 'warning');
    header('Location: products.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantity'])) {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
    $quantity = max(1, intval($_POST['quantity']));
    global $db;
    $stmt = db_prepare('SELECT quantity FROM cart WHERE user_id = ? AND product_id = ? LIMIT 1');
    $stmt->bind_param('ii', $_SESSION['user_id'], $product['id']);
    $stmt->execute();
    $exists = $stmt->get_result()->fetch_assoc();
    if ($exists) {
        $newQuantity = min($product['quantity'], $exists['quantity'] + $quantity);
        $stmt = db_prepare('UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?');
        $stmt->bind_param('iii', $newQuantity, $_SESSION['user_id'], $product['id']);
        $stmt->execute();
    } else {
        $stmt = db_prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
        $stmt->bind_param('iii', $_SESSION['user_id'], $product['id'], $quantity);
        $stmt->execute();
    }
    flash('تم إضافة المنتج إلى السلة.', 'success');
    header('Location: cart.php');
    exit;
}
?>
<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <img src="<?= sanitize($product['image']) ?: 'https://via.placeholder.com/400x300?text=Product' ?>" class="card-img-top" alt="<?= sanitize($product['name']) ?>">
            <div class="card-body">
                <h3 class="card-title"><?= sanitize($product['name']) ?></h3>
                <p class="text-muted mb-1"><?= sanitize($product['category_name']) ?></p>
                <p><?= nl2br(sanitize($product['description'])) ?></p>
                <div class="mb-3">
                    <span class="fs-4 fw-bold">$<?= number_format($product['discount_price'] ?: $product['price'], 2) ?></span>
                    <?php if ($product['discount_price']): ?>
                        <span class="text-muted text-decoration-line-through ms-2">$<?= number_format($product['price'], 2) ?></span>
                    <?php endif; ?>
                </div>
                <p><strong>المتوفر:</strong> <?= $product['quantity'] > 0 ? 'نعم' : 'غير متوفر' ?></p>
                <form method="post" class="row g-2 align-items-end">
                    <div class="col-4">
                        <label for="quantity" class="form-label">الكمية</label>
                        <input type="number" id="quantity" name="quantity" min="1" max="<?= $product['quantity'] ?>" value="1" class="form-control">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary" <?= $product['quantity'] <= 0 ? 'disabled' : '' ?>>أضف إلى السلة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card p-3 shadow-sm">
            <h5 class="mb-3">تفاصيل المنتج</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>التصنيف:</strong> <?= sanitize($product['category_name']) ?></li>
                <li class="list-group-item"><strong>الحالة:</strong> <?= $product['status'] ? 'متوفر' : 'غير متوفر' ?></li>
                <li class="list-group-item"><strong>الكمية المتوفرة:</strong> <?= intval($product['quantity']) ?></li>
                <li class="list-group-item"><strong>تاريخ الإضافة:</strong> <?= sanitize($product['created_at']) ?></li>
            </ul>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php';
