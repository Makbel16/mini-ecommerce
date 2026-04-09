<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare(
    'SELECT o.*, u.name AS customer_name, u.email AS customer_email
     FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?'
);
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) {
    set_flash('error', 'Order not found.');
    redirect('admin/orders.php');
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
<p><a href="<?= h(BASE_URL) ?>/admin/orders.php">&larr; All orders</a></p>
<div class="card" style="padding:1rem;margin-bottom:1rem">
    <p><strong>Customer:</strong> <?= h($order['customer_name']) ?> (<?= h($order['customer_email']) ?>)</p>
    <p><strong>Date:</strong> <?= h($order['order_date']) ?></p>
    <p><strong>Status:</strong> <?= h($order['status']) ?></p>
    <p><strong>Total:</strong> <?= number_format((float) $order['total_price'], 2) ?></p>
</div>
<h2>Items</h2>
<table class="data-table">
    <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Unit price</th>
            <th>Line total</th>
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
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
