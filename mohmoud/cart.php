<?php
require_once __DIR__ . '/includes/header.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $removeId = intval($_POST['remove_id']);
        $stmt = db_prepare('DELETE FROM cart WHERE user_id = ? AND product_id = ?');
        $stmt->bind_param('ii', $_SESSION['user_id'], $removeId);
        $stmt->execute();
        flash('تم حذف المنتج من السلة.', 'success');
        header('Location: cart.php');
        exit;
    }
    if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $productId => $quantity) {
            $productId = intval($productId);
            $quantity = max(1, intval($quantity));
            $stmt = db_prepare('UPDATE cart SET quantity = ? WHERE user_id = ? AND product_id = ?');
            $stmt->bind_param('iii', $quantity, $_SESSION['user_id'], $productId);
            $stmt->execute();
        }
        flash('تم تحديث الكميات في السلة.', 'success');
        header('Location: cart.php');
        exit;
    }
}

$items = get_cart_items();
$total = cart_total();
?>
<div class="mb-4">
    <h2 class="h4">سلة التسوق</h2>
</div>
<?php if (empty($items)): ?>
    <div class="alert alert-info">سلة التسوق فارغة. أضف بعض المنتجات للمتابعة.</div>
<?php else: ?>
    <form method="post">
        <div class="table-responsive bg-white shadow-sm rounded">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>المنتج</th>
                        <th>السعر</th>
                        <th>الكمية</th>
                        <th>الإجمالي</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td class="d-flex align-items-center">
                                <img src="<?= sanitize($item['image']) ?: 'https://via.placeholder.com/80x80?text=Product' ?>" width="60" class="img-fluid rounded me-3" alt="<?= sanitize($item['name']) ?>">
                                <div>
                                    <a href="product.php?id=<?= $item['product_id'] ?>" class="fw-bold text-dark text-decoration-none"><?= sanitize($item['name']) ?></a>
                                </div>
                            </td>
                            <td>$<?= number_format($item['discount_price'] ?: $item['price'], 2) ?></td>
                            <td style="width:120px;">
                                <input type="number" name="quantities[<?= $item['product_id'] ?>]" value="<?= $item['quantity'] ?>" min="1" max="<?= intval($item['stock']) ?>" class="form-control form-control-sm">
                            </td>
                            <td>$<?= number_format($item['quantity'] * ($item['discount_price'] ?: $item['price']), 2) ?></td>
                            <td>
                                <button type="submit" formaction="cart.php" name="remove_id" value="<?= $item['product_id'] ?>" class="btn btn-sm btn-outline-danger">حذف</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <button type="submit" class="btn btn-primary">تحديث السلة</button>
                <div class="text-end">
                <div class="fs-5 fw-bold">المجموع الكلي: $<?= number_format($total, 2) ?></div>
                <a href="checkout.php" class="btn btn-success mt-2">إتمام الطلب</a>
            </div>
        </div>
    </form>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php';
