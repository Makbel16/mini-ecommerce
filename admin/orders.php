<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oid = (int) ($_POST['order_id'] ?? 0);
    $status = trim((string) ($_POST['status'] ?? ''));
    $allowed = ['pending', 'processing', 'shipped', 'completed', 'cancelled'];
    if ($oid > 0 && in_array($status, $allowed, true)) {
        $u = db()->prepare('UPDATE orders SET status = ? WHERE id = ?');
        $u->execute([$status, $oid]);
        set_flash('success', 'Order status updated.');
    }
    redirect('admin/orders.php');
}

$orders = db()->query(
    'SELECT o.id, o.user_id, o.total_price, o.order_date, o.status, u.name AS customer_name, u.email AS customer_email
     FROM orders o
     JOIN users u ON u.id = o.user_id
     ORDER BY o.order_date DESC, o.id DESC'
)->fetchAll();

$pageTitle = 'Admin — Orders';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<h1>Orders</h1>
<p><a href="<?= h(BASE_URL) ?>/admin/dashboard.php">&larr; Dashboard</a></p>
<?php if (empty($orders)): ?>
    <p class="muted">No orders yet.</p>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Date</th>
            <th>Total</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($orders as $o): ?>
        <tr>
            <td><?= (int) $o['id'] ?></td>
            <td><?= h($o['customer_name']) ?><br><span class="muted"><?= h($o['customer_email']) ?></span></td>
            <td><?= h($o['order_date']) ?></td>
            <td><?= number_format((float) $o['total_price'], 2) ?></td>
            <td><span class="badge"><?= h($o['status']) ?></span></td>
            <td>
                <form method="post" class="stack" style="gap:0.35rem">
                    <input type="hidden" name="order_id" value="<?= (int) $o['id'] ?>">
                    <select name="status">
                        <?php foreach (['pending', 'processing', 'shipped', 'completed', 'cancelled'] as $s): ?>
                            <option value="<?= h($s) ?>" <?= $o['status'] === $s ? 'selected' : '' ?>><?= h($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm">Update</button>
                </form>
                <a class="btn btn-sm btn-secondary" href="<?= h(BASE_URL) ?>/admin/order_detail.php?id=<?= (int) $o['id'] ?>">Details</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
