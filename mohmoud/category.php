<?php
require_once __DIR__ . '/includes/header.php';
if (!isset($_GET['id']) || !($category_id = intval($_GET['id']))) {
    flash('التصنيف غير موجود.', 'warning');
    header('Location: categories.php');
    exit;
}
$products = get_product_list($category_id);
global $db;
$stmt = db_prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $category_id);
$stmt->execute();
$category = $stmt->get_result()->fetch_assoc();
if (!$category) {
    flash('التصنيف غير موجود.', 'warning');
    header('Location: categories.php');
    exit;
}
?>
<div class="mb-4">
    <h2 class="h4">منتجات تصنيف <?= sanitize($category['name']) ?></h2>
    <p class="text-muted">عدد المنتجات: <?= count($products) ?></p>
</div>
<?php if (empty($products)): ?>
    <div class="alert alert-info">لا توجد منتجات في هذا التصنيف.</div>
<?php endif; ?>
<div class="row">
    <?php foreach ($products as $product): ?>
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= sanitize($product['image']) ?: 'https://via.placeholder.com/400x300?text=Product' ?>" class="card-img-top" alt="<?= sanitize($product['name']) ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fs-6"><?= sanitize($product['name']) ?></h5>
                    <p class="text-muted small mb-2"><?= sanitize($product['category_name']) ?></p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <span class="fw-bold">$<?= number_format($product['discount_price'] ?: $product['price'], 2) ?></span>
                        <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-primary">عرض</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php';
