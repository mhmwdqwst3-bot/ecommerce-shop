<?php
require_once __DIR__ . '/header.php';
$search = isset($_GET['q']) ? '%' . sanitize($_GET['q']) . '%' : '%';
$stmt = db_prepare('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.name LIKE ? OR p.description LIKE ? ORDER BY p.created_at DESC');
$stmt->bind_param('ss', $search, $search);
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    $stmt = db_prepare('DELETE FROM products WHERE id = ?');
    $stmt->bind_param('i', $deleteId);
    $stmt->execute();
    flash('تم حذف المنتج بنجاح.', 'success');
    header('Location: products.php');
    exit;
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4">إدارة المنتجات</h2>
    <a href="product_form.php" class="btn btn-success">إضافة منتج جديد</a>
</div>
<form method="get" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="بحث عن منتج" value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>">
        <button class="btn btn-outline-secondary" type="submit">بحث</button>
    </div>
</form>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>التصنيف</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td><?= sanitize($product['name']) ?></td>
                    <td><?= sanitize($product['category_name']) ?></td>
                    <td>$<?= number_format($product['discount_price'] ?: $product['price'], 2) ?></td>
                    <td><?= intval($product['quantity']) ?></td>
                    <td><?= $product['status'] ? 'متوفر' : 'غير متوفر' ?></td>
                    <td>
                        <a href="product_form.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-primary me-1">تعديل</a>
                        <a href="products.php?delete=<?= $product['id'] ?>" onclick="return confirm('هل أنت متأكد من حذف المنتج؟');" class="btn btn-sm btn-danger">حذف</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/footer.php';
