<?php
require_once __DIR__ . '/includes/header.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm = trim($_POST['confirm_password']);

    if ($name === '' || $email === '' || $phone === '' || $password === '') {
        flash('جميع الحقول مطلوبة.', 'danger');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        flash('البريد الإلكتروني غير صالح.', 'danger');
    } elseif ($password !== $confirm) {
        flash('كلمتا المرور غير متطابقتين.', 'danger');
    } elseif (get_user_by_email($email)) {
        flash('هذا البريد مستخدم بالفعل.', 'danger');
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $role = 'user';
        $stmt = db_prepare('INSERT INTO users (name, email, phone, password, role, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->bind_param('sssss', $name, $email, $phone, $hashed, $role);
        $stmt->execute();
        flash('تم إنشاء الحساب بنجاح. يمكنك الآن تسجيل الدخول.', 'success');
        header('Location: login.php');
        exit;
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-4">إنشاء حساب جديد</h2>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">الاسم الكامل</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">رقم الهاتف</label>
                        <input type="text" name="phone" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">تأكيد كلمة المرور</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">تسجيل</button>
                </form>
                <div class="mt-3 text-center">
                    <p class="mb-0">لديك حساب؟ <a href="login.php">تسجيل دخول</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php';
