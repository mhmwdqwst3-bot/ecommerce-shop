<?php
require_once __DIR__ . '/header.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id']) && isset($_POST['status'])) {
    $orderId = intval($_POST['order_id']);
    $status = sanitize($_POST['status']);
    $stmt = db_prepare('UPDATE orders SET status = ? WHERE id = ?');
    $stmt->bind_param('si', $status, $orderId);
    $stmt->execute();
    flash('تم تحديث حالة الطلب.', 'success');
    header('Location: orders.php');
    exit;
}
$search = isset($_GET['q']) ? '%' . sanitize($_GET['q']) . '%' : '%';
$stmt = db_prepare('SELECT o.*, u.name AS user_name FROM orders o JOIN users u ON o.user_id = u.id WHERE u.name LIKE ? OR o.status LIKE ? ORDER BY o.created_at DESC');
$stmt->bind_param('ss', $search, $search);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<div class="mb-3 d-flex justify-content-between align-items-center">
    <h2 class="h4">إدارة الطلبات</h2>
</div>
<form method="get" class="mb-3">
    <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="بحث باسم العميل أو الحالة" value="<?= isset($_GET['q']) ? sanitize($_GET['q']) : '' ?>">
        <button class="btn btn-outline-secondary" type="submit">بحث</button>
    </div>
</form>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>العميل</th>
                <th>الإجمالي</th>
                <th>الحالة</th>
                <th>التاريخ</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><?= $order['id'] ?></td>
                    <td><?= sanitize($order['user_name']) ?></td>
                    <td>$<?= number_format($order['total_price'], 2) ?></td>
                    <td><?= sanitize($order['status']) ?></td>
                    <td><?= sanitize($order['created_at']) ?></td>
                    <td>
                        <button class="btn btn-sm btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#details<?= $order['id'] ?>">عرض</button>
                    </td>
                </tr>
                <tr class="collapse" id="details<?= $order['id'] ?>">
                    <td colspan="6">
                        <div class="card card-body">
                            <div class="d-flex justify-content-between mb-3">
                                <form method="post" class="d-flex gap-2 align-items-center">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" class="form-select form-select-sm me-2" style="width:220px;">
                                        <?php $statuses = ['قيد المراجعة','قيد التجهيز','تم الشحن','تم التسليم','ملغي']; ?>
                                        <?php foreach ($statuses as $status): ?>
                                            <option value="<?= $status ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-sm btn-success">حفظ الحالة</button>
                                </form>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm mb-0">
                                    <thead>
                                        <tr>
                                            <th>المنتج</th>
                                            <th>الكمية</th>
                                            <th>السعر</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach (get_order_details($order['id']) as $detail): ?>
                                            <tr>
                                                <td><?= sanitize($detail['name']) ?></td>
                                                <td><?= intval($detail['quantity']) ?></td>
                                                <td>$<?= number_format($detail['price'], 2) ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require_once __DIR__ . '/footer.php';
