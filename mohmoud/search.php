<?php
require_once __DIR__ . '/includes/header.php';
$q = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$products = [];
if ($q !== '') {
    $products = get_product_list(null, $q);
}
?>
<div class="mb-4">
    <h2 class="h4">نتائج البحث</h2>
    <?php if ($q): ?>
        <p class="text-muted">عرض النتائج لـ "<?= sanitize($q) ?>"</p>
    <?php else: ?>
        <p class="text-muted">اكتب الكلمة التي تريد البحث عنها.</p>
    <?php endif; ?>
</div>
<div class="row">
    <?php if (empty($products)): ?>
        <div class="col-12">
            <div class="alert alert-warning">لم يتم العثور على منتجات.</div>
        </div>
    <?php endif; ?>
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
