<?php
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
$categories = get_category_list();
$products = get_product_list();
?>
<div class="row align-items-center mb-4">
    <div class="col-md-8">
        <div class="p-4 rounded bg-white shadow-sm">
            <h1 class="display-6">مرحبا بك في متجر الأناقة</h1>
            <p class="lead">تسوق أحدث صيحات الملابس، عرض أفضل العروض، واستمتع بتجربة شراء سهلة وآمنة.</p>
            <a href="products.php" class="btn btn-primary btn-lg">تصفح المنتجات</a>
        </div>
    </div>
    <div class="col-md-4 d-none d-md-block">
        <img src="https://via.placeholder.com/640x400?text=Fashion+Store" alt="متجر الأناقة" class="img-fluid rounded shadow-sm">
    </div>
</div>
<div class="row mb-4">
    <div class="col-12">
        <h2 class="h4 mb-3">التصنيفات</h2>
    </div>
    <?php foreach ($categories as $category): ?>
        <div class="col-sm-6 col-md-3 mb-3">
            <a href="category.php?id=<?= $category['id'] ?>" class="text-decoration-none text-dark">
                <div class="card h-100 shadow-sm">
                    <img src="<?= sanitize($category['image']) ?: 'https://via.placeholder.com/400x300?text=Category' ?>" class="card-img-top" alt="<?= sanitize($category['name']) ?>">
                    <div class="card-body text-center">
                        <h5 class="card-title mb-0"><?= sanitize($category['name']) ?></h5>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<div class="row mb-4">
    <div class="col-12 d-flex justify-content-between align-items-center">
        <h2 class="h4">أحدث المنتجات</h2>
        <a href="products.php" class="btn btn-sm btn-outline-secondary">عرض الكل</a>
    </div>
    <?php if (empty($products)): ?>
        <div class="col-12"><p class="text-muted">لا توجد منتجات متاحة حالياً.</p></div>
    <?php endif; ?>
    <?php foreach (array_slice($products, 0, 8) as $product): ?>
        <div class="col-6 col-md-3 mb-3">
            <div class="card h-100 shadow-sm">
                <img src="<?= sanitize($product['image']) ?: 'https://via.placeholder.com/400x300?text=Product' ?>" class="card-img-top" alt="<?= sanitize($product['name']) ?>">
                <div class="card-body">
                    <h5 class="card-title fs-6"><?= sanitize($product['name']) ?></h5>
                    <p class="text-muted small mb-1"><?= sanitize($product['category_name']) ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold">$<?= number_format($product['discount_price'] ?: $product['price'], 2) ?></span>
                        <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-primary">عرض</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php';
