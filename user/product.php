<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM products WHERE id = ?');
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) {
    http_response_code(404);
    $pageTitle = 'Not found';
    require_once dirname(__DIR__) . '/includes/header.php';
    echo '<h1>Product not found</h1><p><a href="' . h(BASE_URL) . '/user/products.php">Back to products</a></p>';
    require_once dirname(__DIR__) . '/includes/footer.php';
    exit;
}

$pageTitle = $p['name'] . ' — MiniShop';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<nav class="breadcrumb">
    <a href="<?= h(BASE_URL) ?>/user/products.php">Products</a>
    <span aria-hidden="true"> / </span>
    <span><?= h($p['name']) ?></span>
</nav>
<div class="product-detail">
    <div class="product-gallery">
        <img src="<?= h(product_image_url($p['image'])) ?>" alt="<?= h($p['name']) ?>" width="560" height="420">
    </div>
    <div class="stack">
        <h1 style="margin-top:0"><?= h($p['name']) ?></h1>
        <p class="price price-lg"><?= number_format((float) $p['price'], 2) ?></p>
        <p class="muted"><span class="badge"><?= (int) $p['stock'] ?> in stock</span></p>
        <div><?= nl2br(h($p['description'])) ?></div>
        <?php if (!empty($_SESSION['user_id']) && !is_admin()): ?>
            <?php if ((int) $p['stock'] > 0): ?>
            <form method="post" action="<?= h(BASE_URL) ?>/user/add_to_cart.php" class="stack" style="margin-top:1rem;max-width:200px">
                <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="<?= (int) $p['stock'] ?>" value="1">
                </div>
                <button type="submit" class="btn">Add to cart</button>
            </form>
            <?php else: ?>
            <p class="muted">Out of stock</p>
            <?php endif; ?>
        <?php elseif (empty($_SESSION['user_id'])): ?>
            <p><a href="<?= h(BASE_URL) ?>/auth/login.php">Login</a> to add to cart.</p>
        <?php else: ?>
            <p class="muted">Admins use the dashboard to manage inventory.</p>
        <?php endif; ?>
        <p><a href="<?= h(BASE_URL) ?>/user/products.php">&larr; All products</a></p>
    </div>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
