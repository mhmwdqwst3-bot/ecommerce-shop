<?php
require_once __DIR__ . '/header.php';
$search = isset($_GET['q']) ? '%' . sanitize($_GET['q']) . '%' : '%';
$stmt = db_prepare('SELECT * FROM categories WHERE name LIKE ? ORDER BY created_at DESC');
$stmt->bind_param('s', $search);
$stmt->execute();
$categories = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    $stmt = db_prepare('DELETE FROM categories WHERE id = ?');
    $stmt->bind_param('i', $deleteId);
    $stmt->execute();
    flash('تم حذف التصنيف بنجاح.', 'success');
    header('Location: categories.php');
    exit;
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4">إدارة التصنيفات</h2>
    <a href="category_form.php" class="btn btn-success">إضافة تصنيف جديد</a>
</div>
<form method="get" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="بحث عن تصنيف" value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>">
        <button class="btn btn-outline-secondary" type="submit">بحث</button>
    </div>
</form>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>الصورة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= $category['id'] ?></td>
                    <td><?= sanitize($category['name']) ?></td>
                    <td><img src="<?= sanitize($category['image']) ?: 'https://via.placeholder.com/80x80?text=Category' ?>" width="80" class="img-thumbnail"></td>
                    <td>
                        <a href="category_form.php?id=<?= $category['id'] ?>" class="btn btn-sm btn-primary me-1">تعديل</a>
                        <a href="categories.php?delete=<?= $category['id'] ?>" onclick="return confirm('هل أنت متأكد؟');" class="btn btn-sm btn-danger">حذف</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/footer.php';
