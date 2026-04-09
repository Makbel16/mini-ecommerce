<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['user_id'])) {
    if (is_admin()) {
        redirect('admin/dashboard.php');
    }
    redirect('user/products.php');
}

$pageTitle = 'MiniShop — Home';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-inner">
        <span class="hero-badge">New season</span>
        <h1>Well-made goods for everyday life</h1>
        <p>Browse the catalog, save items to your cart, and checkout in a few clicks. Clean design, clear prices, zero clutter.</p>
        <div class="hero-actions">
            <a class="btn" href="<?= h(BASE_URL) ?>/user/products.php">Shop the collection</a>
            <a class="btn btn-hero-outline" href="<?= h(BASE_URL) ?>/auth/register.php">Create an account</a>
        </div>
    </div>
</section>

<div class="feature-strip">
    <div class="feature-tile">
        <div class="feature-icon" aria-hidden="true">✦</div>
        <h3>Honest pricing</h3>
        <p>No hidden fees — what you see on the product page is what you pay at checkout.</p>
    </div>
    <div class="feature-tile">
        <div class="feature-icon" aria-hidden="true">◆</div>
        <h3>Stock you can trust</h3>
        <p>Quantities update when you order so you are never surprised at the last step.</p>
    </div>
    <div class="feature-tile">
        <div class="feature-icon" aria-hidden="true">◇</div>
        <h3>Quick checkout</h3>
        <p>Review your cart, confirm once, and get an order summary you can revisit anytime.</p>
    </div>
</div>

<section class="panel page-header" style="margin-bottom:0">
    <h1 style="margin-bottom:0.35rem">Get started</h1>
    <p class="lead" style="margin:0">Log in to add items to your cart, or open the storefront as a guest to explore products first.</p>
    <div class="row-actions" style="margin-top:1.25rem">
        <a class="btn" href="<?= h(BASE_URL) ?>/user/products.php">View products</a>
        <a class="btn btn-secondary" href="<?= h(BASE_URL) ?>/auth/login.php">Login</a>
        <a class="btn btn-secondary" href="<?= h(BASE_URL) ?>/auth/register.php">Register</a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
