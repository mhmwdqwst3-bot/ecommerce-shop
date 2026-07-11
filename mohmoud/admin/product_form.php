<?php
require_once __DIR__ . '/header.php';
$categories = get_category_list();
$product = null;
$editing = false;

if (isset($_GET['id'])) {
    $editing = true;
    $productId = intval($_GET['id']);
    $product = get_product($productId);
    if (!$product) {
        flash('المنتج غير موجود.', 'warning');
        header('Location: products.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $discount = floatval($_POST['discount_price']);
    $quantity = intval($_POST['quantity']);
    $category_id = intval($_POST['category_id']);
    $status = isset($_POST['status']) ? 1 : 0;
    $imagePath = $editing ? $product['image'] : '';

    if (empty($name) || empty($description) || $price <= 0 || $quantity < 0 || !$category_id) {
        flash('يرجى ملء جميع الحقول بشكل صحيح.', 'danger');
    } else {
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['image/png', 'image/jpeg', 'image/webp'];
            $fileType = mime_content_type($_FILES['image']['tmp_name']);
            if (!in_array($fileType, $allowed) || $_FILES['image']['size'] > 2 * 1024 * 1024) {
                flash('نوع الصورة غير مسموح أو تجاوز حجم 2 ميغابايت.', 'danger');
                header('Location: ' . ($_SERVER['REQUEST_URI']));
                exit;
            }
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imagePath = 'uploads/' . uniqid('prod_', true) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../' . $imagePath);
        }

        if ($editing) {
            $stmt = db_prepare('UPDATE products SET name = ?, description = ?, price = ?, discount_price = ?, quantity = ?, category_id = ?, image = ?, status = ? WHERE id = ?');
            $stmt->bind_param('ssddiisii', $name, $description, $price, $discount, $quantity, $category_id, $imagePath, $status, $productId);
            $stmt->execute();
            flash('تم تحديث المنتج بنجاح.', 'success');
        } else {
            $stmt = db_prepare('INSERT INTO products (name, description, price, discount_price, quantity, category_id, image, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())');
            $stmt->bind_param('ssddiisi', $name, $description, $price, $discount, $quantity, $category_id, $imagePath, $status);
            $stmt->execute();
            flash('تم إضافة المنتج بنجاح.', 'success');
        }
        header('Location: products.php');
        exit;
    }
}
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h4 mb-4"><?= $editing ? 'تعديل المنتج' : 'إضافة منتج جديد' ?></h2>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" value="<?= $editing ? sanitize($product['name']) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الوصف</label>
                        <textarea name="description" class="form-control" rows="4" required><?= $editing ? sanitize($product['description']) : '' ?></textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label">السعر</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?= $editing ? floatval($product['price']) : '' ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">سعر الخصم</label>
                            <input type="number" step="0.01" name="discount_price" class="form-control" value="<?= $editing ? floatval($product['discount_price']) : '' ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">الكمية</label>
                            <input type="number" name="quantity" class="form-control" value="<?= $editing ? intval($product['quantity']) : 1 ?>" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">التصنيف</label>
                            <select name="category_id" class="form-select" required>
                                <option value="">اختر التصنيف</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $category['id'] ?>" <?= $editing && $product['category_id'] == $category['id'] ? 'selected' : '' ?>><?= sanitize($category['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 align-self-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="status" id="status" <?= $editing && $product['status'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="status">متوفر</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الصورة</label>
                        <input type="file" name="image" class="form-control">
                        <?php if ($editing && $product['image']): ?>
                            <div class="mt-2"><img src="../<?= sanitize($product['image']) ?>" width="120" class="img-thumbnail"></div>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editing ? 'حفظ التعديلات' : 'إضافة المنتج' ?></button>
                    <a href="products.php" class="btn btn-secondary ms-2">عودة</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/footer.php';
