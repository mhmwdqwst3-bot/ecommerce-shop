<?php
require_once __DIR__ . '/header.php';
$user = null;
$editing = false;
if (isset($_GET['id'])) {
    $editing = true;
    $userId = intval($_GET['id']);
    $stmt = db_prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    if (!$user) {
        flash('المستخدم غير موجود.', 'warning');
        header('Location: users.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $role = in_array($_POST['role'], ['admin', 'user']) ? $_POST['role'] : 'user';
    $password = trim($_POST['password']);

    if ($name === '' || $email === '' || $phone === '') {
        flash('الرجاء ملء الحقول المطلوبة.', 'danger');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('البريد الإلكتروني غير صحيح.', 'danger');
    } else {
        if ($editing) {
            if ($password !== '') {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $stmt = db_prepare('UPDATE users SET name = ?, email = ?, phone = ?, role = ?, password = ? WHERE id = ?');
                $stmt->bind_param('sssssi', $name, $email, $phone, $role, $hashed, $userId);
            } else {
                $stmt = db_prepare('UPDATE users SET name = ?, email = ?, phone = ?, role = ? WHERE id = ?');
                $stmt->bind_param('ssssi', $name, $email, $phone, $role, $userId);
            }
            $stmt->execute();
            flash('تم تحديث بيانات المستخدم.', 'success');
        } else {
            if ($password === '') {
                flash('يرجى إدخال كلمة المرور.', 'danger');
                header('Location: ' . $_SERVER['REQUEST_URI']);
                exit;
            }
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = db_prepare('INSERT INTO users (name, email, phone, password, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
            $stmt->bind_param('sssss', $name, $email, $phone, $hashed, $role);
            $stmt->execute();
            flash('تم إنشاء المستخدم الجديد.', 'success');
        }
        header('Location: users.php');
        exit;
    }
}
?>
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="h4 mb-4"><?= $editing ? 'تعديل المستخدم' : 'إضافة مستخدم جديد' ?></h2>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">الاسم</label>
                        <input type="text" name="name" class="form-control" value="<?= $editing ? sanitize($user['name']) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" value="<?= $editing ? sanitize($user['email']) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الهاتف</label>
                        <input type="text" name="phone" class="form-control" value="<?= $editing ? sanitize($user['phone']) : '' ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الدور</label>
                        <select name="role" class="form-select">
                            <option value="user" <?= !$editing || $user['role'] === 'user' ? 'selected' : '' ?>>مستخدم</option>
                            <option value="admin" <?= $editing && $user['role'] === 'admin' ? 'selected' : '' ?>>مدير</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">كلمة المرور <?= $editing ? '(اتركها فارغة إذا لم ترغب بالتغيير)' : '' ?></label>
                        <input type="password" name="password" class="form-control" <?= $editing ? '' : 'required' ?> autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary"><?= $editing ? 'حفظ التعديلات' : 'إنشاء المستخدم' ?></button>
                    <a href="users.php" class="btn btn-secondary ms-2">عودة</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/footer.php';
