<?php
require_once __DIR__ . '/header.php';
$search = isset($_GET['q']) ? '%' . sanitize($_GET['q']) . '%' : '%';
$stmt = db_prepare('SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY created_at DESC');
$stmt->bind_param('ss', $search, $search);
$stmt->execute();
$users = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

if (isset($_GET['delete'])) {
    $deleteId = intval($_GET['delete']);
    $stmt = db_prepare('DELETE FROM users WHERE id = ? AND role != "admin"');
    $stmt->bind_param('i', $deleteId);
    $stmt->execute();
    flash('تم حذف المستخدم بنجاح.', 'success');
    header('Location: users.php');
    exit;
}
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4">إدارة المستخدمين</h2>
    <a href="user_form.php" class="btn btn-success">إضافة مستخدم</a>
</div>
<form method="get" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="بحث عن مستخدم" value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>">
        <button class="btn btn-outline-secondary" type="submit">بحث</button>
    </div>
</form>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>الاسم</th>
                <th>البريد</th>
                <th>الهاتف</th>
                <th>الدور</th>
                <th>تاريخ التسجيل</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= sanitize($user['name']) ?></td>
                    <td><?= sanitize($user['email']) ?></td>
                    <td><?= sanitize($user['phone']) ?></td>
                    <td><?= sanitize($user['role']) ?></td>
                    <td><?= sanitize($user['created_at']) ?></td>
                    <td>
                        <a href="user_form.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-primary me-1">تعديل</a>
                        <?php if ($user['role'] !== 'admin'): ?>
                            <a href="users.php?delete=<?= $user['id'] ?>" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟');" class="btn btn-sm btn-danger">حذف</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/footer.php';
