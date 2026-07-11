<?php
require_once __DIR__ . '/includes/header.php';
require_login();
$userId = $_SESSION['user_id'];
$orders = get_orders_by_user($userId);
?>
<div class="mb-4">
    <h2 class="h4">طلباتي</h2>
    <p class="text-muted">عرض الطلبات السابقة وحالتها الحالية.</p>
</div>
<?php if (empty($orders)): ?>
    <div class="alert alert-info">لم تقم بأي طلب حتى الآن.</div>
<?php else: ?>
    <div class="accordion" id="ordersAccordion">
        <?php foreach ($orders as $order): ?>
            <div class="accordion-item mb-3">
                <h2 class="accordion-header" id="heading<?= $order['id'] ?>">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $order['id'] ?>" aria-expanded="false" aria-controls="collapse<?= $order['id'] ?>">
                        طلب رقم #<?= $order['id'] ?> — <?= htmlspecialchars($order['status']) ?> — $<?= number_format($order['total_price'], 2) ?>
                    </button>
                </h2>
                <div id="collapse<?= $order['id'] ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $order['id'] ?>" data-bs-parent="#ordersAccordion">
                    <div class="accordion-body">
                        <p><strong>تاريخ الطلب:</strong> <?= sanitize($order['created_at']) ?></p>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>اسم المنتج</th>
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
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?php require_once __DIR__ . '/includes/footer.php';
