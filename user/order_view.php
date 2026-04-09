<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_login();
if (is_admin()) {
    redirect('admin/dashboard.php');
}

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM orders WHERE id = ? AND user_id = ?');
$stmt->execute([$id, current_user_id()]);
$order = $stmt->fetch();
if (!$order) {
    set_flash('error', 'Order not found.');
    redirect('user/orders.php');
}

$items = db()->prepare(
    'SELECT oi.*, p.name AS product_name
     FROM order_items oi
     JOIN products p ON p.id = oi.product_id
     WHERE oi.order_id = ?'
);
$items->execute([$id]);
$lines = $items->fetchAll();

$pageTitle = 'Order #' . $id;
require_once dirname(__DIR__) . '/includes/header.php';
?>
<h1>Order #<?= (int) $id ?></h1>
<p class="muted">Placed on <?= h($order['order_date']) ?> — <?= h($order['status']) ?></p>
<table class="data-table">
    <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Unit</th>
            <th>Line</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lines as $l): ?>
        <tr>
            <td><?= h($l['product_name']) ?></td>
            <td><?= (int) $l['quantity'] ?></td>
            <td><?= number_format((float) $l['price'], 2) ?></td>
            <td><?= number_format((float) $l['price'] * (int) $l['quantity'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p><strong>Total:</strong> <?= number_format((float) $order['total_price'], 2) ?></p>
<p><a href="<?= h(BASE_URL) ?>/user/orders.php">&larr; All orders</a></p>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
