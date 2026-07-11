<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>لوحة تحكم المدير - متجر الأناقة</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">لوحة المدير</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="تبديل التنقل">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="index.php">الإحصائيات</a></li>
                <li class="nav-item"><a class="nav-link" href="products.php">المنتجات</a></li>
                <li class="nav-item"><a class="nav-link" href="categories.php">التصنيفات</a></li>
                <li class="nav-item"><a class="nav-link" href="users.php">المستخدمون</a></li>
                <li class="nav-item"><a class="nav-link" href="orders.php">الطلبات</a></li>
            </ul>
            <span class="navbar-text text-light me-3">مرحباً <?= htmlspecialchars($_SESSION['user_name']) ?></span>
            <a href="logout.php" class="btn btn-outline-light btn-sm">تسجيل خروج</a>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?php show_flash(); ?>
