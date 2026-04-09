<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

$q = trim((string) ($_GET['q'] ?? ''));
$sql = 'SELECT id, name, price, image, description, stock FROM products WHERE stock > 0';
$params = [];
if ($q !== '') {
    $sql .= ' AND (name LIKE ? OR description LIKE ?)';
    $like = '%' . $q . '%';
    $params = [$like, $like];
}
$sql .= ' ORDER BY name ASC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$pageTitle = 'Products — MiniShop';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="page-header">
    <h1>Products</h1>
    <p class="lead">Search by name or description. Replace placeholder images by adding files to <strong>assets/images/products/</strong> with the exact filenames stored in the database.</p>
</div>
<form class="search-toolbar" method="get" action="" role="search">
    <input type="search" name="q" placeholder="Search by name or description…" value="<?= h($q) ?>" aria-label="Search products">
    <button type="submit" class="btn btn-sm">Search</button>
</form>
<?php if (empty($products)): ?>
    <p class="muted">No products found.</p>
<?php else: ?>
<div class="card-grid">
    <?php foreach ($products as $p): ?>
    <article class="card">
        <a class="card-media" href="<?= h(BASE_URL) ?>/user/product.php?id=<?= (int) $p['id'] ?>">
            <img src="<?= h(product_image_url($p['image'])) ?>" alt="<?= h($p['name']) ?>" loading="lazy" width="400" height="300">
        </a>
        <div class="card-body">
            <h3><a href="<?= h(BASE_URL) ?>/user/product.php?id=<?= (int) $p['id'] ?>"><?= h($p['name']) ?></a></h3>
            <p class="price"><?= number_format((float) $p['price'], 2) ?></p>
            <p class="stock-pill"><?= (int) $p['stock'] ?> in stock</p>
            <div class="card-footer-row">
                <a class="btn btn-sm" href="<?= h(BASE_URL) ?>/user/product.php?id=<?= (int) $p['id'] ?>">View details</a>
            </div>
        </div>
    </article>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
