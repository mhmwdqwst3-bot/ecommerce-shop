<?php
require_once __DIR__ . '/includes/header.php';
require_login();

$userId = $_SESSION['user_id'];
$stmt = db_prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
$stmt->bind_param('i', $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $phone = sanitize($_POST['phone']);
    $password = trim($_POST['password']);
    if ($name === '' || $phone === '') {
        flash('الاسم ورقم الهاتف مطلوبان.', 'danger');
    } else {
        if ($password !== '') {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db_prepare('UPDATE users SET name = ?, phone = ?, password = ? WHERE id = ?');
            $stmt->bind_param('sssi', $name, $phone, $hashed, $userId);
        } else {
            $stmt = db_prepare('UPDATE users SET name = ?, phone = ? WHERE id = ?');
            $stmt->bind_param('ssi', $name, $phone, $userId);
        }
        $stmt->execute();
        $_SESSION['user_name'] = $name;
        flash('تم تحديث بياناتك بنجاح.', 'success');
        header('Location: profile.php');
        exit;
    }
}
?>
<div class="row">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h4 mb-4">الملف الشخصي</h2>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" value="<?= sanitize($user['name']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" class="form-control" value="<?= sanitize($user['email']) ?>" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الهاتف</label>
                        <input type="text" name="phone" class="form-control" value="<?= sanitize($user['phone']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">كلمة المرور الجديدة</label>
                        <input type="password" name="password" class="form-control" placeholder="اتركها فارغة إذا لم ترغب في التغيير">
                    </div>
                    <button type="submit" class="btn btn-primary">تحديث الملف</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php';
