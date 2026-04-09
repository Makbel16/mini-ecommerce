<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

if (!empty($_SESSION['user_id'])) {
    if (is_admin()) {
        redirect('admin/dashboard.php');
    }
    redirect('user/products.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter email and password.';
    } else {
        $stmt = db()->prepare('SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            if ($user['role'] === 'admin') {
                redirect('admin/dashboard.php');
            }
            redirect('user/products.php');
        }
        $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Login — MiniShop';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="auth-card">
<h1>Welcome back</h1>
<p class="subtitle">Sign in to access your cart and orders.</p>
<?php if ($error): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
<?php endif; ?>
<form method="post" class="stack">
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>
    <button type="submit" class="btn">Sign in</button>
    <p class="muted">No account? <a href="<?= h(BASE_URL) ?>/auth/register.php">Register</a></p>
</form>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
