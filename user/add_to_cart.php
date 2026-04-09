<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_login();
if (is_admin()) {
    set_flash('error', 'Use admin tools to manage inventory.');
    redirect('admin/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('user/cart.php');
}

$productId = (int) ($_POST['product_id'] ?? 0);
$qty = max(1, (int) ($_POST['quantity'] ?? 1));

$stmt = db()->prepare('SELECT id, stock, price FROM products WHERE id = ?');
$stmt->execute([$productId]);
$p = $stmt->fetch();
if (!$p) {
    set_flash('error', 'Product not found.');
    redirect('user/products.php');
}
if ((int) $p['stock'] < $qty) {
    set_flash('error', 'Not enough stock available.');
    redirect('user/product.php?id=' . $productId);
}

$uid = current_user_id();
$ex = db()->prepare('SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?');
$ex->execute([$uid, $productId]);
$row = $ex->fetch();
$newQty = $qty;
if ($row) {
    $newQty = (int) $row['quantity'] + $qty;
    if ($newQty > (int) $p['stock']) {
        set_flash('error', 'Cart quantity would exceed stock.');
        redirect('user/product.php?id=' . $productId);
    }
    $upd = db()->prepare('UPDATE cart SET quantity = ? WHERE id = ?');
    $upd->execute([$newQty, $row['id']]);
} else {
    $ins = db()->prepare('INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)');
    $ins->execute([$uid, $productId, $qty]);
}

set_flash('success', 'Added to cart.');
redirect('user/cart.php');
