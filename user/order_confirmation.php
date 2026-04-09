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

$pageTitle = 'Order confirmed';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<h1>Order confirmation</h1>
<div class="alert alert-success">
    Your order <strong>#<?= (int) $order['id'] ?></strong> was placed on <?= h($order['order_date']) ?>.
    Total: <strong><?= number_format((float) $order['total_price'], 2) ?></strong> — status: <?= h($order['status']) ?>.
</div>
<p>
    <a class="btn" href="<?= h(BASE_URL) ?>/user/orders.php">Order history</a>
    <a class="btn btn-secondary" href="<?= h(BASE_URL) ?>/user/products.php">Continue shopping</a>
</p>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
