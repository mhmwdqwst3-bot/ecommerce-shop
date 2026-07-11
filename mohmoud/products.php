<?php
require_once __DIR__ . '/includes/header.php';
$category_id = isset($_GET['category_id']) ? intval($_GET['category_id']) : null;
$search = isset($_GET['q']) ? sanitize($_GET['q']) : null;
$products = get_product_list($category_id, $search);
$category = null;
if ($category_id) {
    global $db;
    $stmt = db_prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $category_id);
    $stmt->execute();
    $category = $stmt->get_result()->fetch_assoc();
}
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 mb-1"><?= $category ? 'منتجات ' . sanitize($category['name']) : 'المنتجات' ?></h2>
        <?php if ($search): ?>
            <p class="text-muted mb-0">نتائج البحث عن: <?= sanitize($search) ?></p>
        <?php endif; ?>
    </div>
    <a href="categories.php" class="btn btn-outline-secondary">التصنيفات</a>
</div>
<?php if (empty($products)): ?>
    <div class="alert alert-warning">لا توجد منتجات تطابق البحث أو التصنيف.</div>
<?php endif; ?>
<div class="row">
    <?php foreach ($products as $product): ?>
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= sanitize($product['image']) ?: 'https://via.placeholder.com/400x300?text=Product' ?>" class="card-img-top" alt="<?= sanitize($product['name']) ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title fs-6"><?= sanitize($product['name']) ?></h5>
                    <p class="text-muted small mb-2"><?= sanitize($product['category_name']) ?></p>
                    <p class="mb-2 text-truncate"><?= sanitize($product['description']) ?></p>
                    <div class="mt-auto">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold">$<?= number_format($product['discount_price'] ?: $product['price'], 2) ?></span>
                            <?php if ($product['discount_price']): ?><small class="text-decoration-line-through text-muted">$<?= number_format($product['price'], 2) ?></small><?php endif; ?>
                        </div>
                        <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-primary w-100">عرض المنتج</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php';
