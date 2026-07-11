<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';
$categories = get_category_list();
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>متجر الأناقة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="index.php">متجر الأناقة</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="تبديل التنقل">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="products.php">المنتجات</a></li>
                <li class="nav-item"><a class="nav-link" href="categories.php">التصنيفات</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php">طلباتي</a></li>
            </ul>
            <form class="d-flex me-3" role="search" method="get" action="search.php">
                <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="بحث" aria-label="بحث">
                <button class="btn btn-outline-light btn-sm" type="submit">بحث</button>
            </form>
            <ul class="navbar-nav">
                <?php if (is_logged_in()): ?>
                    <li class="nav-item"><a class="nav-link" href="cart.php">السلة <span class="badge bg-warning text-dark"><?= cart_count() ?></span></a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= htmlspecialchars($_SESSION['user_name']) ?></a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                            <li><a class="dropdown-item" href="profile.php">الملف الشخصي</a></li>
                            <li><a class="dropdown-item" href="logout.php">تسجيل خروج</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">تسجيل دخول</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">إنشاء حساب</a></li>
                <?php endif; ?>
                <?php if (is_admin()): ?>
                    <li class="nav-item"><a class="nav-link" href="admin/index.php">لوحة التحكم</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?php show_flash(); ?>
