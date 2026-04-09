<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_login();
if (is_admin()) {
    redirect('admin/dashboard.php');
}

$uid = current_user_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $cid = (int) $_POST['remove_id'];
        $d = db()->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?');
        $d->execute([$cid, $uid]);
        set_flash('success', 'Item removed.');
        redirect('user/cart.php');
    }
    if (isset($_POST['update'])) {
        foreach ($_POST['qty'] ?? [] as $cartId => $q) {
            $cartId = (int) $cartId;
            $q = max(0, (int) $q);
            if ($cartId <= 0) {
                continue;
            }
            $chk = db()->prepare(
                'SELECT c.id, p.stock FROM cart c JOIN products p ON p.id = c.product_id WHERE c.id = ? AND c.user_id = ?'
            );
            $chk->execute([$cartId, $uid]);
            $row = $chk->fetch();
            if (!$row) {
                continue;
            }
            $stock = (int) $row['stock'];
            if ($q === 0) {
                $d = db()->prepare('DELETE FROM cart WHERE id = ? AND user_id = ?');
                $d->execute([$cartId, $uid]);
            } else {
                $q = min($q, $stock);
                $u = db()->prepare('UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?');
                $u->execute([$q, $cartId, $uid]);
            }
        }
        set_flash('success', 'Cart updated.');
        redirect('user/cart.php');
    }
}

$stmt = db()->prepare(
    'SELECT c.id, c.quantity, p.id AS product_id, p.name, p.price, p.stock, p.image
     FROM cart c
     JOIN products p ON p.id = c.product_id
     WHERE c.user_id = ?
     ORDER BY c.id ASC'
);
$stmt->execute([$uid]);
$lines = $stmt->fetchAll();

$subtotal = 0.0;
foreach ($lines as $l) {
    $subtotal += (float) $l['price'] * (int) $l['quantity'];
}

$pageTitle = 'Your cart — MiniShop';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="page-header">
    <h1>Shopping cart</h1>
    <p class="lead">Update quantities or remove lines, then continue to checkout when you are ready.</p>
</div>
<?php if (empty($lines)): ?>
    <p class="muted">Your cart is empty.</p>
    <a class="btn" href="<?= h(BASE_URL) ?>/user/products.php">Browse products</a>
<?php else: ?>
<form method="post">
    <table class="data-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Line</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lines as $l): ?>
            <tr>
                <td>
                    <span class="cart-product-cell">
                        <img class="cart-thumb" src="<?= h(product_image_url($l['image'])) ?>" alt="" width="48" height="48">
                        <?= h($l['name']) ?>
                    </span>
                </td>
                <td><?= number_format((float) $l['price'], 2) ?></td>
                <td>
                    <input class="qty-input" type="number" name="qty[<?= (int) $l['id'] ?>]" min="0" max="<?= (int) $l['stock'] ?>" value="<?= (int) $l['quantity'] ?>">
                    <span class="muted">/ <?= (int) $l['stock'] ?> stock</span>
                </td>
                <td><?= number_format((float) $l['price'] * (int) $l['quantity'], 2) ?></td>
                <td>
                    <button type="submit" name="remove_id" value="<?= (int) $l['id'] ?>" class="btn btn-sm btn-danger" formnovalidate onclick="return confirm('Remove this item?');">Remove</button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><strong>Subtotal:</strong> <?= number_format($subtotal, 2) ?></p>
    <button type="submit" name="update" value="1" class="btn btn-secondary">Update cart</button>
    <a class="btn" href="<?= h(BASE_URL) ?>/user/checkout.php">Checkout</a>
</form>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
