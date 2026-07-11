<?php
require_once __DIR__ . '/header.php';
$category = null;
$editing = false;
if (isset($_GET['id'])) {
    $editing = true;
    $categoryId = intval($_GET['id']);
    $stmt = db_prepare('SELECT * FROM categories WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $categoryId);
    $stmt->execute();
    $category = $stmt->get_result()->fetch_assoc();
    if (!$category) {
        flash('التصنيف غير موجود.', 'warning');
        header('Location: categories.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $imagePath = $editing ? $category['image'] : '';
    if ($name === '') {
        flash('الاسم مطلوب.', 'danger');
    } else {
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['image/png', 'image/jpeg', 'image/webp'];
            $fileType = mime_content_type($_FILES['image']['tmp_name']);
            if (!in_array($fileType, $allowed) || $_FILES['image']['size'] > 2 * 1024 * 1024) {
                flash('نوع الصورة غير مسموح أو تجاوز حجم 2 ميغابايت.', 'danger');
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            }
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $imagePath = 'uploads/' . uniqid('cat_', true) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../' . $imagePath);
        }

        if ($editing) {
            $stmt = db_prepare('UPDATE categories SET name = ?, image = ? WHERE id = ?');
            $stmt->bind_param('ssi', $name, $imagePath, $categoryId);
            $stmt->execute();
            flash('تم تحديث التصنيف بنجاح.', 'success');
        } else {
            $stmt = db_prepare('INSERT INTO categories (name, image, created_at) VALUES (?, ?, NOW())');
            $stmt->bind_param('ss', $name, $imagePath);
            $stmt->execute();
            flash('تم إضافة التصنيف بنجاح.', 'success');
        }
        header('Location: categories.php');
        exit;
    }
}
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h4 mb-4"><?= $editing ? 'تعديل التصنيف' : 'إضافة تصنيف جديد' ?></h2>
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" value="<?= $editing ? sanitize($category['name']) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">صورة التصنيف</label>
                        <input type="file" name="image" class="form-control">
                        <?php if ($editing && $category['image']): ?>
                            <div class="mt-2"><img src="../<?= sanitize($category['image']) ?>" width="120" class="img-thumbnail"></div>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editing ? 'تحديث' : 'إضافة' ?></button>
                    <a href="categories.php" class="btn btn-secondary ms-2">عودة</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/footer.php';
