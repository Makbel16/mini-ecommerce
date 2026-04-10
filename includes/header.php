<?php
if (!defined('DB_HOST')) {
    require_once dirname(__DIR__) . '/config.php';
}
$pageTitle = $pageTitle ?? 'Mini E-Commerce';
$cssVersion = @filemtime(__DIR__ . '/../assets/css/style.css') ?: time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?></title>
    <script>
      (function () {
        try {
          var saved = localStorage.getItem('theme');
          if (saved === 'dark' || saved === 'light') {
            document.documentElement.dataset.theme = saved;
          }
        } catch (e) {}
      })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= h(BASE_URL) ?>/assets/css/style.css?v=<?= (int) $cssVersion ?>">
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
            <button type="button" class="theme-toggle" aria-label="Toggle dark mode" aria-pressed="false" title="Toggle dark mode">
                <span class="theme-toggle__icon theme-toggle__icon--sun" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 18a6 6 0 1 0 0-12 6 6 0 0 0 0 12Z" stroke="currentColor" stroke-width="2"/>
                        <path d="M12 2v2M12 20v2M4 12H2M22 12h-2M5.2 5.2 3.8 3.8M20.2 20.2l-1.4-1.4M18.8 5.2l1.4-1.4M3.8 20.2l1.4-1.4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="theme-toggle__icon theme-toggle__icon--moon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M21 14.5A8.5 8.5 0 0 1 9.5 3a6.5 6.5 0 1 0 11.5 11.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
                    </svg>
                </span>
                <span class="theme-toggle__label">Theme</span>
            </button>
        </nav>
    </div>
</header>
<main class="container main-content">
<script>
  (function () {
    var btn = document.querySelector('.theme-toggle');
    if (!btn) return;
    function currentTheme() {
      return document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light';
    }
    function apply(theme) {
      document.documentElement.dataset.theme = theme;
      btn.setAttribute('aria-pressed', theme === 'dark' ? 'true' : 'false');
      btn.setAttribute('title', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
    }
    try {
      var saved = localStorage.getItem('theme');
      if (saved === 'dark' || saved === 'light') apply(saved);
      else apply(currentTheme());
    } catch (e) {
      apply(currentTheme());
    }
    btn.addEventListener('click', function () {
      var next = currentTheme() === 'dark' ? 'light' : 'dark';
      apply(next);
      try { localStorage.setItem('theme', next); } catch (e) {}
    });
  })();
</script>
<?php
$err = flash('error');
$ok = flash('success');
if ($err): ?>
    <div class="alert alert-error"><?= h($err) ?></div>
<?php endif;
if ($ok): ?>
    <div class="alert alert-success"><?= h($ok) ?></div>
<?php endif; ?>
