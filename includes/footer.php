</main>
<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-col">
            <div class="footer-brand">MiniShop</div>
            <p>Simple storefront demo: browse products, cart, and checkout. Drop your photos into <code style="font-size:0.8em;opacity:0.85">assets/images/products/</code> using the filenames stored for each product.</p>
        </div>
        <div class="footer-col">
            <h4>Shop</h4>
            <ul class="footer-links">
                <li><a href="<?= h(BASE_URL) ?>/user/products.php">All products</a></li>
                <li><a href="<?= h(BASE_URL) ?>/index.php">Home</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Account</h4>
            <ul class="footer-links">
                <li><a href="<?= h(BASE_URL) ?>/auth/login.php">Login</a></li>
                <li><a href="<?= h(BASE_URL) ?>/auth/register.php">Register</a></li>
                <li><a href="<?= h(BASE_URL) ?>/user/cart.php">Cart</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Admin</h4>
            <ul class="footer-links">
                <li><a href="<?= h(BASE_URL) ?>/admin/dashboard.php">Dashboard</a></li>
                <li><a href="<?= h(BASE_URL) ?>/admin/orders.php">Orders</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            &copy; <?= date('Y') ?> MiniShop — demo project.
        </div>
    </div>
</footer>
</body>
</html>
