<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';
require_admin();

$customers = db()->query(
    "SELECT id, name, email, created_at FROM users WHERE role = 'user' ORDER BY id DESC"
)->fetchAll();

$pageTitle = 'Admin — Customers';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<h1>Customers</h1>
<p><a href="<?= h(BASE_URL) ?>/admin/dashboard.php">&larr; Dashboard</a></p>
<?php if (empty($customers)): ?>
    <p class="muted">No registered customers yet.</p>
<?php else: ?>
<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Joined</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($customers as $c): ?>
        <tr>
            <td><?= (int) $c['id'] ?></td>
            <td><?= h($c['name']) ?></td>
            <td><?= h($c['email']) ?></td>
            <td><?= h($c['created_at']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
