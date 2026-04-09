<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/config.php';

if (!empty($_SESSION['user_id'])) {
    redirect('user/products.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');

    if ($name === '' || $email === '' || $password === '') {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $check = db()->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = 'That email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = db()->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
            $ins->execute([$name, $email, $hash, 'user']);
            $uid = (int) db()->lastInsertId();
            $_SESSION['user_id'] = $uid;
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = 'user';
            set_flash('success', 'Welcome! Your account was created.');
            redirect('user/products.php');
        }
    }
}

$pageTitle = 'Register — MiniShop';
require_once dirname(__DIR__) . '/includes/header.php';
?>
<div class="auth-card">
<h1>Create account</h1>
<p class="subtitle">Join MiniShop to save your cart and track orders.</p>
<?php if ($error): ?>
    <div class="alert alert-error"><?= h($error) ?></div>
<?php endif; ?>
<form method="post" class="stack">
    <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" required value="<?= h($_POST['name'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required minlength="6">
    </div>
    <div class="form-group">
        <label for="confirm">Confirm password</label>
        <input type="password" id="confirm" name="confirm" required minlength="6">
    </div>
    <button type="submit" class="btn">Register</button>
    <p class="muted">Already have an account? <a href="<?= h(BASE_URL) ?>/auth/login.php">Login</a></p>
</form>
</div>
<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>
