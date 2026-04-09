<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

$products = db()->query('SELECT id, name, price, stock, image FROM products ORDER BY id DESC')->fetchAll();

$pageTitle = 'Admin — Dashboard';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="page-header">
    <h1>Admin dashboard</h1>
    <p class="lead muted" style="margin:0">Manage catalog, stock, and customer orders from one place.</p>
</div>
<div class="row-actions">
    <a class="btn" href="<?= h(BASE_URL) ?>/admin/add_product.php">Add product</a>
    <a class="btn btn-secondary" href="<?= h(BASE_URL) ?>/admin/orders.php">Orders</a>
    <a class="btn btn-secondary" href="<?= h(BASE_URL) ?>/admin/customers.php">Customers</a>
</div>
<h2>All products</h2>
<?php if (empty($products)): ?>
    <p class="muted">No products yet. Add your first one.</p>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= (int) $p['id'] ?></td>
            <td><?= h($p['name']) ?></td>
            <td><?= number_format((float) $p['price'], 2) ?></td>
            <td><?= (int) $p['stock'] ?></td>
            <td class="table-actions">
                <a class="btn btn-sm" href="<?= h(BASE_URL) ?>/admin/edit_product.php?id=<?= (int) $p['id'] ?>">Edit</a>
                <form class="inline-form" method="post" action="<?= h(BASE_URL) ?>/admin/delete_product.php" onsubmit="return confirm('Delete this product?');">
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
