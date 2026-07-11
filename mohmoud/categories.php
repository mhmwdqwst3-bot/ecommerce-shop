<?php
require_once __DIR__ . '/includes/header.php';
$categories = get_category_list();
?>
<div class="mb-4">
    <h2 class="h4">التصنيفات</h2>
    <p class="text-muted">اختر فئة لتصفح المنتجات المتاحة.</p>
</div>
<div class="row">
    <?php foreach ($categories as $category): ?>
        <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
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
<?php require_once __DIR__ . '/includes/footer.php';
