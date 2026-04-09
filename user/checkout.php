<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_login();
if (is_admin()) {
    redirect('admin/dashboard.php');
}

$uid = current_user_id();

$stmt = db()->prepare(
    'SELECT c.id, c.quantity, p.id AS product_id, p.name, p.price, p.stock
     FROM cart c
     JOIN products p ON p.id = c.product_id
     WHERE c.user_id = ?'
);
$stmt->execute([$uid]);
$lines = $stmt->fetchAll();

if (empty($lines)) {
    set_flash('error', 'Your cart is empty.');
    redirect('user/cart.php');
}

$errors = [];
$total = 0.0;
foreach ($lines as $l) {
    if ((int) $l['quantity'] > (int) $l['stock']) {
        $errors[] = 'Not enough stock for ' . $l['name'] . '.';
    }
    $total += (float) $l['price'] * (int) $l['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($errors)) {
    $pdo = db();
    try {
        $pdo->beginTransaction();
        foreach ($lines as $l) {
            $lock = $pdo->prepare('SELECT stock FROM products WHERE id = ? FOR UPDATE');
            $lock->execute([(int) $l['product_id']]);
            $stockRow = $lock->fetch();
            if (!$stockRow || (int) $stockRow['stock'] < (int) $l['quantity']) {
                throw new RuntimeException('stock');
            }
        }
        $insOrder = $pdo->prepare(
            'INSERT INTO orders (user_id, total_price, order_date, status) VALUES (?, ?, NOW(), ?)'
        );
        $insOrder->execute([$uid, $total, 'pending']);
        $orderId = (int) $pdo->lastInsertId();

        $itemStmt = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)'
        );
        $decStock = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');

        foreach ($lines as $l) {
            $itemStmt->execute([
                $orderId,
                (int) $l['product_id'],
                (int) $l['quantity'],
                (float) $l['price'],
            ]);
            $decStock->execute([(int) $l['quantity'], (int) $l['product_id']]);
        }

        $clr = $pdo->prepare('DELETE FROM cart WHERE user_id = ?');
        $clr->execute([$uid]);

        $pdo->commit();
        set_flash('success', 'Order placed successfully. Thank you!');
        redirect('user/order_confirmation.php?id=' . $orderId);
    } catch (Throwable $e) {
        $pdo->rollBack();
        if ($e->getMessage() === 'stock') {
            $errors[] = 'Stock changed while checking out. Please review your cart.';
        } else {
            $errors[] = 'Checkout failed. Please try again.';
        }
    }
}

$pageTitle = 'Checkout — MiniShop';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="page-header">
    <h1>Checkout</h1>
    <p class="lead">Review your order total and confirm to place the order.</p>
</div>
<?php foreach ($errors as $e): ?>
    <div class="alert alert-error"><?= h($e) ?></div>
<?php endforeach; ?>

<table class="data-table">
    <thead>
        <tr>
            <th>Product</th>
            <th>Qty</th>
            <th>Line total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lines as $l): ?>
        <tr>
            <td><?= h($l['name']) ?></td>
            <td><?= (int) $l['quantity'] ?></td>
            <td><?= number_format((float) $l['price'] * (int) $l['quantity'], 2) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<p><strong>Total:</strong> <?= number_format($total, 2) ?></p>

<form method="post">
    <button type="submit" class="btn">Confirm order</button>
    <a class="btn btn-secondary" href="<?= h(BASE_URL) ?>/user/cart.php">Back to cart</a>
</form>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
