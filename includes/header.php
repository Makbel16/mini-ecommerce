<?php
if (!defined('DB_HOST')) {
    require_once dirname(__DIR__) . '/config.php';
}
$pageTitle = $pageTitle ?? 'Mini E-Commerce';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= h(BASE_URL) ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <div class="brand">
            <a class="logo" href="<?= h(BASE_URL) ?>/index.php">MiniShop</a>
            <span class="logo-tagline">Curated essentials</span>
        </div>
        <nav class="nav" aria-label="Main">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <?php if (is_admin()): ?>
                    <a href="<?= h(BASE_URL) ?>/admin/dashboard.php">Dashboard</a>
                    <a href="<?= h(BASE_URL) ?>/admin/orders.php">Orders</a>
                    <a href="<?= h(BASE_URL) ?>/admin/customers.php">Customers</a>
                <?php else: ?>
                    <a href="<?= h(BASE_URL) ?>/user/products.php">Products</a>
                    <a href="<?= h(BASE_URL) ?>/user/cart.php">Cart</a>
                    <a href="<?= h(BASE_URL) ?>/user/orders.php">My orders</a>
                <?php endif; ?>
                <span class="nav-user"><?= h($_SESSION['user_name'] ?? '') ?></span>
                <a href="<?= h(BASE_URL) ?>/auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?= h(BASE_URL) ?>/user/products.php">Products</a>
                <a href="<?= h(BASE_URL) ?>/auth/login.php">Login</a>
                <a href="<?= h(BASE_URL) ?>/auth/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container main-content">
<?php
$err = flash('error');
$ok = flash('success');
if ($err): ?>
    <div class="alert alert-error"><?= h($err) ?></div>
<?php endif;
if ($ok): ?>
    <div class="alert alert-success"><?= h($ok) ?></div>
<?php endif; ?>
