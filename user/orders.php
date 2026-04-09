<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_login();
if (is_admin()) {
    redirect('admin/dashboard.php');
}

$stmt = db()->prepare(
    'SELECT id, total_price, order_date, status FROM orders WHERE user_id = ? ORDER BY order_date DESC, id DESC'
);
$stmt->execute([current_user_id()]);
$orders = $stmt->fetchAll();

$pageTitle = 'My orders';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<h1>Order history</h1>
<?php if (empty($orders)): ?>
    <p class="muted">You have not placed any orders yet.</p>
    <a class="btn" href="<?= h(BASE_URL) ?>/user/products.php">Shop</a>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>Order</th>
            <th>Date</th>
            <th>Total</th>
            <th>Status</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td>#<?= (int) $o['id'] ?></td>
            <td><?= h($o['order_date']) ?></td>
            <td><?= number_format((float) $o['total_price'], 2) ?></td>
            <td><span class="badge"><?= h($o['status']) ?></span></td>
            <td><a class="btn btn-sm" href="<?= h(BASE_URL) ?>/user/order_view.php?id=<?= (int) $o['id'] ?>">Details</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
