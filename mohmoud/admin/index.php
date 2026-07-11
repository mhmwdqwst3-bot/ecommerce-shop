<?php
require_once __DIR__ . '/header.php';
global $db;
$usersCount = $db->query('SELECT COUNT(*) AS total FROM users')->fetch_assoc()['total'];
$productsCount = $db->query('SELECT COUNT(*) AS total FROM products')->fetch_assoc()['total'];
$ordersCount = $db->query('SELECT COUNT(*) AS total FROM orders')->fetch_assoc()['total'];
$salesTotal = $db->query('SELECT COALESCE(SUM(total_price), 0) AS total FROM orders')->fetch_assoc()['total'];
$latestOrders = $db->query('SELECT o.*, u.name AS user_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);
?>
<div class="row gy-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm p-3">
            <h5>المستخدمون</h5>
            <p class="display-5 mb-0"><?= $usersCount ?></p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm p-3">
            <h5>المنتجات</h5>
            <p class="display-5 mb-0"><?= $productsCount ?></p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm p-3">
            <h5>الطلبات</h5>
            <p class="display-5 mb-0"><?= $ordersCount ?></p>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm p-3">
            <h5>إجمالي المبيعات</h5>
            <p class="display-5 mb-0">$<?= number_format($salesTotal, 2) ?></p>
        </div>
    </div>
</div>
<div class="mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title">أحدث الطلبات</h5>
            <?php if (empty($latestOrders)): ?>
                <div class="alert alert-info">لا توجد طلبات بعد.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>العميل</th>
                                <th>الإجمالي</th>
                                <th>الحالة</th>
                                <th>التاريخ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($latestOrders as $order): ?>
                                <tr>
                                    <td><?= $order['id'] ?></td>
                                    <td><?= sanitize($order['user_name']) ?></td>
                                    <td>$<?= number_format($order['total_price'], 2) ?></td>
                                    <td><?= sanitize($order['status']) ?></td>
                                    <td><?= sanitize($order['created_at']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/footer.php';
