<?php
require_once __DIR__ . '/includes/header.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = trim($_POST['password']);
    $user = get_user_by_email($email);
    if (!$user || !password_verify($password, $user['password'])) {
        flash('البريد الإلكتروني أو كلمة المرور غير صحيحة.', 'danger');
    } else {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        setcookie('fashion_user', $user['name'], time() + 86400 * 30, '/', '', false, true);
        flash('تم تسجيل الدخول بنجاح.', 'success');
        header('Location: index.php');
        exit;
    }
}
?>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h2 class="h4 mb-4">تسجيل الدخول</h2>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">كلمة المرور</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">دخول</button>
                </form>
                <div class="mt-3 text-center">
                    <p class="mb-0">ليس لديك حساب؟ <a href="register.php">إنشاء حساب</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php';
